<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\MitraController;
use App\Http\Controllers\Admin\TimController;
use App\Http\Controllers\Admin\AkunController;
use App\Http\Controllers\Admin\KegiatanController;
use App\Http\Controllers\Admin\PeriodeController;
use App\Http\Controllers\Admin\KriteriaController;
use App\Http\Controllers\Admin\RiwayatController;
use App\Http\Controllers\Admin\MonitoringController;
use App\Http\Controllers\KetuaTim\KetuaTimController;
use App\Http\Controllers\TimKeuangan\TimKeuanganController;
use App\Http\Controllers\Admin\SmartController;
use App\Http\Controllers\Supervisor\SupervisorController;
use App\Http\Controllers\PublikController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\SertifikatController;
use App\Http\Controllers\Admin\TrashController;


require __DIR__.'/auth.php';

Route::get('/', function () {
    $totalMitra = \App\Models\Mitra::where('status_aktif', true)->count();
    $periodeAktif = \App\Models\Periode::where('status', 'aktif')->first();
    return view('landing', compact('totalMitra', 'periodeAktif'));
})->name('landing');

// ── Admin ────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin', 'prevent-back'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    Route::get('/mitra/template', [MitraController::class, 'downloadTemplate'])->name('mitra.template');
    Route::post('/mitra/import', [MitraController::class, 'import'])->name('mitra.import');
    Route::get('/mitra/cetak', [MitraController::class, 'cetak'])->name('mitra.cetak');
    Route::delete('/mitra/bulk', [MitraController::class, 'destroyBulk'])->name('mitra.destroy-bulk');
    Route::delete('/mitra/all', [MitraController::class, 'destroyAll'])->name('mitra.destroy-all');
    Route::resource('/mitra', MitraController::class);
    Route::resource('/tim', TimController::class);
    Route::patch('/akun/{akun}/reset-password', [AkunController::class, 'resetPassword'])->name('akun.reset-password');
    Route::patch('/akun/{akun}/toggle', [AkunController::class, 'toggleStatus'])->name('akun.toggle');
    Route::resource('/akun', AkunController::class);
    Route::get('/kegiatan/template', [KegiatanController::class, 'downloadTemplate'])->name('kegiatan.template');
    Route::post('/kegiatan/import', [KegiatanController::class, 'import'])->name('kegiatan.import');
    Route::delete('/kegiatan/all', [KegiatanController::class, 'destroyAll'])->name('kegiatan.destroy-all');
    Route::resource('/kegiatan', KegiatanController::class);
    Route::get('/periode', [PeriodeController::class, 'index'])->name('periode.index');
    Route::get('/periode/saran-nama', [PeriodeController::class, 'getSaranNama'])->name('periode.saran-nama');
    Route::get('/periode/create', [PeriodeController::class, 'create'])->name('periode.create');
    Route::post('/periode', [PeriodeController::class, 'store'])->name('periode.store');
    Route::get('/periode/{periode}/kriteria', [PeriodeController::class, 'kriteria'])->name('periode.kriteria');
    Route::post('/periode/{periode}/kriteria', [PeriodeController::class, 'simpanKriteria'])->name('periode.simpan-kriteria');
    Route::put('/periode/{periode}/kriteria/{kriteria}', [PeriodeController::class, 'updateKriteria'])->name('periode.update-kriteria');
    Route::delete('/periode/{periode}/kriteria/{kriteria}', [PeriodeController::class, 'hapusKriteria'])->name('periode.hapus-kriteria');
    Route::get('/periode/{periode}/ahp', [PeriodeController::class, 'ahp'])->name('periode.ahp');
    Route::post('/periode/{periode}/ahp', [PeriodeController::class, 'hitungAhp'])->name('periode.hitung-ahp');
    Route::get('/periode/{periode}/ahp/proses', [PeriodeController::class, 'prosesAhp'])->name('periode.proses-ahp');
    Route::get('/periode/{periode}/jadwal', [PeriodeController::class, 'jadwal'])->name('periode.jadwal');
    Route::post('/periode/{periode}/jadwal', [PeriodeController::class, 'simpanJadwal'])->name('periode.simpan-jadwal');
    Route::get('/periode/{periode}/edit', [PeriodeController::class, 'edit'])->name('periode.edit');
    Route::put('/periode/{periode}', [PeriodeController::class, 'update'])->name('periode.update');
    Route::delete('/periode/{periode}', [PeriodeController::class, 'destroy'])->name('periode.destroy');
    Route::get('/kriteria', [KriteriaController::class, 'index'])->name('kriteria.index');
    Route::patch('/kriteria/{id}/update-rubrik', [KriteriaController::class, 'updateRubrik'])->name('kriteria.update-rubrik');
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::get('/riwayat/{periode}/cetak', [LaporanController::class, 'cetakRiwayat'])->name('riwayat.cetak');
    Route::post('/periode/{periode}/reset-data', [PeriodeController::class, 'resetData'])->name('periode.reset-data');
    Route::get('/monitoring/nilai', [MonitoringController::class, 'nilai'])->name('monitoring.nilai');
    Route::post('/smart/hitung', [SmartController::class, 'hitung'])->name('smart.hitung');
    Route::get('/smart/download', [SmartController::class, 'downloadProsesSmart'])->name('smart.download');
    Route::get('/smart/proses', [SmartController::class, 'proses'])->name('smart.proses');
    Route::get('/ranking', [LaporanController::class, 'index'])->name('ranking.index');
    Route::get('/smart/sensitivitas', [SmartController::class, 'sensitivitas'])->name('smart.sensitivitas');
    Route::post('/periode/{periode}/tutup', [PeriodeController::class, 'tutup'])->name('periode.tutup');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/arsip/{periode}', [LaporanController::class, 'arsip'])->name('laporan.arsip');
    Route::get('/laporan/export-nilai', [LaporanController::class, 'exportNilai'])->name('laporan.export-nilai');
    Route::get('/laporan/export-ranking', [LaporanController::class, 'exportRanking'])->name('laporan.export-ranking');
    Route::get('/laporan/export-rekap-tim', [LaporanController::class, 'exportRekapTim'])->name('laporan.export-rekap-tim');
    Route::get('/laporan/export-kegiatan', [LaporanController::class, 'exportKegiatan'])->name('laporan.export-kegiatan');
    Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export-pdf');
    Route::get('/sertifikat/{periode}/{idMitra}/cetak', [SertifikatController::class, 'cetak'])->name('sertifikat.cetak');
    Route::get('/sertifikat/{periode}/cetak-semua', [SertifikatController::class, 'cetakSemua'])->name('sertifikat.cetak-semua');

    // ── Tempat Sampah (Soft Deletes) ─────────────────────────────
    Route::get('/trash', [TrashController::class, 'index'])->name('trash.index');
    Route::post('/trash/restore-all/{type}', [TrashController::class, 'restoreAll'])->name('trash.restore-all');
    Route::post('/trash/restore-selected/{type}', [TrashController::class, 'restoreSelected'])->name('trash.restore-selected');
    Route::delete('/trash/empty/{type}', [TrashController::class, 'emptyTrash'])->name('trash.empty');
    Route::post('/trash/{type}/{id}/restore', [TrashController::class, 'restore'])->name('trash.restore');
    Route::delete('/trash/{type}/{id}/force', [TrashController::class, 'forceDelete'])->name('trash.force-delete');
});

// ── Ketua Tim ────────────────────────────────────────────────
Route::middleware(['auth', 'role:ketua_tim', 'prevent-back'])->prefix('ketua-tim')->name('ketua-tim.')->group(function () {
    Route::get('/dashboard', [KetuaTimController::class, 'dashboard'])->name('dashboard');
    Route::get('/kegiatan', [KetuaTimController::class, 'kegiatan'])->name('kegiatan');
    Route::post('/kegiatan/{kegiatan}/tandai', [KetuaTimController::class, 'tandaiMitra'])->name('tandai-mitra');
    Route::delete('/detail-kegiatan-mitra/{kegiatanMitra}', [KetuaTimController::class, 'hapusTandai'])->name('hapus-tandai');
    Route::post('/kegiatan/{kegiatan}/assign-bulk', [KetuaTimController::class, 'assignBulk'])->name('assign-bulk');
    Route::get('/kegiatan/{kegiatan}/template-mitra', [KetuaTimController::class, 'downloadTemplateAssign'])->name('kegiatan.template-mitra');
    Route::post('/kegiatan/{kegiatan}/import-mitra', [KetuaTimController::class, 'importAssignExcel'])->name('kegiatan.import-mitra');
    Route::get('/usulan', [KetuaTimController::class, 'usulan'])->name('usulan');
    Route::post('/usulan/submit', [KetuaTimController::class, 'submitNominasi'])->name('submit-nominasi');
    Route::post('/usulan', [KetuaTimController::class, 'simpanUsulan'])->name('simpan-usulan');
    Route::delete('/usulan/{usulan}', [KetuaTimController::class, 'hapusUsulan'])->name('hapus-usulan');
    Route::get('/nilai', [KetuaTimController::class, 'nilai'])->name('nilai');
    Route::post('/nilai', [KetuaTimController::class, 'simpanNilai'])->name('simpan-nilai');
    Route::get('/nilai/export', [KetuaTimController::class, 'exportNilai'])->name('nilai.export');
    Route::get('/pengumpulan', [KetuaTimController::class, 'pengumpulan'])->name('pengumpulan');
    Route::post('/pengumpulan', [KetuaTimController::class, 'simpanPengumpulan'])->name('simpan-pengumpulan');
});

// ── Tim Keuangan ─────────────────────────────────────────────
Route::middleware(['auth', 'role:tim_keuangan', 'prevent-back'])->prefix('tim-keuangan')->name('tim-keuangan.')->group(function () {
    Route::get('/dashboard', [TimKeuanganController::class, 'dashboard'])->name('dashboard');
    Route::get('/penilaian', [TimKeuanganController::class, 'penilaian'])->name('penilaian');
    Route::post('/penilaian', [TimKeuanganController::class, 'simpanC5'])->name('simpan-c5');
    Route::get('/penilaian/template', [TimKeuanganController::class, 'downloadTemplate'])->name('penilaian.template');
    Route::post('/penilaian/import', [TimKeuanganController::class, 'importExcel'])->name('penilaian.import');
    Route::get('/rekap', [TimKeuanganController::class, 'rekap'])->name('rekap');
    Route::get('/rekap/export', [TimKeuanganController::class, 'exportRekap'])->name('rekap.export');
});

// ── Supervisor ───────────────────────────────────────────────
Route::middleware(['auth', 'role:supervisor', 'prevent-back'])->prefix('supervisor')->name('supervisor.')->group(function () {
    Route::get('/dashboard', [SupervisorController::class, 'dashboard'])->name('dashboard');
    Route::get('/ranking', [SupervisorController::class, 'ranking'])->name('ranking');
    Route::post('/konfirmasi', [SupervisorController::class, 'konfirmasi'])->name('konfirmasi');
    Route::post('/override', [SupervisorController::class, 'override'])->name('override');
    Route::get('/riwayat', [SupervisorController::class, 'riwayat'])->name('riwayat');
    Route::get('/riwayat/{periode}/cetak', [SupervisorController::class, 'cetakRiwayat'])->name('riwayat.cetak');
    Route::get('/sensitivitas', [SupervisorController::class, 'sensitivitas'])->name('sensitivitas');
});

Route::middleware(['auth', 'prevent-back'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/foto', [ProfileController::class, 'destroyFoto'])->name('profile.foto.destroy');
    Route::put('/profile/ganti-password', [ProfileController::class, 'gantiPassword'])->name('profile.ganti-password');

    // --- Route untuk menandai notifikasi sudah dibaca ---
    Route::post('/notifikasi/mark-read', function (\Illuminate\Http\Request $request) {
        $request->user()->unreadNotifications->markAsRead();
        return response()->json(['status' => 'success']);
    })->name('notifikasi.mark-read');

    // ── Pesan Internal ───────────────────────────────────────────
    Route::get('/pesan', [App\Http\Controllers\MessageController::class, 'index'])->name('messages.index');
    Route::post('/pesan', [App\Http\Controllers\MessageController::class, 'store'])->name('messages.store');
    Route::get('/pesan/new/{user}', [App\Http\Controllers\MessageController::class, 'getNewMessages'])->name('messages.new');
});

// Route publik — tidak perlu login
Route::get('/hasil-ams', [PublikController::class, 'hasil'])->name('publik.hasil');
Route::get('/sertifikat/verifikasi/{nomor}', [PublikController::class, 'verifikasi'])->name('sertifikat.verifikasi')->where('nomor', '.*');

Route::middleware(['auth', 'role:admin,supervisor'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/periode/{periode}/ahp/proses', [PeriodeController::class, 'prosesAhp'])->name('periode.proses-ahp');
});