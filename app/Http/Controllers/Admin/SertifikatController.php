<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KonfirmasiTeladan;
use App\Models\Periode;
use App\Models\HasilSmart;

class SertifikatController extends Controller
{
    /**
     * Tampilkan halaman cetak sertifikat untuk satu mitra teladan.
     * Hanya bisa diakses jika mitra masuk Top 5 yang sudah dikonfirmasi supervisor.
     */
    public function cetak(Periode $periode, $idMitra)
    {
        // Pastikan konfirmasi sudah ada dan mitra ini masuk Top 5
        $konfirmasi = KonfirmasiTeladan::with(['mitra', 'konfirmator', 'periode'])
            ->where('id_periode', $periode->id)
            ->where('id_mitra', $idMitra)
            ->where('status_teladan', true)
            ->firstOrFail();

        // Ambil nilai akhir SMART untuk ditampilkan di sertifikat
        $hasilSmart = HasilSmart::where('id_periode', $periode->id)
            ->where('id_mitra', $idMitra)
            ->first();

        // Nomor sertifikat: AMS/{tahun}/{ranking_final}/{kode_mitra}
        $nomorSertifikat = sprintf(
            'AMS/%s/%02d/%s',
            $periode->tahun,
            $konfirmasi->ranking_final,
            $konfirmasi->mitra->kode_mitra
        );

        return view('admin.sertifikat.cetak', compact(
            'periode',
            'konfirmasi',
            'hasilSmart',
            'nomorSertifikat'
        ));
    }

    /**
     * Tampilkan daftar semua sertifikat Top 5 dalam satu halaman (untuk cetak massal).
     */
    public function cetakSemua(Periode $periode)
    {
        $sudahKonfirmasi = KonfirmasiTeladan::where('id_periode', $periode->id)
            ->where('status_teladan', true)
            ->exists();

        if (!$sudahKonfirmasi) {
            return back()->with('error', 'Supervisor belum mengkonfirmasi Top 5. Sertifikat belum dapat dicetak.');
        }

        $teladan = KonfirmasiTeladan::with(['mitra', 'konfirmator', 'periode'])
            ->where('id_periode', $periode->id)
            ->where('status_teladan', true)
            ->orderBy('ranking_final')
            ->get();

        $hasilMap = HasilSmart::where('id_periode', $periode->id)
            ->get()->keyBy('id_mitra');

        // Bangun nomor sertifikat untuk masing-masing
        $sertifikatData = $teladan->map(function ($k) use ($periode, $hasilMap) {
            return [
                'konfirmasi'      => $k,
                'hasilSmart'      => $hasilMap[$k->id_mitra] ?? null,
                'nomorSertifikat' => sprintf('AMS/%s/%02d/%s', $periode->tahun, $k->ranking_final, $k->mitra->kode_mitra),
            ];
        });

        return view('admin.sertifikat.cetak-semua', compact('periode', 'sertifikatData'));
    }
}