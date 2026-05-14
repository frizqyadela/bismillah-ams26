<?php
namespace App\Imports;

use App\Models\Mitra;
use App\Models\Periode;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class MitraImport implements ToCollection, WithHeadingRow
{
    public int $berhasil    = 0;
    public int $dilewati    = 0;
    public int $duplikat    = 0;
    public int $sampah      = 0;
    public array $sampahIds = [];
    public array $gagal     = [];

    /**
     * Normalisasi key heading: lowercase, hilangkan spasi/strip berlebih.
     * "Tanggal Lahir" → "tanggal_lahir", "NO TELP" → "no_telp"
     */
    private function normalizeKey(string $key): string
    {
        return strtolower(preg_replace('/[\s\-]+/', '_', trim($key)));
    }

    /**
     * Cari nilai dari row dengan berbagai kemungkinan nama kolom.
     */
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
        // LOGIKA BARU: Ambil tahun periode aktif untuk cadangan otomatis
        $periodeAktif = Periode::where('status', 'aktif')->first();
        $tahunOtomatis = $periodeAktif ? $periodeAktif->tahun : date('Y');

        foreach ($rows as $index => $rawRow) {
            $nomor = $index + 2; // baris Excel (1 = header, jadi data mulai baris 2)

            // Normalisasi semua key di baris ini
            $row = [];
            foreach ($rawRow->toArray() as $k => $v) {
                $row[$this->normalizeKey((string) $k)] = $v;
            }

            // Ambil nama — wajib ada
            $nama = trim((string) $this->get($row, ['nama', 'name', 'nama_mitra', 'nama lengkap']));

            if (empty($nama)) {
                $this->dilewati++;
                continue;
            }

            // Ambil Email dan No Telp SEBELUM melakukan cek duplikat
            $email = $this->get($row, ['email', 'e_mail', 'e-mail']);
            $no_telp = $this->get($row, ['no_telp', 'no_hp', 'telepon', 'hp', 'phone', 'no telepon', 'no. telepon']);

            // Cek duplikat berdasarkan Nama ATAU Email ATAU No Telp (termasuk di tempat sampah)
            $query = Mitra::withTrashed()->where('nama', $nama);

            // Hanya tambahkan filter pencarian jika email/no_telp di Excel ada isinya
            if (!empty($email)) {
                $query->orWhere('email', $email);
            }
            if (!empty($no_telp)) {
                $query->orWhere('no_telp', $no_telp);
            }

            // Jika ada yang sama, cek apakah dia ada di sampah atau aktif
            $existing = $query->first();
            if ($existing) {
                if ($existing->trashed()) {
                    $this->sampah++;
                    $this->sampahIds[] = $existing->id;
                    $restoreUrl = route('admin.trash.restore', ['type' => 'mitra', 'id' => $existing->id]);
                    $this->gagal[] = "Baris {$nomor} ({$nama}): data ini ada di <strong>Tempat Sampah</strong>. <a href='{$restoreUrl}' class='text-blue-600 underline font-bold'>Pulihkan?</a>";
                } else {
                    $this->duplikat++;
                    $this->gagal[] = "Baris {$nomor} ({$nama}): sudah terdaftar dan masih aktif, dilewati.";
                }
                continue;
            }

            // Parse tanggal lahir
            $tanggalLahir = null;
            $rawTgl = $this->get($row, ['tanggal_lahir', 'tgl_lahir', 'tanggal lahir', 'lahir']);
            if (!empty($rawTgl)) {
                try {
                    if (is_numeric($rawTgl)) {
                        // Format Excel serial number
                        $tanggalLahir = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($rawTgl)->format('Y-m-d');
                    } else {
                        // Format string: coba parse
                        $tanggalLahir = \Carbon\Carbon::parse($rawTgl)->format('Y-m-d');
                    }
                } catch (\Exception $e) {
                    $this->gagal[] = "Baris {$nomor} ({$nama}): format tanggal lahir tidak dikenali (\"{$rawTgl}\"), diisi kosong.";
                }
            }

            // Jenis kelamin: ambil huruf pertama, L atau P
            $jk = null;
            $rawJk = $this->get($row, ['jenis_kelamin', 'jk', 'gender', 'kelamin']);
            if (!empty($rawJk)) {
                $huruf = strtoupper(substr(trim((string) $rawJk), 0, 1));
                $jk = in_array($huruf, ['L', 'P']) ? $huruf : null;
                if (!$jk) {
                    // Coba "laki" → L, "perempuan" → P
                    $lower = strtolower(trim((string) $rawJk));
                    if (str_starts_with($lower, 'l')) $jk = 'L';
                    elseif (str_starts_with($lower, 'p')) $jk = 'P';
                }
            }

            try {
                Mitra::create([
                    'kode_mitra'      => Mitra::generateKodeMitra(),
                    'nama'            => $nama,
                    'posisi'          => $this->get($row, ['posisi', 'jabatan', 'position']) ?? null,
                    'tempat_lahir'    => $this->get($row, ['tempat_lahir', 'tempat lahir', 'kota_lahir']) ?? null,
                    'tanggal_lahir'   => $tanggalLahir,
                    'jenis_kelamin'   => $jk,
                    'pendidikan'      => $this->get($row, ['pendidikan', 'pendidikan_terakhir', 'education']) ?? null,
                    'pekerjaan_lain'  => $this->get($row, ['pekerjaan_lain', 'pekerjaan lain', 'pekerjaan']) ?? null,
                    'no_telp'         => $no_telp, // Gunakan variabel yang sudah di-extract di atas
                    'email'           => $email,   // Gunakan variabel yang sudah di-extract di atas
                    'alamat'          => $this->get($row, ['alamat', 'address', 'alamat_lengkap']) ?? null,
                    'status_aktif'    => true,
                    
                    // OTOMATISASI: Jika di Excel kosong, gunakan tahun dari Periode Aktif
                    'tahun_bergabung' => $this->get($row, ['tahun_bergabung', 'tahun bergabung', 'tahun_masuk', 'tahun masuk', 'thn_bergabung']) ?? $tahunOtomatis,
                ]);
                $this->berhasil++;
            } catch (\Exception $e) {
                $this->gagal[] = "Baris {$nomor} ({$nama}): gagal disimpan — " . $e->getMessage();
            }
        }
    }
}