<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat Mitra Teladan — {{ $konfirmasi->mitra->nama }}</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    {{-- QR Code library --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <style>
        /* ── Reset & Base ── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            padding: 32px 16px;
            color: #1e293b;
        }

        /* ── Toolbar (only on screen) ── */
        .toolbar {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
            padding: 12px 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 4px rgba(0,0,0,.08);
            width: 100%;
            max-width: 860px;
        }
        .toolbar-title { font-size: 14px; font-weight: 600; color: #334155; flex: 1; }
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 18px; border-radius: 8px; font-size: 13px;
            font-weight: 600; cursor: pointer; border: none; text-decoration: none;
            transition: all .15s;
        }
        .btn-primary { background: #002b6a; color: white; }
        .btn-primary:hover { background: #00409e; }
        .btn-ghost  { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }
        .btn-ghost:hover { background: #e2e8f0; }

        /* ══ SHARED PAPER STYLES ══ */
        .cert-paper {
            width: 860px;
            background: #ffffff;
            border-radius: 6px;
            box-shadow: 0 8px 32px rgba(0,0,0,.12);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        /* spacing between pages on screen */
        .cert-paper + .cert-paper {
            margin-top: 28px;
        }

        /* ── Decorative top bar ── */
        .cert-topbar {
            height: 8px;
            background: linear-gradient(90deg, #002b6a 0%, #0057c8 50%, #00bcd4 100%);
            flex-shrink: 0;
        }

        /* ── Decorative bottom bar ── */
        .cert-bottombar {
            height: 4px;
            background: linear-gradient(90deg, #00bcd4 0%, #0057c8 50%, #002b6a 100%);
            flex-shrink: 0;
        }

        /* ── Corner accent ── */
        .cert-corner-tl, .cert-corner-br {
            position: absolute;
            width: 60px;
            height: 60px;
            opacity: .06;
        }
        .cert-corner-tl { top: 8px; left: 8px; border-top: 3px solid #002b6a; border-left: 3px solid #002b6a; }
        .cert-corner-br { bottom: 4px; right: 8px; border-bottom: 3px solid #002b6a; border-right: 3px solid #002b6a; }

        /* ════════════════════════════════════════
           PAGE 1 — MAIN CERTIFICATE
        ════════════════════════════════════════ */
        .cert-body {
            display: flex;
            flex: 1;
            padding: 44px 52px 36px;
            gap: 40px;
            min-height: 540px;
        }

        /* ── Left column ── */
        .cert-left {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* ── Header logo & institution ── */
        .cert-institution { display: flex; align-items: center; gap: 14px; margin-bottom: 28px; }
        .cert-logo { width: 60px; height: auto; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .cert-logo img { width: 100%; height: auto; object-fit: contain; }
        .cert-inst-name { font-size: 13px; font-weight: 600; color: #002b6a; letter-spacing: .5px; text-transform: uppercase; }
        .cert-inst-sub  { font-size: 11px; color: #64748b; margin-top: 1px; }

        /* ── Certificate main text ── */
        .cert-label    { font-size: 11px; font-weight: 500; letter-spacing: 3px; text-transform: uppercase; color: #64748b; margin-bottom: 6px; }
        .cert-title    { font-family: 'Cormorant Garamond', serif; font-size: 42px; font-weight: 700; color: #002b6a; line-height: 1.05; margin-bottom: 4px; }
        .cert-subtitle { font-family: 'Cormorant Garamond', serif; font-size: 17px; font-style: italic; color: #475569; margin-bottom: 28px; }
        .cert-given    { font-size: 12px; color: #64748b; margin-bottom: 6px; }
        .cert-name     { font-family: 'Cormorant Garamond', serif; font-size: 34px; font-weight: 700; color: #0f172a; line-height: 1.1; border-bottom: 2px solid #002b6a; padding-bottom: 8px; margin-bottom: 6px; }
        .cert-id       { font-size: 11px; color: #94a3b8; font-family: 'Inter', monospace; letter-spacing: .5px; margin-bottom: 20px; }

        /* ── Achievement badge ── */
        .cert-achievement {
            display: flex; align-items: center; gap: 12px;
            background: linear-gradient(135deg, #f0f6ff, #e8f4fd);
            border: 1px solid #bfdbfe; border-radius: 10px;
            padding: 14px 18px; margin-bottom: 24px;
        }
        .cert-achievement-medal  { font-size: 32px; flex-shrink: 0; }
        .cert-achievement-rank   { font-size: 11px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; color: #002b6a; }
        .cert-achievement-label  { font-family: 'Cormorant Garamond', serif; font-size: 18px; font-weight: 700; color: #1e3a5f; margin-top: 1px; }
        .cert-achievement-period { font-size: 11px; color: #64748b; margin-top: 2px; }

        /* ── Signature area ── */
        .cert-signatures { display: flex; gap: 40px; margin-top: auto; }
        .cert-sig        { flex: 1; text-align: center; }
        .cert-sig-line   { width: 100%; height: 1px; background: #94a3b8; margin-bottom: 6px; }
        .cert-sig-name   { font-size: 12px; font-weight: 600; color: #1e293b; }
        .cert-sig-role   { font-size: 10px; color: #64748b; margin-top: 2px; }
        .cert-sig-date   { font-size: 10px; color: #94a3b8; margin-top: 4px; font-style: italic; }

        /* ── Right column ── */
        .cert-right {
            width: 168px; flex-shrink: 0;
            display: flex; flex-direction: column; align-items: center; justify-content: space-between;
            border-left: 1px solid #e2e8f0; padding-left: 32px;
        }

        /* ── Score badge ── */
        .cert-score-wrap  { text-align: center; margin-top: 8px; }
        .cert-score-label { font-size: 9px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; color: #94a3b8; margin-bottom: 6px; }
        .cert-score-circle {
            width: 96px; height: 96px; border-radius: 50%;
            background: linear-gradient(135deg, #002b6a, #0057c8);
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            margin: 0 auto 8px; box-shadow: 0 4px 16px rgba(0,43,106,.25);
        }
        .cert-score-val  { font-family: 'Cormorant Garamond', serif; font-size: 26px; font-weight: 700; color: white; line-height: 1; }
        .cert-score-unit { font-size: 9px; color: #93c5fd; margin-top: 2px; letter-spacing: 1px; text-transform: uppercase; }
        .cert-score-desc { font-size: 10px; color: #64748b; text-align: center; line-height: 1.4; }

        /* ── QR Code ── */
        .cert-qr-wrap  { text-align: center; }
        #qrcode        { margin: 0 auto; }
        #qrcode canvas, #qrcode img { border-radius: 4px; }
        .cert-qr-label { font-size: 9px; color: #94a3b8; margin-top: 6px; letter-spacing: .5px; }
        .cert-nomor    { font-size: 9px; font-family: 'Inter', monospace; color: #cbd5e1; text-align: center; margin-top: 8px; letter-spacing: .5px; }


        /* ════════════════════════════════════════
           PAGE 2 — BREAKDOWN NILAI
        ════════════════════════════════════════ */
        .page2-body { padding: 40px 52px 36px; }

        /* ── Page 2 header ── */
        .p2-header {
            display: flex; align-items: center; gap: 14px;
            margin-bottom: 28px; padding-bottom: 20px;
            border-bottom: 1px solid #e2e8f0;
        }
        .p2-logo    { width: 52px; flex-shrink: 0; }
        .p2-logo img{ width: 100%; height: auto; object-fit: contain; }
        .p2-inst    { flex: 1; }
        .p2-inst-name { font-size: 12px; font-weight: 600; color: #002b6a; letter-spacing: .5px; text-transform: uppercase; }
        .p2-inst-sub  { font-size: 10px; color: #64748b; margin-top: 1px; }
        .p2-meta       { text-align: right; }
        .p2-meta-nomor { font-size: 10px; color: #94a3b8; font-family: 'Inter', monospace; }
        .p2-meta-page  { font-size: 9px; color: #94a3b8; margin-top: 2px; }

        /* ── Page 2 title ── */
        .p2-title     { font-family: 'Cormorant Garamond', serif; font-size: 30px; font-weight: 700; color: #002b6a; margin-bottom: 4px; }
        .p2-subtitle  { font-size: 12px; color: #64748b; margin-bottom: 28px; }
        .p2-subtitle span { font-weight: 600; color: #1e293b; }

        /* ── Kriteria cards ── */
        .kriteria-grid { display: flex; flex-direction: column; gap: 12px; margin-bottom: 24px; }

        .kriteria-card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
        }

        .kriteria-card-head {
            display: flex; align-items: center; gap: 14px;
            background: linear-gradient(90deg, #f8fafc, #f1f5f9);
            padding: 12px 18px;
            border-bottom: 1px solid #e2e8f0;
        }

        .kriteria-badge {
            width: 40px; height: 40px; border-radius: 8px; flex-shrink: 0;
            background: linear-gradient(135deg, #002b6a, #0057c8);
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 700; color: white;
            font-family: 'Cormorant Garamond', serif;
        }

        .kriteria-info   { flex: 1; }
        .kriteria-nama   { font-size: 13px; font-weight: 600; color: #1e293b; }
        .kriteria-bobot  { font-size: 10px; color: #64748b; margin-top: 2px; }

        .kriteria-utility {
            text-align: right;
        }
        .kriteria-utility-val  { font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 700; color: #002b6a; line-height: 1; }
        .kriteria-utility-lbl  { font-size: 9px; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; }

        .kriteria-card-body {
            padding: 12px 18px;
            display: flex; align-items: center; justify-content: space-between; gap: 16px;
        }

        .calc-row {
            display: flex; align-items: center; gap: 10px;
            font-size: 11px; color: #64748b;
        }
        .calc-chip {
            background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 5px;
            padding: 4px 10px; font-size: 11px;
        }
        .calc-chip span { font-weight: 600; color: #1e293b; }
        .calc-op { color: #cbd5e1; font-weight: 600; font-size: 13px; }

        .terbobot-chip {
            background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 7px;
            padding: 6px 14px; text-align: right; flex-shrink: 0;
        }
        .terbobot-lbl { font-size: 9px; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; }
        .terbobot-val { font-family: 'Cormorant Garamond', serif; font-size: 20px; font-weight: 700; color: #002b6a; line-height: 1.1; }

        /* Progress bar */
        .kriteria-progress { padding: 0 18px 12px; }
        .progress-track    { height: 5px; background: #f1f5f9; border-radius: 9999px; overflow: hidden; }
        .progress-fill     { height: 100%; background: linear-gradient(90deg, #002b6a, #0057c8); border-radius: 9999px; transition: width .5s; }

        /* Raw value badge */
        .raw-badge {
            display: inline-flex; align-items: center; gap: 5px;
            font-size: 10px; color: #64748b; margin-left: auto;
        }
        .raw-badge-dot { width: 5px; height: 5px; border-radius: 50%; background: #94a3b8; }

        /* ── Total skor box ── */
        .total-box {
            background: linear-gradient(135deg, #f0f6ff 0%, #e8f4fd 100%);
            border: 2px solid #bfdbfe;
            border-radius: 12px;
            padding: 20px 28px;
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 24px;
        }
        .total-box-left {}
        .total-box-lbl  { font-size: 9px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: #64748b; margin-bottom: 4px; }
        .total-box-desc { font-size: 11px; color: #475569; }
        .total-box-right { text-align: right; }
        .total-box-val   { font-family: 'Cormorant Garamond', serif; font-size: 52px; font-weight: 700; color: #002b6a; line-height: 1; }
        .total-box-unit  { font-size: 10px; color: #64748b; text-transform: uppercase; letter-spacing: 1px; margin-top: 2px; }

        /* ── Footer ── */
        .p2-footer {
            padding-top: 16px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
        }
        .p2-footer p { font-size: 9px; color: #94a3b8; line-height: 1.7; }


        /* ══ PRINT STYLES ══ */
        @media print {
            body { background: white; padding: 0; margin: 0; }
            .toolbar { display: none !important; }

            .cert-paper {
                box-shadow: none;
                border-radius: 0;
                width: 100%;
                break-inside: avoid;
                page-break-inside: avoid;
            }

            /* Each paper on its own page */
            .cert-paper { page-break-after: always; }
            .cert-paper:last-child { page-break-after: auto; }

            /* No margin between pages when printing */
            .cert-paper + .cert-paper { margin-top: 0; }

            @page { size: A4 landscape; margin: 0; }
        }

        /* ── Responsive ── */
        @media (max-width: 900px) {
            .cert-paper { width: 100%; min-width: 320px; }
            .cert-body  { padding: 28px 24px 24px; gap: 24px; }
            .cert-title { font-size: 32px; }
            .page2-body { padding: 28px 24px 24px; }
        }
    </style>
</head>
<body>

    {{-- Toolbar --}}
    <div class="toolbar">
        <span class="toolbar-title">
            🎓 Sertifikat Mitra Teladan — {{ $konfirmasi->mitra->nama }}
        </span>
        <a href="{{ route('admin.sertifikat.cetak-semua', $periode->id) }}" class="btn btn-ghost">
            Cetak Semua (5)
        </a>
        <a href="{{ route('admin.laporan.index') }}" class="btn btn-ghost">
            ← Kembali
        </a>
        <button onclick="window.print()" class="btn btn-primary">
            🖨 Cetak / Save PDF
        </button>
    </div>


    {{-- ════════════════════════════════════════
         PAGE 1 — SERTIFIKAT UTAMA
    ════════════════════════════════════════ --}}
    <div class="cert-paper">
        <div class="cert-topbar"></div>
        <div class="cert-corner-tl"></div>
        <div class="cert-corner-br"></div>

        <div class="cert-body">

            {{-- ── LEFT ── --}}
            <div class="cert-left">

                <div>
                    <div class="cert-institution">
                        <div class="cert-logo">
                            <img src="{{ asset('images/logo_bps.png') }}" alt="Logo BPS">
                        </div>
                        <div>
                            <div class="cert-inst-name">Badan Pusat Statistik</div>
                            <div class="cert-inst-sub">Program AMS — Anugerah Mitra Statistik</div>
                        </div>
                    </div>

                    <p class="cert-label">Sertifikat Penghargaan</p>
                    <h1 class="cert-title">Mitra<br>Teladan</h1>
                    <p class="cert-subtitle">Anugerah Mitra Statistik {{ $periode->tahun }}</p>

                    <p class="cert-given">Diberikan kepada:</p>
                    <h2 class="cert-name">{{ $konfirmasi->mitra->nama }}</h2>
                    <p class="cert-id">Kode Mitra: {{ $konfirmasi->mitra->kode_mitra }}</p>

                    {{-- Achievement --}}
                    <div class="cert-achievement">
                        <div class="cert-achievement-medal">
                            @php
                                $medals = ['🥇','🥈','🥉','🏅','🏅'];
                                echo $medals[($konfirmasi->ranking_final - 1)] ?? '🏅';
                            @endphp
                        </div>
                        <div>
                            <div class="cert-achievement-rank">Peringkat {{ $konfirmasi->ranking_final }} dari 5</div>
                            <div class="cert-achievement-label">Top 5 Mitra Teladan</div>
                            <div class="cert-achievement-period">Periode AMS Tahun {{ $periode->tahun }}</div>
                        </div>
                    </div>
                </div>

                {{-- Signatures --}}
                <div class="cert-signatures">
                    <div class="cert-sig">
                        <div style="height:40px;"></div>
                        <div class="cert-sig-line"></div>
                        <div class="cert-sig-name">
                            {{ $konfirmasi->konfirmator->nama ?? $konfirmasi->konfirmator->name ?? 'Supervisor' }}
                        </div>
                        <div class="cert-sig-role">Supervisor / Kepala BPS</div>
                        <div class="cert-sig-date">
                            {{ \Carbon\Carbon::parse($konfirmasi->confirmed_at)->translatedFormat('d F Y') }}
                        </div>
                    </div>
                    <div class="cert-sig">
                        <div style="height:40px;"></div>
                        <div class="cert-sig-line"></div>
                        <div class="cert-sig-name">Administrator Sistem</div>
                        <div class="cert-sig-role">AMS — Sistem Penilaian Mitra</div>
                        <div class="cert-sig-date">{{ now()->translatedFormat('d F Y') }}</div>
                    </div>
                </div>

            </div>{{-- /cert-left --}}

            {{-- ── RIGHT ── --}}
            <div class="cert-right">

                {{-- Score --}}
                <div class="cert-score-wrap">
                    <div class="cert-score-label">Skor SMART</div>
                    <div class="cert-score-circle">
                        <div class="cert-score-val">
                            {{ $hasilSmart ? number_format($hasilSmart->nilai_akhir * 100, 1) : '—' }}
                        </div>
                        <div class="cert-score-unit">poin</div>
                    </div>
                    <div class="cert-score-desc">
                        Berdasarkan metode<br>SMART (Simple Multi<br>Attribute Rating Technique)
                    </div>
                </div>

                {{-- QR Code --}}
                <div class="cert-qr-wrap">
                    <div id="qrcode"></div>
                    <div class="cert-qr-label">Scan untuk verifikasi</div>
                    <div class="cert-nomor">{{ $nomorSertifikat }}</div>
                </div>

            </div>{{-- /cert-right --}}

        </div>{{-- /cert-body --}}

        <div class="cert-bottombar"></div>
    </div>{{-- /page 1 --}}


    {{-- ════════════════════════════════════════
         PAGE 2 — RINCIAN PENILAIAN
    ════════════════════════════════════════ --}}
    <div class="cert-paper">
        <div class="cert-topbar"></div>
        <div class="cert-corner-tl"></div>
        <div class="cert-corner-br"></div>

        <div class="page2-body">

            {{-- Header --}}
            <div class="p2-header">
                <div class="p2-logo">
                    <img src="{{ asset('images/logo_bps.png') }}" alt="Logo BPS">
                </div>
                <div class="p2-inst">
                    <div class="p2-inst-name">Badan Pusat Statistik</div>
                    <div class="p2-inst-sub">Program AMS — Anugerah Mitra Statistik</div>
                </div>
                <div class="p2-meta">
                    <div class="p2-meta-nomor">{{ $nomorSertifikat }}</div>
                    <div class="p2-meta-page">Halaman 2 dari 2</div>
                </div>
            </div>

            {{-- Title --}}
            <h2 class="p2-title">Rincian Penilaian</h2>
            <p class="p2-subtitle">
                Breakdown kriteria metode SMART untuk
                <span>{{ $konfirmasi->mitra->nama }}</span>
                &mdash; Periode {{ $periode->tahun }}
            </p>

            {{-- Kriteria cards --}}
            <div class="kriteria-grid">
                @foreach ($breakdownKriteria as $k)
                    @php
                        $pct = round($k['utility'] * 100, 1); // utility 0–1 → 0–100%
                    @endphp
                    <div class="kriteria-card">

                        {{-- Card head --}}
                        <div class="kriteria-card-head">
                            <div class="kriteria-badge">{{ $k['kode'] }}</div>
                            <div class="kriteria-info">
                                <div class="kriteria-nama">{{ $k['nama'] }}</div>
                                <div class="kriteria-bobot">
                                    Bobot: <strong>{{ number_format($k['bobot'] * 100, 2) }}%</strong>
                                    @if ($k['raw'] !== null)
                                        &ensp;·&ensp; Nilai Mentah: <strong>{{ is_numeric($k['raw']) ? number_format((float)$k['raw'], 2) : $k['raw'] }}</strong>
                                    @endif
                                </div>
                            </div>
                            <div class="kriteria-utility">
                                <div class="kriteria-utility-val">{{ number_format($k['utility'], 4) }}</div>
                                <div class="kriteria-utility-lbl">Nilai Utilitas</div>
                            </div>
                        </div>

                        {{-- Card body: formula --}}
                        <div class="kriteria-card-body">
                            <div class="calc-row">
                                <div class="calc-chip">Utilitas: <span>{{ number_format($k['utility'], 4) }}</span></div>
                                <div class="calc-op">×</div>
                                <div class="calc-chip">Bobot: <span>{{ number_format($k['bobot'], 4) }}</span></div>
                                <div class="calc-op">=</div>
                            </div>
                            <div class="terbobot-chip">
                                <div class="terbobot-lbl">Nilai Terbobot</div>
                                <div class="terbobot-val">{{ number_format($k['nilai_terbobot'], 4) }}</div>
                            </div>
                        </div>

                        {{-- Progress bar --}}
                        <div class="kriteria-progress">
                            <div class="progress-track">
                                <div class="progress-fill" style="width: {{ min($pct, 100) }}%"></div>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>

            {{-- Total Skor --}}
            <div class="total-box">
                <div class="total-box-left">
                    <div class="total-box-lbl">Nilai Akhir SMART</div>
                    <div class="total-box-desc">
                        Akumulasi dari {{ count($breakdownKriteria) }} kriteria penilaian
                        &nbsp;·&nbsp; Periode AMS {{ $periode->tahun }}
                    </div>
                </div>
                <div class="total-box-right">
                    <div class="total-box-val">
                        {{ $hasilSmart ? number_format($hasilSmart->nilai_akhir * 100, 1) : '—' }}
                    </div>
                    <div class="total-box-unit">dari 100 poin</div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="p2-footer">
                <p>
                    Dokumen ini merupakan bagian tidak terpisahkan dari Sertifikat Mitra Teladan Nomor {{ $nomorSertifikat }}.<br>
                    Diterbitkan oleh Sistem AMS (Anugerah Mitra Statistik) — Badan Pusat Statistik
                </p>
            </div>

        </div>{{-- /page2-body --}}

        <div class="cert-bottombar"></div>
    </div>{{-- /page 2 --}}


    <script>
        // Generate QR Code
        const verifyUrl = '{{ url('/') }}/sertifikat/verifikasi/{{ $nomorSertifikat }}';
        new QRCode(document.getElementById('qrcode'), {
            text: verifyUrl,
            width: 100,
            height: 100,
            colorDark: '#002b6a',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.M
        });
    </script>
</body>
</html>