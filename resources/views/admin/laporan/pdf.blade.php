<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Resmi AMS {{ $periode->tahun }} — BPS Kota Padang</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 11px; color: #111; }
        
        /* --- KOP SURAT BARU DENGAN LOGO --- */
        .kop { 
            display: flex; 
            align-items: center; 
            justify-content: space-between;
            border-bottom: 3px solid #002b6a; 
            padding-bottom: 15px; 
            margin-bottom: 20px; 
        }
        .kop-logo { width: 70px; height: auto; }
        .kop-text { flex: 1; text-align: center; }
        .kop-text h1 { font-size: 15px; font-weight: bold; text-transform: uppercase; color: #002b6a; }
        .kop-text p { font-size: 10px; color: #555; margin-top: 3px; }
        .kop-spacer { width: 70px; } /* Spacer transparan penyeimbang agar teks benar-benar di tengah */
        
        h2 { font-size: 13px; text-align: center; text-transform: uppercase; margin-bottom: 4px; }
        h3 { font-size: 11px; text-align: center; margin-bottom: 16px; color: #555; }
        .info-box { background: #f0f4f8; border: 1px solid #002b6a; border-radius: 6px; padding: 10px 14px; margin-bottom: 20px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 8px; }
        .info-item p:first-child { font-size: 9px; color: #888; }
        .info-item p:last-child { font-weight: bold; font-size: 11px; color: #002b6a; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background: #002b6a; color: white; padding: 8px 10px; text-align: left; font-size: 10px; }
        td { padding: 8px 10px; border-bottom: 1px solid #e5e7eb; font-size: 10px; }
        tr:nth-child(even) td { background: #f9fafb; }
        .rank-1 td { background: #fef9c3 !important; font-weight: bold; }
        .rank-2 td { background: #f3f4f6 !important; }
        .rank-3 td { background: #fff7ed !important; }
        .badge { padding: 3px 8px; border-radius: 12px; font-size: 9px; font-weight: bold; }
        .badge-gold { background: #fde68a; color: #92400e; }
        .badge-silver { background: #e5e7eb; color: #374151; }
        .badge-bronze { background: #fed7aa; color: #92400e; }
        .badge-blue { background: #dbeafe; color: #1e40af; }
        .bobot-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 8px; margin-bottom: 20px; }
        .bobot-item { text-align: center; padding: 8px; border: 1px solid #e5e7eb; border-radius: 6px; }
        .bobot-item .persen { font-size: 16px; font-weight: bold; color: #002b6a; }
        .bobot-item .label { font-size: 9px; color: #888; margin-top: 2px; }
        .ttd-area { margin-top: 40px; display: grid; grid-template-columns: 1fr 1fr; gap: 40px; }
        .ttd-box { text-align: center; }
        .ttd-box .garis { border-bottom: 1px solid #333; margin: 50px 20px 4px; }
        .footer { margin-top: 30px; text-align: center; font-size: 9px; color: #aaa; border-top: 1px solid #e5e7eb; padding-top: 10px; }
        .no-print { margin-bottom: 16px; text-align: center; }
        @media print { .no-print { display: none !important; } }
        .section-title { font-size: 11px; font-weight: bold; color: #002b6a; margin-bottom: 8px; text-transform: uppercase; border-left: 3px solid #002b6a; padding-left: 8px; }
    </style>
</head>
<body>
    {{-- Tombol cetak --}}
    <div class="no-print" style="padding: 16px;">
        <button onclick="window.print()"
            style="padding:8px 24px; background:#002b6a; color:white; border:none; border-radius:8px; cursor:pointer; font-size:13px; margin-right:8px;">
            🖨️ Cetak / Simpan PDF
        </button>
        <button onclick="window.close()"
            style="padding:8px 24px; background:#f3f4f6; color:#374151; border:none; border-radius:8px; cursor:pointer; font-size:13px;">
            Tutup
        </button>
    </div>

    {{-- KOP SURAT BERLOGO --}}
    <div class="kop">
        {{-- Nama file logo disesuaikan menjadi logo_bps.png --}}
        <img src="{{ asset('images/logo_bps.png') }}" alt="Logo BPS" class="kop-logo" onerror="this.style.display='none'">
        
        <div class="kop-text">
            <h1>Badan Pusat Statistik Kota Padang</h1>
            <p>Jl. By Pass KM. 13 Kel. Sungai Sapih Kec. Kuranji Padang 25159 | Telp. (0751) 498515</p>
            <p>Website: padangkota.bps.go.id | Email: bps1371@bps.go.id</p>
        </div>
        
        <div class="kop-spacer"></div>
    </div>

    {{-- Judul --}}
    <h2>Laporan Hasil Anugrah Mitra Statistik (AMS)</h2>
    <h3>Periode {{ $periode->tahun }} — BPS Kota Padang</h3>

    {{-- Info AHP --}}
    <div class="info-box">
        <div class="info-grid">
            <div class="info-item">
                <p>Periode</p>
                <p>AMS {{ $periode->tahun }}</p>
            </div>
            <div class="info-item">
                <p>Metode</p>
                <p>AHP + SMART</p>
            </div>
            <div class="info-item">
                <p>Konsistensi AHP</p>
                <p>CR = {{ $hasilAhp ? round($hasilAhp->cr, 4) : '-' }} {{ $hasilAhp?->status_valid ? '✓ Valid' : '' }}</p>
            </div>
        </div>
    </div>

    {{-- Bobot Kriteria --}}
    <p class="section-title">Bobot Kriteria</p>
    <div class="bobot-grid">
        @foreach($kriteria as $k)
        <div class="bobot-item">
            <div class="persen">{{ $bobotMap[$k->kode] ?? 0 }}%</div>
            <div class="label">{{ $k->kode }} — {{ $k->nama }}</div>
        </div>
        @endforeach
    </div>

    {{-- Tabel Mitra Teladan (Tanpa Kolom JK & Pendidikan) --}}
    <p class="section-title">Mitra Teladan Terpilih</p>
    <table>
        <thead>
            <tr>
                <th width="70">Ranking</th>
                <th width="100">Kode Mitra</th>
                <th>Nama Mitra</th>
                @foreach($kriteria as $k)
                <th width="50" style="text-align:center">{{ $k->kode }}</th>
                @endforeach
                <th width="80" style="text-align:center">Nilai Akhir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($teladan as $t)
            @php
                $hs     = $hasil[$t->id_mitra] ?? null;
                $detail = $hs ? (json_decode($hs->detail_raw, true) ?? []) : [];
                $rowClass = $t->ranking_final == 1 ? 'rank-1' : ($t->ranking_final == 2 ? 'rank-2' : ($t->ranking_final == 3 ? 'rank-3' : ''));
                $badgeClass = $t->ranking_final == 1 ? 'badge-gold' : ($t->ranking_final == 2 ? 'badge-silver' : ($t->ranking_final == 3 ? 'badge-bronze' : 'badge-blue'));
                $medal = $t->ranking_final == 1 ? '🥇' : ($t->ranking_final == 2 ? '🥈' : ($t->ranking_final == 3 ? '🥉' : ''));
            @endphp
            <tr class="{{ $rowClass }}">
                <td>
                    <span class="badge {{ $badgeClass }}">
                        {{ $medal }} #{{ $t->ranking_final }}
                    </span>
                </td>
                <td style="font-family:monospace; color:#555;">{{ $t->mitra->kode_mitra }}</td>
                <td><strong>{{ $t->mitra->nama }}</strong></td>
                
                {{-- Data Kriteria --}}
                @foreach($kriteria as $k)
                <td style="text-align:center">{{ $detail[$k->kode] ?? '-' }}</td>
                @endforeach
                
                <td style="text-align:center; font-weight:bold; color:#002b6a; font-size:11px;">
                    {{ $hs ? round($hs->nilai_akhir, 4) : '-' }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Tanda tangan --}}
    <div class="ttd-area">
        <div class="ttd-box">
            <p style="font-size:10px">Dibuat oleh,</p>
            <div class="garis"></div>
            <p style="font-size:10px">Administrator Sistem</p>
        </div>
        <div class="ttd-box">
            <p style="font-size:10px">Padang, {{ now()->format('d M Y') }}</p>
            <p style="font-size:10px">Kepala BPS Kota Padang,</p>
            <div class="garis"></div>
            <p style="font-size:10px; font-weight:bold; text-transform:uppercase;">
                {{ $teladan->first()?->konfirmator?->nama ?? '________________' }}
            </p>
            <p style="font-size:9px; color:#888">NIP. ________________</p>
        </div>
    </div>

    <div class="footer">
        Dokumen ini digenerate secara otomatis oleh Sistem Pendukung Keputusan AMS — BPS Kota Padang
        | {{ now()->format('d M Y, H:i') }}
    </div>

</body>
</html>