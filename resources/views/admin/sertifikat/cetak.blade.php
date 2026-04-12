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

        /* ── Certificate Paper ── */
        .cert-paper {
            width: 860px;
            min-height: 570px;
            background: #ffffff;
            border-radius: 6px;
            box-shadow: 0 8px 32px rgba(0,0,0,.12);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        /* ── Decorative top bar ── */
        .cert-topbar {
            height: 8px;
            background: linear-gradient(90deg, #002b6a 0%, #0057c8 50%, #00bcd4 100%);
            flex-shrink: 0;
        }

        /* ── Main layout ── */
        .cert-body {
            display: flex;
            flex: 1;
            padding: 44px 52px 36px;
            gap: 40px;
        }

        /* ── Left column ── */
        .cert-left {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* ── Header logo & institution ── */
        .cert-institution {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 28px;
        }
        .cert-logo {
            width: 60px; /* Ukuran bisa disesuaikan */
            height: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .cert-logo img {
            width: 100%;
            height: auto;
            object-fit: contain;
        }
        .cert-inst-text {}
        .cert-inst-name {
            font-size: 13px;
            font-weight: 600;
            color: #002b6a;
            letter-spacing: .5px;
            text-transform: uppercase;
        }
        .cert-inst-sub {
            font-size: 11px;
            color: #64748b;
            margin-top: 1px;
        }

        /* ── Certificate main text ── */
        .cert-label {
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: 6px;
        }
        .cert-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 42px;
            font-weight: 700;
            color: #002b6a;
            line-height: 1.05;
            margin-bottom: 4px;
        }
        .cert-subtitle {
            font-family: 'Cormorant Garamond', serif;
            font-size: 17px;
            font-style: italic;
            color: #475569;
            margin-bottom: 28px;
        }

        .cert-given {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 6px;
        }

        .cert-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 34px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.1;
            border-bottom: 2px solid #002b6a;
            padding-bottom: 8px;
            margin-bottom: 6px;
        }

        .cert-id {
            font-size: 11px;
            color: #94a3b8;
            font-family: 'Inter', monospace;
            letter-spacing: .5px;
            margin-bottom: 20px;
        }

        /* ── Achievement badge ── */
        .cert-achievement {
            display: flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, #f0f6ff, #e8f4fd);
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 24px;
        }
        .cert-achievement-medal {
            font-size: 32px;
            flex-shrink: 0;
        }
        .cert-achievement-text {}
        .cert-achievement-rank {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #002b6a;
        }
        .cert-achievement-label {
            font-family: 'Cormorant Garamond', serif;
            font-size: 18px;
            font-weight: 700;
            color: #1e3a5f;
            margin-top: 1px;
        }
        .cert-achievement-period {
            font-size: 11px;
            color: #64748b;
            margin-top: 2px;
        }

        /* ── Signature area ── */
        .cert-signatures {
            display: flex;
            gap: 40px;
            margin-top: auto;
        }
        .cert-sig {
            flex: 1;
            text-align: center;
        }
        .cert-sig-line {
            width: 100%;
            height: 1px;
            background: #94a3b8;
            margin-bottom: 6px;
        }
        .cert-sig-name {
            font-size: 12px;
            font-weight: 600;
            color: #1e293b;
        }
        .cert-sig-role {
            font-size: 10px;
            color: #64748b;
            margin-top: 2px;
        }
        .cert-sig-date {
            font-size: 10px;
            color: #94a3b8;
            margin-top: 4px;
            font-style: italic;
        }

        /* ── Right column ── */
        .cert-right {
            width: 168px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            border-left: 1px solid #e2e8f0;
            padding-left: 32px;
        }

        /* ── Score badge ── */
        .cert-score-wrap {
            text-align: center;
            margin-top: 8px;
        }
        .cert-score-label {
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 6px;
        }
        .cert-score-circle {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            background: linear-gradient(135deg, #002b6a, #0057c8);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin: 0 auto 8px;
            box-shadow: 0 4px 16px rgba(0,43,106,.25);
        }
        .cert-score-val {
            font-family: 'Cormorant Garamond', serif;
            font-size: 26px;
            font-weight: 700;
            color: white;
            line-height: 1;
        }
        .cert-score-unit {
            font-size: 9px;
            color: #93c5fd;
            margin-top: 2px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .cert-score-desc {
            font-size: 10px;
            color: #64748b;
            text-align: center;
            line-height: 1.4;
        }

        /* ── QR Code ── */
        .cert-qr-wrap {
            text-align: center;
        }
        #qrcode { margin: 0 auto; }
        #qrcode canvas, #qrcode img { border-radius: 4px; }
        .cert-qr-label {
            font-size: 9px;
            color: #94a3b8;
            margin-top: 6px;
            letter-spacing: .5px;
        }

        /* ── Nomor sertifikat ── */
        .cert-nomor {
            font-size: 9px;
            font-family: 'Inter', monospace;
            color: #cbd5e1;
            text-align: center;
            margin-top: 8px;
            letter-spacing: .5px;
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
        .cert-corner-tl {
            top: 8px; left: 8px;
            border-top: 3px solid #002b6a;
            border-left: 3px solid #002b6a;
        }
        .cert-corner-br {
            bottom: 4px; right: 8px;
            border-bottom: 3px solid #002b6a;
            border-right: 3px solid #002b6a;
        }

        /* ══ PRINT STYLES ══ */
        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            .toolbar { display: none !important; }
            .cert-paper {
                width: 100%;
                box-shadow: none;
                border-radius: 0;
                min-height: 100vh;
            }
            @page {
                size: A4 landscape;
                margin: 0;
            }
        }

        /* ── Responsive ── */
        @media (max-width: 900px) {
            .cert-paper { width: 100%; min-width: 320px; }
            .cert-body { padding: 28px 24px 24px; gap: 24px; }
            .cert-title { font-size: 32px; }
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

    {{-- Certificate --}}
    <div class="cert-paper">
        <div class="cert-topbar"></div>
        <div class="cert-corner-tl"></div>
        <div class="cert-corner-br"></div>

        <div class="cert-body">

            {{-- ── LEFT ── --}}
            <div class="cert-left">

                {{-- Institution --}}
                <div>
                    <div class="cert-institution">
                        <div class="cert-logo">
                            <img src="{{ asset('images/logo_bps.png') }}" alt="Logo BPS">
                        </div>
                        <div class="cert-inst-text">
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
                        <div class="cert-achievement-text">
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
    </div>

    <script>
        // Generate QR Code berisi nomor sertifikat + URL verifikasi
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