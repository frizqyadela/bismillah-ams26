<?php
 
namespace App\Imports;
 
use App\Models\Mitra;
use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\DetailKegiatanMitra;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;
 
class AssignMitraImport implements ToCollection, WithHeadingRow
{
    protected $kegiatan;
    protected $tim;
    protected $periodeAktif;
 
    public int $berhasil = 0;
    public int $dilewati = 0;
    public array $gagal  = [];
 
    public function __construct(Kegiatan $kegiatan, Tim $tim, $periodeAktif)
    {
        $this->kegiatan = $kegiatan;
        $this->tim = $tim;
        $this->periodeAktif = $periodeAktif;
    }
 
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
 
    public function collection(Collection $rows)
    {
        // Penentuan minimum tanggal deadline validasi
        $bulanAngka = [
            'Januari' => 1, 'Februari' => 2, 'Maret' => 3, 'April' => 4, 'Mei' => 5, 'Juni' => 6,
            'Juli' => 7, 'Agustus' => 8, 'September' => 9, 'Oktober' => 10, 'November' => 11, 'Desember' => 12
        ];
        $targetBulan = $bulanAngka[$this->kegiatan->bulan] ?? 1;
        $targetTahun = $this->kegiatan->tahun_kegiatan;
        $minDate = Carbon::create($targetTahun, $targetBulan, 1, 0, 0, 0);
 
        if ($targetBulan == 9 && $this->periodeAktif && $targetTahun == ($this->periodeAktif->tahun - 1)) {
            $minDate = Carbon::create($targetTahun, 9, 27, 0, 0, 0);
        }
 
        foreach ($rows as $index => $rawRow) {
            $nomor = $index + 2;
 
            $row = [];
            foreach ($rawRow->toArray() as $k => $v) {
                $row[$this->normalizeKey((string) $k)] = $v;
            }
 
            $sobatId = trim((string) $this->get($row, ['kode_mitra', 'sobat_id', 'id', 'kode']));
            $deadlineRaw = $this->get($row, ['tanggal_deadline_dd_mm_yyyy', 'tanggal_deadline_yyyy_mm_dd', 'tanggal_deadline', 'deadline', 'tanggal']);
 
            if (empty($deadlineRaw)) {
                // Jika deadline kosong, asumsikan tidak di-assign via baris ini
                $this->dilewati++;
                continue;
            }
 
            if (empty($sobatId) || $sobatId === '-') {
                $namaRaw = $this->get($row, ['nama_mitra', 'nama']);
                $this->gagal[] = "Baris {$nomor} ({$namaRaw}): KODE MITRA kosong, tidak dapat mencari mitra.";
                continue;
            }
 
            // Cari mitra berdasarkan kode_mitra
            $mitra = Mitra::where('kode_mitra', $sobatId)->first();
            if (!$mitra) {
                $this->gagal[] = "Baris {$nomor}: Mitra dengan KODE MITRA {$sobatId} tidak ditemukan.";
                continue;
            }
 
            if (!$mitra->status_aktif) {
                $this->gagal[] = "Baris {$nomor} ({$mitra->nama}): Mitra berstatus tidak aktif.";
                continue;
            }
 
            // Validasi format tanggal
            $tanggalDeadline = null;
            try {
                if (is_numeric($deadlineRaw)) {
                    $tanggalDeadline = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($deadlineRaw)->format('Y-m-d');
                } else {
                    $cleanDeadline = trim($deadlineRaw);
                    if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $cleanDeadline)) {
                        $tanggalDeadline = Carbon::createFromFormat('d-m-Y', $cleanDeadline)->format('Y-m-d');
                    } else {
                        $tanggalDeadline = Carbon::parse($cleanDeadline)->format('Y-m-d');
                    }
                }
            } catch (\Exception $e) {
                $this->gagal[] = "Baris {$nomor} ({$mitra->nama}): Format tanggal deadline tidak valid ('{$deadlineRaw}').";
                continue;
            }
 
            $deadlineDate = Carbon::parse($tanggalDeadline);
            if ($deadlineDate->lt($minDate)) {
                $pesanTgl = ($targetBulan == 9 && $this->periodeAktif && $targetTahun == ($this->periodeAktif->tahun - 1)) ? '27 September' : "awal bulan kegiatan";
                $this->gagal[] = "Baris {$nomor} ({$mitra->nama}): Tanggal deadline tidak boleh sebelum {$pesanTgl}.";
                continue;
            }
 
            // Cek apakah mitra ini sudah mengumpulkan di kegiatan ini
            $kegiatanMitra = DetailKegiatanMitra::where('id_kegiatan', $this->kegiatan->id_kegiatan)
                ->where('id_tim', $this->tim->id_tim)
                ->where('kode_mitra', $mitra->kode_mitra)
                ->first();
 
            if ($kegiatanMitra && $kegiatanMitra->tanggal_pengumpulan) {
                $this->gagal[] = "Baris {$nomor} ({$mitra->nama}): Mitra sudah mengumpulkan dokumen, tidak dapat mengubah deadline.";
                continue;
            }
 
            // Simpan / Update
            DetailKegiatanMitra::updateOrCreate(
                [
                    'id_kegiatan' => $this->kegiatan->id_kegiatan,
                    'id_tim'      => $this->tim->id_tim,
                    'kode_mitra'  => $mitra->kode_mitra,
                ],
                [
                    'tanggal_deadline' => $tanggalDeadline,
                ]
            );
 
            $this->berhasil++;
        }
    }
}
