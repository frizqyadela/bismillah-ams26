<?php
namespace App\Imports;

use App\Models\Mitra;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class MitraImport implements ToModel, WithHeadingRow, SkipsOnError
{
    use SkipsErrors;

    public function model(array $row)
    {
        // Skip baris kosong
        if (empty($row['nama'])) return null;

        $sudahAda = Mitra::where('nama', trim($row['nama']))->exists();
        if ($sudahAda) return null;

        return new Mitra([
            'kode_mitra'    => \App\Models\Mitra::generateKodeMitra(),
            'nama'          => trim($row['nama']),
            'posisi'        => $row['posisi'] ?? null,
            'tempat_lahir'  => $row['tempat_lahir'] ?? null,
            'tanggal_lahir' => !empty($row['tanggal_lahir'])
                                ? \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['tanggal_lahir'])->format('Y-m-d')
                                : null,
            'jenis_kelamin' => !empty($row['jenis_kelamin'])
                                ? strtoupper(substr(trim($row['jenis_kelamin']), 0, 1))
                                : null,
            'pendidikan'    => $row['pendidikan'] ?? null,
            'pekerjaan_lain'=> $row['pekerjaan_lain'] ?? null,
            'no_telp'       => $row['no_telp'] ?? null,
            'email'         => $row['email'] ?? null,
            'alamat'        => $row['alamat'] ?? null,
            'status_aktif'  => true,
        ]);
    }
}