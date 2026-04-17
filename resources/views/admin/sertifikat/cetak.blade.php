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
        /* ── CSS DASAR (Skala 100% presisi A4 Landscape - 1122px) ── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: #cbd5e1;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            padding: 40px 16px;
            color: #1e293b;
        }

        .toolbar {
            display: flex; align-items: center; gap: 12px; margin-bottom: 30px;
            padding: 16px 24px; background: white; border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,.1); width: 100%; max-width: 1122px;
        }
        .toolbar-title { font-size: 16px; font-weight: 600; color: #334155; flex: 1; }
        .btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 20px; border-radius: 8px; font-size: 14px;
            font-weight: 600; cursor: pointer; border: none; text-decoration: none;
            transition: all .15s;
        }
        .btn-primary { background: #002b6a; color: white; }
        .btn-ghost  { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }

        /* WADAH UTAMA: Dikunci di ukuran pixel kertas A4 asli */
        .cert-paper {
            width: 1122px; 
            height: 793px; 
            background: #ffffff; border-radius: 8px;
            box-shadow: 0 12px 40px rgba(0,0,0,.15); position: relative;
            overflow: hidden; display: flex; flex-direction: column;
        }

        .cert-paper + .cert-paper { margin-top: 40px; }
        .cert-topbar { height: 10px; background: linear-gradient(90deg, #002b6a 0%, #0057c8 50%, #00bcd4 100%); flex-shrink: 0; }
        .cert-bottombar { height: 6px; background: linear-gradient(90deg, #00bcd4 0%, #0057c8 50%, #002b6a 100%); flex-shrink: 0; }
        .cert-corner-tl, .cert-corner-br { position: absolute; width: 78px; height: 78px; opacity: .06; }
        .cert-corner-tl { top: 10px; left: 10px; border-top: 4px solid #002b6a; border-left: 4px solid #002b6a; }
        .cert-corner-br { bottom: 6px; right: 10px; border-bottom: 4px solid #002b6a; border-right: 4px solid #002b6a; }

        /* --- HALAMAN 1 (Besar & Proporsional) --- */
        .cert-body { display: flex; flex: 1; padding: 57px 67px 46px; gap: 52px; }
        .cert-left { flex: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .cert-institution { display: flex; align-items: center; gap: 18px; margin-bottom: 26px; }
        .cert-logo { width: 78px; height: auto; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .cert-logo img { width: 100%; height: auto; object-fit: contain; }
        .cert-inst-name { font-size: 17px; font-weight: 600; color: #002b6a; letter-spacing: .5px; text-transform: uppercase; }
        .cert-inst-sub { font-size: 14px; color: #64748b; margin-top: 2px; }
        
        .cert-label { font-size: 14px; font-weight: 500; letter-spacing: 4px; text-transform: uppercase; color: #64748b; margin-bottom: 8px; }
        .cert-title { font-family: 'Cormorant Garamond', serif; font-size: 54px; font-weight: 700; color: #002b6a; line-height: 1.05; margin-bottom: 6px; }
        .cert-subtitle { font-family: 'Cormorant Garamond', serif; font-size: 22px; font-style: italic; color: #475569; margin-bottom: 26px; }
        
        .cert-given { font-size: 15px; color: #64748b; margin-bottom: 8px; }
        .cert-name { font-family: 'Cormorant Garamond', serif; font-size: 44px; font-weight: 700; color: #0f172a; line-height: 1.1; border-bottom: 3px solid #002b6a; padding-bottom: 10px; margin-bottom: 8px; }
        .cert-id { font-size: 14px; color: #94a3b8; font-family: 'Inter', monospace; letter-spacing: .5px; margin-bottom: 20px; }
        
        .cert-achievement { display: flex; align-items: center; gap: 16px; background: linear-gradient(135deg, #f0f6ff, #e8f4fd); border: 1px solid #bfdbfe; border-radius: 12px; padding: 18px 24px; margin-bottom: 20px; }
        .cert-achievement-medal { font-size: 41px; flex-shrink: 0; }
        .cert-achievement-rank { font-size: 14px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; color: #002b6a; }
        .cert-achievement-label { font-family: 'Cormorant Garamond', serif; font-size: 23px; font-weight: 700; color: #1e3a5f; margin-top: 2px; }
        .cert-achievement-period { font-size: 14px; color: #64748b; margin-top: 3px; }
        
        .cert-signatures { display: flex; gap: 52px; margin-top: auto; }
        .cert-sig { flex: 1; text-align: center; }
        .cert-sig-line { width: 100%; height: 1px; background: #94a3b8; margin-bottom: 8px; }
        .cert-sig-name { font-size: 15px; font-weight: 600; color: #1e293b; }
        .cert-sig-role { font-size: 13px; color: #64748b; margin-top: 3px; }
        .cert-sig-date { font-size: 13px; color: #94a3b8; margin-top: 5px; font-style: italic; }
        
        .cert-right { width: 218px; flex-shrink: 0; display: flex; flex-direction: column; align-items: center; justify-content: space-between; border-left: 1px solid #e2e8f0; padding-left: 42px; }
        .cert-score-wrap { text-align: center; margin-top: 10px; }
        .cert-score-label { font-size: 11px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; color: #94a3b8; margin-bottom: 8px; }
        .cert-score-circle { width: 124px; height: 124px; border-radius: 50%; background: linear-gradient(135deg, #002b6a, #0057c8); display: flex; flex-direction: column; align-items: center; justify-content: center; margin: 0 auto 10px; box-shadow: 0 6px 20px rgba(0,43,106,.25); }
        .cert-score-val { font-family: 'Cormorant Garamond', serif; font-size: 34px; font-weight: 700; color: white; line-height: 1; }
        .cert-score-unit { font-size: 11px; color: #93c5fd; margin-top: 3px; letter-spacing: 1px; text-transform: uppercase; }
        .cert-score-desc { font-size: 13px; color: #64748b; text-align: center; line-height: 1.4; }
        
        .cert-qr-wrap { text-align: center; }
        .cert-qr-label { font-size: 11px; color: #94a3b8; margin-top: 8px; letter-spacing: .5px; }
        .cert-nomor { font-size: 11px; font-family: 'Inter', monospace; color: #cbd5e1; text-align: center; margin-top: 10px; letter-spacing: .5px; }

        /* --- HALAMAN 2 (LANDSCAPE GRID - DILONGGARKAN) --- */
        .page2-body { padding: 50px 80px; display: flex; flex-direction: column; flex: 1; }
        .p2-header { display: flex; align-items: center; gap: 18px; margin-bottom: 26px; padding-bottom: 16px; border-bottom: 1px solid #e2e8f0; }
        .p2-logo { width: 52px; flex-shrink: 0; }
        .p2-logo img { width: 100%; height: auto; object-fit: contain; }
        .p2-inst { flex: 1; }
        .p2-inst-name { font-size: 14px; font-weight: 600; color: #002b6a; letter-spacing: .5px; text-transform: uppercase; }
        .p2-inst-sub { font-size: 12px; color: #64748b; margin-top: 2px; }
        .p2-meta { text-align: right; }
        .p2-meta-nomor { font-size: 12px; color: #94a3b8; font-family: 'Inter', monospace; }
        .p2-meta-page { font-size: 11px; color: #94a3b8; margin-top: 3px; }
        
        .p2-title { font-family: 'Cormorant Garamond', serif; font-size: 32px; font-weight: 700; color: #002b6a; margin-bottom: 5px; }
        .p2-subtitle { font-size: 14px; color: #64748b; margin-bottom: 28px; }
        .p2-subtitle span { font-weight: 600; color: #1e293b; }

        .kriteria-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px 32px; margin-bottom: auto; }
        
        .kriteria-card { border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden; display: flex; flex-direction: column; }
        .kriteria-card-head { display: flex; align-items: center; gap: 14px; background: linear-gradient(90deg, #f8fafc, #f1f5f9); padding: 12px 16px; border-bottom: 1px solid #e2e8f0; }
        .kriteria-badge { width: 38px; height: 38px; border-radius: 8px; flex-shrink: 0; background: linear-gradient(135deg, #002b6a, #0057c8); display: flex; align-items: center; justify-content: center; font-size: 15px; font-weight: 700; color: white; font-family: 'Cormorant Garamond', serif; }
        .kriteria-info { flex: 1; }
        .kriteria-nama { font-size: 14px; font-weight: 600; color: #1e293b; }
        .kriteria-bobot { font-size: 11px; color: #64748b; margin-top: 2px; }
        .kriteria-utility { text-align: right; }
        .kriteria-utility-val { font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 700; color: #002b6a; line-height: 1; }
        .kriteria-utility-lbl { font-size: 9px; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; }
        
        .kriteria-card-body { padding: 14px 16px; display: flex; align-items: center; justify-content: space-between; gap: 10px; flex: 1; }
        .calc-row { display: flex; align-items: center; gap: 8px; font-size: 12px; color: #64748b; }
        .calc-chip { background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 6px; padding: 5px 8px; font-size: 12px; }
        .calc-chip span { font-weight: 600; color: #1e293b; }
        .calc-op { color: #cbd5e1; font-weight: 600; font-size: 14px; }
        .terbobot-chip { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 6px 12px; text-align: right; flex-shrink: 0; }
        .terbobot-lbl { font-size: 9px; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; }
        .terbobot-val { font-family: 'Cormorant Garamond', serif; font-size: 20px; font-weight: 700; color: #002b6a; line-height: 1.1; }
        
        .kriteria-progress { padding: 0 16px 14px; }
        .progress-track { height: 5px; background: #f1f5f9; border-radius: 9999px; overflow: hidden; }
        .progress-fill { height: 100%; background: linear-gradient(90deg, #002b6a, #0057c8); border-radius: 9999px; transition: width .5s; }
        
        .total-box { background: linear-gradient(135deg, #f0f6ff 0%, #e8f4fd 100%); border: 2px solid #bfdbfe; border-radius: 10px; padding: 16px 24px; display: flex; align-items: center; justify-content: space-between; height: 100%; }
        .total-box-lbl { font-size: 12px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: #64748b; margin-bottom: 5px; }
        .total-box-desc { font-size: 12px; color: #475569; }
        .total-box-val { font-family: 'Cormorant Garamond', serif; font-size: 42px; font-weight: 700; color: #002b6a; line-height: 1; text-align: right; }
        .total-box-unit { font-size: 10px; color: #64748b; text-transform: uppercase; letter-spacing: 1px; margin-top: 3px; text-align: right; }
        
        .p2-footer { padding-top: 15px; border-top: 1px solid #e2e8f0; text-align: center; margin-top: 24px; }
        .p2-footer p { font-size: 11px; color: #94a3b8; line-height: 1.7; }

        /* ── CSS KHUSUS PRINT ── */
        @media print {
            @page {
                size: A4 landscape;
                margin: 0;
            }

            html, body {
                width: 1122px !important;
                display: block !important;
                background: white !important;
                padding: 0 !important;
                margin: 0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .toolbar { display: none !important; }

            .cert-paper {
                width: 1122px !important;      
                height: 793px !important; 
                max-height: 793px !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                margin: 0 !important;
                page-break-after: always !important;
                break-inside: avoid !important;
            }

            .cert-paper:last-child {
                page-break-after: auto !important;
            }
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
            Cetak Semua Mitra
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
            <div class="cert-left">
                <div>
                    <div class="cert-institution">
                        <div class="cert-logo">
                            <img src="{{ asset('images/logo_bps.png') }}" alt="Logo BPS">
                        </div>
                        <div>
                            <div class="cert-inst-name">Badan Pusat Statistik Kota Padang</div>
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
                        <div style="height:52px;"></div>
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
                        <div style="height:52px;"></div>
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
                        <div class="cert-score-val">
                            {{ $hasilSmart ? number_format($hasilSmart->nilai_akhir * 100, 1) : '—' }}
                        </div>
                        <div class="cert-score-unit">poin</div>
                    </div>
                    <div class="cert-score-desc">
                        Berdasarkan metode<br>SMART (Simple Multi<br>Attribute Rating Technique)
                    </div>
                </div>

                <div class="cert-qr-wrap">
                    <div id="qrcode" style="display: flex; justify-content: center;"></div>
                    <div class="cert-qr-label">Scan untuk verifikasi</div>
                    <div class="cert-nomor">{{ $nomorSertifikat }}</div>
                </div>
            </div>
        </div>
        <div class="cert-bottombar"></div>
    </div>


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
                    <div class="p2-inst-name">Badan Pusat Statistik Kota Padang</div>
                    <div class="p2-inst-sub">Program AMS — Anugerah Mitra Statistik</div>
                </div>
                <div class="p2-meta">
                    <div class="p2-meta-nomor">{{ $nomorSertifikat }}</div>
                    <div class="p2-meta-page">Halaman 2 dari 2</div>
                </div>
            </div>

            <h2 class="p2-title">Rincian Penilaian</h2>
            <p class="p2-subtitle">
                Breakdown kriteria metode SMART untuk
                <span>{{ $konfirmasi->mitra->nama }}</span>
                &mdash; Periode {{ $periode->tahun }}
            </p>

            <div class="kriteria-grid">
                @foreach ($breakdownKriteria as $k)
                    @php
                        $pct = round($k['utility'] * 100, 1);
                    @endphp
                    <div class="kriteria-card">
                        <div class="kriteria-card-head">
                            <div class="kriteria-badge">{{ $k['kode'] }}</div>
                            <div class="kriteria-info">
                                <div class="kriteria-nama">{{ $k['nama'] }}</div>
                                <div class="kriteria-bobot">
                                    Bobot: <strong>{{ number_format($k['bobot'] * 100, 2) }}%</strong>
                                    {{-- Info Nilai Mentah tetap dipertahankan --}}
                                    @if (isset($k['raw']) && $k['raw'] !== null)
                                        &ensp;·&ensp; Nilai Mentah: <strong>{{ is_numeric($k['raw']) ? number_format((float)$k['raw'], 2) : $k['raw'] }}</strong>
                                    @endif
                                </div>
                            </div>
                            <div class="kriteria-utility">
                                <div class="kriteria-utility-val">{{ number_format($k['utility'], 4) }}</div>
                                <div class="kriteria-utility-lbl">Nilai Utilitas</div>
                            </div>
                        </div>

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

                        <div class="kriteria-progress">
                            <div class="progress-track">
                                <div class="progress-fill" style="width: {{ min($pct, 100) }}%"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
                
                {{-- Kotak Total Nilai Akhir Masuk ke Grid --}}
                <div class="total-box">
                    <div class="total-box-left">
                        <div class="total-box-lbl">Nilai Akhir SMART</div>
                        <div class="total-box-desc">
                            Akumulasi {{ count($breakdownKriteria) }} kriteria
                        </div>
                    </div>
                    <div class="total-box-right">
                        <div class="total-box-val">
                            {{ $hasilSmart ? number_format($hasilSmart->nilai_akhir * 100, 1) : '—' }}
                        </div>
                        <div class="total-box-unit">dari 100 poin</div>
                    </div>
                </div>
            </div>

            <div class="p2-footer">
                <p>
                    Dokumen ini merupakan bagian tidak terpisahkan dari Sertifikat Mitra Teladan Nomor {{ $nomorSertifikat }}.<br>
                    Diterbitkan oleh Sistem AMS (Anugerah Mitra Statistik) — Badan Pusat Statistik Kota Padang
                </p>
            </div>

        </div>

        <div class="cert-bottombar"></div>
    </div>


    <script>
        // Generate QR Code disesuaikan dengan proporsi layout A4
        const verifyUrl = '{{ url('/') }}/sertifikat/verifikasi/{{ $nomorSertifikat }}';
        new QRCode(document.getElementById('qrcode'), {
            text: verifyUrl,
            width: 124, 
            height: 124,
            colorDark: '#002b6a',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.M
        });
    </script>
</body>
</html>