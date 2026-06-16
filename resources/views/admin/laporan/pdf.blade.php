<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Resmi {{ $periode->nama_periode ?: 'AMS ' . $periode->tahun }} — BPS Kota Padang</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 11px; color: #111; }
        
        /* --- KOP SURAT TERBARU (3 KOLOM: LOGO BPS - TEKS - LOGO BERAKHLAK) --- */
        .kop { 
            display: flex; 
            align-items: flex-end; 
            justify-content: space-between;
            border-bottom: 3px solid #000; 
            padding-bottom: 8px; 
            margin-bottom: 20px; 
            width: 100%;
        }
        .kop-logo-bps { width: 120px; height: auto; }
        .kop-text { 
            flex: 1; 
            text-align: left; 
            padding-left: 15px;
        }
        .kop-text h1 { 
            font-size: 18px; 
            font-weight: bold; 
            text-transform: uppercase; 
            font-style: italic;
            color: #000;
            line-height: 1.1;
        }
        .kop-text h2.nama-kota {
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            font-style: italic;
            color: #000;
            margin-bottom: 4px;
        }
        .kop-text p { 
            font-size: 9px; 
            color: #000; 
            margin-top: 1px;
            line-height: 1.3;
        }
        /* UKURAN LOGO BERAKHLAK DIPERBESAR DI SINI */
        .kop-logo-berakhlak { width: 250px; height: auto; margin-bottom: -10px; }
        
        /* --- STYLE KONTEN --- */
        h2.judul-laporan { font-size: 13px; text-align: center; text-transform: uppercase; margin-bottom: 4px; }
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

        /* Style untuk teks Justifikasi & Keterangan */
        .keterangan-cell { font-size: 8px; line-height: 1.2; color: #444; }
        .label-ketua { font-weight: bold; color: #1e40af; }
        .label-pimpinan { font-weight: bold; color: #b91c1c; }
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

    {{-- KOP SURAT BARU SESUAI REFERENSI GAMBAR --}}
    <div class="kop">
        {{-- Logo BPS di Kiri --}}
        <img src="{{ asset('images/logo_bps.png') }}" alt="Logo BPS" class="kop-logo-bps" onerror="this.style.display='none'">
        
        {{-- Teks Tengah --}}
        <div class="kop-text">
            <h1>Badan Pusat Statistik</h1>
            <h2 class="nama-kota">Kota Padang</h2>
            <p>Jalan Raya By Pass Km 13 Kel. Sungai Sapih Kec. Kuranji Kota Padang, Telepon (0751) 498515</p>
            <p>Homepage: padangkota.bps.go.id E-mail: bps1371@bps.go.id</p>
        </div>
        
        {{-- Logo BerAKHLAK di Kanan (Ukuran diperbesar) --}}
        <img src="{{ asset('images/logo_berakhlak.png') }}" alt="Logo BerAKHLAK" class="kop-logo-berakhlak" onerror="this.style.display='none'">
    </div>

    {{-- Judul --}}
    <h2 class="judul-laporan">Laporan Hasil Anugrah Mitra Statistik (AMS)</h2>
    <h3>{{ $periode->nama_periode ?: 'Periode ' . $periode->tahun }} — BPS Kota Padang</h3>

    {{-- Info AHP --}}
    <div class="info-box">
        <div class="info-grid">
            <div class="info-item">
                <p>Periode</p>
                <p>{{ $periode->nama_periode ?: 'AMS ' . $periode->tahun }}</p>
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
    <p class="section-title">Bobot Kriteria (%)</p>
    <div class="bobot-grid">
        @foreach($kriteria as $k)
        <div class="bobot-item">
            <div class="persen">{{ $bobotMap[$k->kode] ?? 0 }}%</div>
            <div class="label">{{ $k->kode }} — {{ $k->nama }}</div>
        </div>
        @endforeach
    </div>

    {{-- Tabel Mitra Teladan --}}
    <p class="section-title">Mitra Teladan Terpilih</p>
    <table>
        <thead>
            <tr>
                <th width="65">Ranking</th>
                <th width="85">Kode Mitra</th>
                <th>Nama Mitra</th>
                @foreach($kriteria as $k)
                <th width="35" style="text-align:center">{{ $k->kode }}</th>
                @endforeach
                <th width="55" style="text-align:center">Nilai</th>
                <th width="140">Justifikasi & Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($teladan as $t)
            @php
                $hs     = $hasil[$t->kode_mitra] ?? null;
                $detail = $hs ? (json_decode($hs->detail_raw, true) ?? []) : [];
                $rowClass = $t->ranking_final == 1 ? 'rank-1' : ($t->ranking_final == 2 ? 'rank-2' : ($t->ranking_final == 3 ? 'rank-3' : ''));
                $badgeClass = $t->ranking_final == 1 ? 'badge-gold' : ($t->ranking_final == 2 ? 'badge-silver' : ($t->ranking_final == 3 ? 'badge-bronze' : 'badge-blue'));
                $medal = $t->ranking_final == 1 ? '🥇' : ($t->ranking_final == 2 ? '🥈' : ($t->ranking_final == 3 ? '🥉' : ''));

                // Ambil Justifikasi dari tabel Usulan
                $justifikasiKetua = \App\Models\Usulan::where('kode_mitra', $t->kode_mitra)
                                    ->where('id_periode', $periode->id_periode)
                                    ->first();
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

                {{-- Kolom Justifikasi --}}
                <td class="keterangan-cell">
                    @if($justifikasiKetua && $justifikasiKetua->alasan_pengusulan)
                        <div style="margin-bottom: 3px;">
                            <span class="label-ketua">Ketua Tim:</span> 
                            "{{ $justifikasiKetua->alasan_pengusulan }}"
                        </div>
                    @endif

                    @if($t->catatan)
                        <div>
                            <span class="label-pimpinan">Pimpinan:</span> 
                            {{ $t->catatan }}
                        </div>
                    @endif

                    @if(!$t->catatan && (!$justifikasiKetua || !$justifikasiKetua->alasan_pengusulan))
                        <span style="color:#ccc">Tidak ada catatan khusus.</span>
                    @endif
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