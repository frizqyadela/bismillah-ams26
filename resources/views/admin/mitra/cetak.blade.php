<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mitra Statistik — BPS Kota Padang</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; margin: 20px; }
        h1 { font-size: 15px; text-align: center; margin-bottom: 2px; }
        h2 { font-size: 12px; text-align: center; font-weight: normal; margin-bottom: 4px; color: #555; }
        p.sub { text-align: center; color: #888; margin-bottom: 16px; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #002b6a; color: white; padding: 6px 8px; text-align: left; font-size: 10px; }
        td { padding: 5px 8px; border-bottom: 1px solid #e5e7eb; font-size: 10px; vertical-align: top; }
        tr:nth-child(even) td { background: #f9fafb; }
        .badge { padding: 1px 6px; border-radius: 20px; font-size: 9px; font-weight: bold; }
        .aktif { background: #dcfce7; color: #166534; }
        .nonaktif { background: #f3f4f6; color: #6b7280; }
        .no-print { }
        @media print {
            .no-print { display: none !important; }
            body { margin: 10px; }
        }
    </style>
</head>
<body>

    <h1>Data Mitra Statistik</h1>
    <h2>BPS Kota Padang</h2>
    <p class="sub">Dicetak: {{ now()->format('d/m/Y H:i') }} — Total: {{ $mitra->count() }} mitra</p>

    <div class="no-print" style="text-align:center; margin-bottom:16px;">
        <button onclick="window.print()"
            style="padding:8px 24px; background:#002b6a; color:white; border:none; border-radius:8px; cursor:pointer; font-size:13px;">
            🖨️ Cetak / Simpan PDF
        </button>
    </div>

    <table>
        <thead>
            <tr>
                <th width="25">No</th>
                <th width="80">Kode Mitra</th>
                <th width="130">Nama</th>
                <th width="80">Posisi</th>
                <th width="60">TTL</th>
                <th width="30">Jenis Kelamin</th>
                <th width="70">Pendidikan</th>
                <th width="90">Pekerjaan Lain</th>
                <th width="85">No. Telp</th>
                <th width="110">Email</th>
                <th width="60">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mitra as $idx => $m)
            <tr>
                <td>{{ $idx + 1 }}</td>
                <td style="font-family:monospace; color:#1d4ed8">{{ $m->kode_mitra }}</td>
                <td><strong>{{ $m->nama }}</strong></td>
                <td>{{ $m->posisi ?? '-' }}</td>
                <td>
                    {{ $m->tempat_lahir ?? '-' }}
                    @if($m->tanggal_lahir)
                    <br>{{ $m->tanggal_lahir->format('d/m/Y') }}
                    @endif
                </td>
                <td>{{ $m->jenis_kelamin ?? '-' }}</td>
                <td>{{ $m->pendidikan ?? '-' }}</td>
                <td>{{ $m->pekerjaan_lain ?? '-' }}</td>
                <td>{{ $m->no_telp ?? '-' }}</td>
                <td style="font-size:9px">{{ $m->email ?? '-' }}</td>
                <td>
                    <span class="badge {{ $m->status_aktif ? 'aktif' : 'nonaktif' }}">
                        {{ $m->status_aktif ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <script>
        window.onload = function() { window.print(); }
    </script>
</body>
</html>