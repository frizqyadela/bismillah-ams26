<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Semua Sertifikat — AMS {{ $periode->tahun }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        /* ── Toolbar ── */
        .toolbar {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 32px;
            background: white;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 100;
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

        /* ── Pages container ── */
        .pages { padding: 32px; display: flex; flex-direction: column; gap: 32px; align-items: center; }

        /* ── Certificate Paper (reused from single) ── */
        .cert-paper {
            width: 860px;
            background: #ffffff;
            border-radius: 6px;
            box-shadow: 0 4px 20px rgba(0,0,0,.10);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .cert-topbar    { height: 8px; background: linear-gradient(90deg, #002b6a 0%, #0057c8 50%, #00bcd4 100%); flex-shrink: 0; }
        .cert-bottombar { height: 4px; background: linear-gradient(90deg, #00bcd4 0%, #0057c8 50%, #002b6a 100%); flex-shrink: 0; }
        .cert-body { display: flex; flex: 1; padding: 44px 52px 36px; gap: 40px; }
        .cert-left { flex: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .cert-right { width: 168px; flex-shrink: 0; display: flex; flex-direction: column; align-items: center; justify-content: space-between; border-left: 1px solid #e2e8f0; padding-left: 32px; }
        .cert-corner-tl, .cert-corner-br { position: absolute; width: 60px; height: 60px; opacity: .06; }
        .cert-corner-tl { top: 8px; left: 8px; border-top: 3px solid #002b6a; border-left: 3px solid #002b6a; }
        .cert-corner-br { bottom: 4px; right: 8px; border-bottom: 3px solid #002b6a; border-right: 3px solid #002b6a; }
        .cert-institution { display: flex; align-items: center; gap: 14px; margin-bottom: 28px; }
        .cert-logo { width: 52px; height: 52px; border-radius: 50%; background: linear-gradient(135deg, #002b6a, #0057c8); display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 700; color: white; letter-spacing: 1px; }
        .cert-inst-name { font-size: 13px; font-weight: 600; color: #002b6a; letter-spacing: .5px; text-transform: uppercase; }
        .cert-inst-sub  { font-size: 11px; color: #64748b; margin-top: 1px; }
        .cert-label     { font-size: 11px; font-weight: 500; letter-spacing: 3px; text-transform: uppercase; color: #64748b; margin-bottom: 6px; }
        .cert-title     { font-family: 'Cormorant Garamond', serif; font-size: 42px; font-weight: 700; color: #002b6a; line-height: 1.05; margin-bottom: 4px; }
        .cert-subtitle  { font-family: 'Cormorant Garamond', serif; font-size: 17px; font-style: italic; color: #475569; margin-bottom: 28px; }
        .cert-given     { font-size: 12px; color: #64748b; margin-bottom: 6px; }
        .cert-name      { font-family: 'Cormorant Garamond', serif; font-size: 34px; font-weight: 700; color: #0f172a; line-height: 1.1; border-bottom: 2px solid #002b6a; padding-bottom: 8px; margin-bottom: 6px; }
        .cert-id        { font-size: 11px; color: #94a3b8; font-family: 'Inter', monospace; letter-spacing: .5px; margin-bottom: 20px; }
        .cert-achievement { display: flex; align-items: center; gap: 12px; background: linear-gradient(135deg, #f0f6ff, #e8f4fd); border: 1px solid #bfdbfe; border-radius: 10px; padding: 14px 18px; margin-bottom: 24px; }
        .cert-achievement-medal { font-size: 32px; flex-shrink: 0; }
        .cert-achievement-rank  { font-size: 11px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; color: #002b6a; }
        .cert-achievement-label { font-family: 'Cormorant Garamond', serif; font-size: 18px; font-weight: 700; color: #1e3a5f; margin-top: 1px; }
        .cert-achievement-period{ font-size: 11px; color: #64748b; margin-top: 2px; }
        .cert-signatures { display: flex; gap: 40px; margin-top: auto; }
        .cert-sig { flex: 1; text-align: center; }
        .cert-sig-line { width: 100%; height: 1px; background: #94a3b8; margin-bottom: 6px; }
        .cert-sig-name { font-size: 12px; font-weight: 600; color: #1e293b; }
        .cert-sig-role { font-size: 10px; color: #64748b; margin-top: 2px; }
        .cert-sig-date { font-size: 10px; color: #94a3b8; margin-top: 4px; font-style: italic; }
        .cert-score-wrap  { text-align: center; margin-top: 8px; }
        .cert-score-label { font-size: 9px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; color: #94a3b8; margin-bottom: 6px; }
        .cert-score-circle{ width: 96px; height: 96px; border-radius: 50%; background: linear-gradient(135deg, #002b6a, #0057c8); display: flex; flex-direction: column; align-items: center; justify-content: center; margin: 0 auto 8px; box-shadow: 0 4px 16px rgba(0,43,106,.25); }
        .cert-score-val   { font-family: 'Cormorant Garamond', serif; font-size: 26px; font-weight: 700; color: white; line-height: 1; }
        .cert-score-unit  { font-size: 9px; color: #93c5fd; margin-top: 2px; letter-spacing: 1px; text-transform: uppercase; }
        .cert-score-desc  { font-size: 10px; color: #64748b; text-align: center; line-height: 1.4; }
        .cert-qr-wrap  { text-align: center; }
        .cert-qr-label { font-size: 9px; color: #94a3b8; margin-top: 6px; letter-spacing: .5px; }
        .cert-nomor    { font-size: 9px; font-family: 'Inter', monospace; color: #cbd5e1; text-align: center; margin-top: 8px; letter-spacing: .5px; }

        /* ── Page break divider (screen only) ── */
        .page-divider {
            width: 860px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #94a3b8;
            font-size: 11px;
        }
        .page-divider::before, .page-divider::after {
            content: ''; flex: 1; height: 1px; background: #e2e8f0;
        }

        /* ══ PRINT ══ */
        @media print {
            body { background: white; }
            .toolbar { display: none !important; }
            .pages { padding: 0; gap: 0; }
            .page-divider { display: none !important; }
            .cert-paper { width: 100%; box-shadow: none; border-radius: 0; page-break-after: always; }
            .cert-paper:last-child { page-break-after: avoid; }
            @page { size: A4 landscape; margin: 0; }
        }
    </style>
</head>
<body>

    {{-- Toolbar --}}
    <div class="toolbar">
        <span class="toolbar-title">
            🎓 Cetak Semua Sertifikat — AMS {{ $periode->tahun }} ({{ $sertifikatData->count() }} sertifikat)
        </span>
        <a href="{{ route('admin.laporan.index') }}" class="btn btn-ghost">← Kembali</a>
        <button onclick="window.print()" class="btn btn-primary">🖨 Cetak / Save PDF</button>
    </div>

    <div class="pages">

        @foreach($sertifikatData as $i => $item)
        @php
            $k = $item['konfirmasi'];
            $hs = $item['hasilSmart'];
            $nomor = $item['nomorSertifikat'];
            $medals = ['🥇','🥈','🥉','🏅','🏅'];
            $medal = $medals[$k->ranking_final - 1] ?? '🏅';
        @endphp

        {{-- Page divider (screen only) --}}
        @if(!$loop->first)
        <div class="page-divider">Sertifikat {{ $loop->index + 1 }} dari {{ $sertifikatData->count() }}</div>
        @endif

        <div class="cert-paper">
            <div class="cert-topbar"></div>
            <div class="cert-corner-tl"></div>
            <div class="cert-corner-br"></div>

            <div class="cert-body">
                <div class="cert-left">
                    <div>
                        <div class="cert-institution">
                            <div class="cert-logo">BPS</div>
                            <div>
                                <div class="cert-inst-name">Badan Pusat Statistik</div>
                                <div class="cert-inst-sub">Program AMS — Anugerah Mitra Statistik</div>
                            </div>
                        </div>
                        <p class="cert-label">Sertifikat Penghargaan</p>
                        <h1 class="cert-title">Mitra<br>Teladan</h1>
                        <p class="cert-subtitle">Anugerah Mitra Statistik {{ $periode->tahun }}</p>
                        <p class="cert-given">Diberikan kepada:</p>
                        <h2 class="cert-name">{{ $k->mitra->nama }}</h2>
                        <p class="cert-id">Kode Mitra: {{ $k->mitra->kode_mitra }}</p>
                        <div class="cert-achievement">
                            <div class="cert-achievement-medal">{{ $medal }}</div>
                            <div>
                                <div class="cert-achievement-rank">Peringkat {{ $k->ranking_final }} dari 5</div>
                                <div class="cert-achievement-label">Top 5 Mitra Teladan</div>
                                <div class="cert-achievement-period">Periode AMS Tahun {{ $periode->tahun }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="cert-signatures">
                        <div class="cert-sig">
                            <div style="height:40px;"></div>
                            <div class="cert-sig-line"></div>
                            <div class="cert-sig-name">{{ $k->konfirmator->nama ?? $k->konfirmator->name ?? 'Supervisor' }}</div>
                            <div class="cert-sig-role">Supervisor / Kepala BPS</div>
                            <div class="cert-sig-date">{{ \Carbon\Carbon::parse($k->confirmed_at)->translatedFormat('d F Y') }}</div>
                        </div>
                        <div class="cert-sig">
                            <div style="height:40px;"></div>
                            <div class="cert-sig-line"></div>
                            <div class="cert-sig-name">Administrator Sistem</div>
                            <div class="cert-sig-role">AMS — Sistem Penilaian Mitra</div>
                            <div class="cert-sig-date">{{ now()->translatedFormat('d F Y') }}</div>
                        </div>
                    </div>
                </div>

                <div class="cert-right">
                    <div class="cert-score-wrap">
                        <div class="cert-score-label">Skor SMART</div>
                        <div class="cert-score-circle">
                            <div class="cert-score-val">{{ $hs ? number_format($hs->nilai_akhir * 100, 1) : '—' }}</div>
                            <div class="cert-score-unit">poin</div>
                        </div>
                        <div class="cert-score-desc">Berdasarkan metode<br>SMART (Simple Multi<br>Attribute Rating Technique)</div>
                    </div>
                    <div class="cert-qr-wrap">
                        <div id="qr-{{ $i }}"></div>
                        <div class="cert-qr-label">Scan untuk verifikasi</div>
                        <div class="cert-nomor">{{ $nomor }}</div>
                    </div>
                </div>
            </div>

            <div class="cert-bottombar"></div>
        </div>

        @endforeach
    </div>

    <script>
        // Generate QR for each certificate
        @foreach($sertifikatData as $i => $item)
        new QRCode(document.getElementById('qr-{{ $i }}'), {
            text: '{{ url("/") }}/sertifikat/verifikasi/{{ $item["nomorSertifikat"] }}',
            width: 100,
            height: 100,
            colorDark: '#002b6a',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.M
        });
        @endforeach
    </script>

</body>
</html>