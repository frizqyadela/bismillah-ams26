<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mitra Statistik — BPS Kota Padang</title>
    
    {{-- Library HTML to PDF --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; margin: 0; background: #cbd5e1; }
        
        /* Area Toolbar (Tidak akan ikut ter-print) */
        .no-print { text-align:center; padding: 20px; background: white; margin-bottom: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .btn { padding:10px 24px; background:#002b6a; color:white; border:none; border-radius:8px; cursor:pointer; font-size:14px; font-weight:bold; transition: 0.2s; }
        .btn:disabled { background:#94a3b8; cursor:not-allowed; }
        .btn-back { margin-left: 15px; color: #475569; text-decoration: none; font-size: 14px; font-weight: bold; }
        
        /* Kertas Data (Web View) */
        #area-cetak { background: white; padding: 40px; margin: 0 auto; max-width: 1200px; border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        
        h1 { font-size: 18px; text-align: center; margin-bottom: 4px; color: #0f172a; }
        h2 { font-size: 14px; text-align: center; font-weight: normal; margin-bottom: 6px; color: #475569; }
        p.sub { text-align: center; color: #64748b; margin-bottom: 24px; font-size: 11px; }
        
        table { width: 100%; border-collapse: collapse; }
        th { background: #002b6a; color: white; padding: 10px 8px; text-align: left; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; }
        td { padding: 10px 8px; border-bottom: 1px solid #e2e8f0; font-size: 11px; vertical-align: top; color: #334155; }
        tr:nth-child(even) td { background: #f8fafc; }
        tr { page-break-inside: avoid; } /* Anti potong baris tabel saat pindah halaman */
        
        .badge { padding: 4px 8px; border-radius: 20px; font-size: 9px; font-weight: bold; text-transform: uppercase; }
        .aktif { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .nonaktif { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }

        .nowrap { white-space: nowrap !important; }

        /* ── CSS KHUSUS SAAT CETAK PDF (AUTO-KECIL & ANTI TERPOTONG) ── */
        .exporting-pdf {
            margin: 0 !important;             /* Hapus posisi tengah (margin: auto) agar tabel merapat ke pojok kiri */
            width: 1050px !important;         /* Kunci ukuran lebar pas untuk kertas A4 Landscape */
            max-width: 1050px !important;
            padding: 20px 10px !important;
            box-shadow: none !important;
            border-radius: 0 !important;
        }

        /* Kecilkan ukuran font dan padding di tabel agar 11 kolom muat sempurna */
        .exporting-pdf table th,
        .exporting-pdf table td {
            padding: 6px 4px !important;      /* Jarak antar teks dikecilkan */
            font-size: 9px !important;        /* Ukuran font diturunkan jadi 9px */
        }
        
        /* Izinkan teks email & pendidikan untuk turun ke bawah jika terlalu panjang */
        .exporting-pdf .wrap-text {
            white-space: normal !important;
            word-break: break-word !important;
            max-width: 110px;
        }

        .exporting-pdf .badge {
            font-size: 8px !important;
            padding: 2px 4px !important;
        }

        .exporting-pdf h1 { font-size: 16px !important; }
        .exporting-pdf h2 { font-size: 12px !important; }
        .exporting-pdf .sub { font-size: 10px !important; margin-bottom: 15px !important; }
    </style>
</head>
<body>

    {{-- Toolbar --}}
    <div class="no-print" data-html2canvas-ignore="true">
        <button onclick="downloadPDF(event)" class="btn" id="btn-pdf">
            🖨️ Unduh PDF Data Mitra
        </button>
        <a href="javascript:history.back()" class="btn-back">← Kembali</a>
    </div>

    {{-- WADAH TABEL YANG AKAN DIJADIKAN PDF --}}
    <div id="area-cetak">
        <h1>Data Mitra Statistik</h1>
        <h2>BPS Kota Padang</h2>
        <p class="sub">Dicetak pada: {{ now()->format('d/m/Y H:i') }} — Total: {{ $mitra->count() }} mitra</p>

        <table>
            <thead>
                <tr>
                    {{-- Atur lebar kolom prioritas agar seimbang di PDF --}}
                    <th class="nowrap" width="20">No</th>
                    <th class="nowrap" width="80">Kode Mitra</th>
                    <th width="120">Nama</th>
                    <th width="80">Posisi</th>
                    <th width="70">TTL</th>
                    <th class="nowrap" width="20" style="text-align:center">L/P</th>
                    <th class="wrap-text" width="80">Pendidikan</th>
                    <th class="wrap-text" width="80">Pekerjaan Lain</th>
                    <th class="nowrap" width="70">No. Telp</th>
                    <th class="wrap-text" width="100">Email</th>
                    <th class="nowrap" width="50">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mitra as $idx => $m)
                <tr>
                    <td class="nowrap">{{ $idx + 1 }}</td>
                    
                    <td class="nowrap" style="font-family:monospace; color:#2563eb; font-weight:bold;">
                        {{ $m->kode_mitra }}
                    </td>
                    
                    <td><strong>{{ $m->nama }}</strong></td>
                    <td>{{ $m->posisi ?? '-' }}</td>
                    
                    <td class="nowrap">
                        {{ $m->tempat_lahir ?? '-' }}
                        @if($m->tanggal_lahir)
                        <br><span style="color:#64748b; font-size:8px;">{{ $m->tanggal_lahir->format('d/m/Y') }}</span>
                        @endif
                    </td>
                    
                    <td class="nowrap" style="text-align:center;">
                        {{ $m->jenis_kelamin ? strtoupper(substr(trim($m->jenis_kelamin), 0, 1)) : '-' }}
                    </td>
                    
                    <td class="wrap-text">{{ $m->pendidikan ?? '-' }}</td>
                    <td class="wrap-text">{{ $m->pekerjaan_lain ?? '-' }}</td>
                    
                    <td class="nowrap" style="font-family:monospace;">{{ $m->no_telp ?? '-' }}</td>
                    
                    <td class="wrap-text" style="color:#475569;">{{ $m->email ?? '-' }}</td>
                    
                    <td class="nowrap">
                        <span class="badge {{ $m->status_aktif ? 'aktif' : 'nonaktif' }}">
                            {{ $m->status_aktif ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <script>
        function downloadPDF(event) {
            const btn = event.currentTarget;
            const originalText = btn.innerHTML;
            btn.innerHTML = '⏳ Menyiapkan PDF...';
            btn.disabled = true;

            // Pastikan scroll berada di paling atas dan kiri sebelum difoto!
            window.scrollTo(0, 0);

            const element = document.getElementById('area-cetak');
            
            // Tambahkan class ajaib untuk merapatkan tabel ke kiri & mengecilkan hurufnya
            element.classList.add('exporting-pdf');

            const opt = {
                margin:       [0.3, 0.3, 0.3, 0.3], // Margin tipis
                filename:     'Data_Mitra_Statistik_BPS.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { 
                    scale: 2, 
                    useCORS: true, 
                    scrollX: 0, // Paksa foto dari ujung kordinat X:0
                    scrollY: 0
                },
                jsPDF:        { unit: 'in', format: 'a4', orientation: 'landscape' }, 
                pagebreak:    { mode: ['avoid-all', 'css', 'legacy'] }
            };

            html2pdf().set(opt).from(element).save().then(() => {
                btn.innerHTML = originalText;
                btn.disabled = false;
                element.classList.remove('exporting-pdf'); // Kembalikan tabel ke ukuran semula
            }).catch(err => {
                alert("Gagal mengunduh PDF.");
                btn.innerHTML = originalText;
                btn.disabled = false;
                element.classList.remove('exporting-pdf');
            });
        }
    </script>
</body>
</html>