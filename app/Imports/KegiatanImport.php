<?php
namespace App\Imports;
 
use App\Models\Kegiatan;
use App\Models\Periode;
use App\Models\Tim;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;
 
class KegiatanImport implements ToCollection, WithHeadingRow
{
    public int $berhasil    = 0;
    public int $dilewati    = 0;
    public int $duplikat    = 0;
    public int $sampah      = 0;
    public array $sampahIds = [];
    public array $gagal     = [];
 
    private function normalizeKey(string $key): string
    {
        return strtolower(preg_replace('/[\s\-]+/', '_', trim($key)));
    }
 
    private function get(array $row, array $candidates): mixed
    {
        foreach ($candidates as $key) {
            $k = $this->normalizeKey($key);
            if (isset($row[$k]) && $row[$k] !== '' && $row[$k] !== null) {
                return $row[$k];
            }
        }
        return null;
    }
 
    private function parseBulan(mixed $rawBulan): ?int
    {
        if (empty($rawBulan)) return null;
 
        if (is_numeric($rawBulan)) {
            $val = (int) $rawBulan;
            return ($val >= 1 && $val <= 12) ? $val : null;
        }
 
        $bulanMap = [
            'januari' => 1, 'jan' => 1, 'january' => 1,
            'februari' => 2, 'feb' => 2, 'february' => 2,
            'maret' => 3, 'mar' => 3, 'march' => 3,
            'april' => 4, 'apr' => 4,
            'mei' => 5, 'may' => 5,
            'juni' => 6, 'jun' => 6, 'june' => 6,
            'juli' => 7, 'jul' => 7, 'july' => 7,
            'agustus' => 8, 'agu' => 8, 'aug' => 8, 'august' => 8,
            'september' => 9, 'sep' => 9,
            'oktober' => 10, 'okt' => 10, 'october' => 10,
            'november' => 11, 'nov' => 11,
            'desember' => 12, 'des' => 12, 'december' => 12,
        ];
 
        $lower = strtolower(trim((string) $rawBulan));
        return $bulanMap[$lower] ?? null;
    }
 
    public function collection(Collection $rows)
    {
        $periodeAktif = Periode::where('status', 'aktif')->first();
        if (!$periodeAktif) {
            $this->gagal[] = "Tidak ada periode aktif.";
            return;
        }
 
        // Cek gembok Fase 3
        $fase3 = \App\Models\FasePeriode::where('id_periode', $periodeAktif->id_periode)->where('fase', '3')->first();
        if ($fase3 && now()->gt(\Carbon\Carbon::parse($fase3->tanggal_tutup)->endOfDay())) {
            $this->gagal[] = "Gagal! Masa pencatatan kegiatan (Fase 3) sudah ditutup.";
            return;
        }
 
        foreach ($rows as $index => $rawRow) {
            $nomor = $index + 2; // data mulai baris 2
 
            // Normalisasi key
            $row = [];
            foreach ($rawRow->toArray() as $k => $v) {
                $row[$this->normalizeKey((string) $k)] = $v;
            }
 
            $namaKegiatan = trim((string) $this->get($row, ['nama_kegiatan', 'kegiatan', 'nama', 'activity']));
            if (empty($namaKegiatan)) {
                $this->dilewati++;
                continue;
            }
 
            $rawBulan = $this->get($row, ['bulan', 'month']);
            $bulan = $this->parseBulan($rawBulan);
            if (!$bulan) {
                $this->gagal[] = "Baris {$nomor} ({$namaKegiatan}): format bulan tidak dikenali (\"{$rawBulan}\"). Baris dilewati.";
                continue;
            }
 
            $tahun = (int) ($this->get($row, ['tahun', 'tahun_kegiatan', 'year']) ?? $periodeAktif->tahun);
            if (!in_array($tahun, [$periodeAktif->tahun - 1, $periodeAktif->tahun])) {
                $this->gagal[] = "Baris {$nomor} ({$namaKegiatan}): tahun kegiatan ({$tahun}) harus sesuai periode ({$periodeAktif->tahun}) or 1 tahun sebelumnya.";
                continue;
            }
 
            // Validasi Custom Cut-off Bulan (berdasarkan siklus September AMS)
            if ($tahun == ($periodeAktif->tahun - 1) && $bulan < 9) {
                $this->gagal[] = "Baris {$nomor} ({$namaKegiatan}): Kegiatan tahun sebelumnya ({$tahun}) hanya bisa dicatat untuk bulan September - Desember.";
                continue;
            }
            if ($tahun == $periodeAktif->tahun && $bulan > 9) {
                $this->gagal[] = "Baris {$nomor} ({$namaKegiatan}): Batas akhir kegiatan untuk periode tahun ini ({$tahun}) adalah bulan September.";
                continue;
            }
 
            // Cek duplikat (termasuk di sampah)
            $existing = Kegiatan::withTrashed()
                ->where('nama_kegiatan', $namaKegiatan)
                ->where('bulan', $bulan)
                ->where('tahun_kegiatan', $tahun)
                ->where('id_periode', $periodeAktif->id_periode)
                ->first();
 
            if ($existing) {
                if ($existing->trashed()) {
                    $this->sampah++;
                    $this->sampahIds[] = $existing->id_kegiatan;
                    $restoreUrl = route('admin.trash.restore', ['type' => 'kegiatan', 'id' => $existing->id_kegiatan]);
                    $this->gagal[] = "Baris {$nomor} ({$namaKegiatan}): ada di <strong>Tempat Sampah</strong>. <a href='{$restoreUrl}' class='text-blue-600 underline font-bold'>Pulihkan?</a>";
                } else {
                    $this->duplikat++;
                    $this->gagal[] = "Baris {$nomor} ({$namaKegiatan}): sudah terdaftar dan aktif, dilewati.";
                }
                continue;
            }
 
            try {
                // Buat kegiatan
                $kegiatan = Kegiatan::create([
                    'id_periode'     => $periodeAktif->id_periode,
                    'nama_kegiatan'  => $namaKegiatan,
                    'bulan'          => $bulan,
                    'tahun_kegiatan' => $tahun,
                ]);
 
                // Map Tim Kerja
                $rawTim = $this->get($row, ['tim', 'tim_kerja', 'nama_tim', 'teams']);
                if (!empty($rawTim)) {
                    $teamNames = array_map('trim', explode(',', (string) $rawTim));
                    $timIds = [];
                    foreach ($teamNames as $name) {
                        $t = Tim::where('nama_tim', 'like', '%' . $name . '%')->first();
                        if ($t) {
                            $timIds[] = $t->id_tim;
                        }
                    }
                    if (count($timIds) > 0) {
                        $kegiatan->tim()->attach($timIds);
                    }
                }
 
                $this->berhasil++;
            } catch (\Exception $e) {
                $this->gagal[] = "Baris {$nomor} ({$namaKegiatan}): gagal disimpan — " . $e->getMessage();
            }
        }
    }
}
