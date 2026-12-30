<?php

use App\Http\Controllers\Admin\AbsensiAdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\MataPelajaranController;
use App\Http\Controllers\Admin\NilaiAdminController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\TahunAjaranController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\PengaturanLokasiController;
use App\Http\Controllers\Admin\OrangTuaController;
use App\Http\Controllers\Admin\PengumumanController as AdminPengumumanController;
use App\Http\Controllers\Admin\KalenderAkademikController as AdminKalenderController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Guru\AbsensiGuruController;
use App\Http\Controllers\Guru\AbsensiQrGuruController;
use App\Http\Controllers\Guru\DashboardGuruController;
use App\Http\Controllers\Guru\NilaiGuruController;
use App\Http\Controllers\Guru\PengumumanGuruController;
use App\Http\Controllers\OrangTua\AbsensiOrangTuaController;
use App\Http\Controllers\OrangTua\DashboardOrangTuaController;
use App\Http\Controllers\OrangTua\JadwalOrangTuaController;
use App\Http\Controllers\OrangTua\NilaiOrangTuaController;
use App\Http\Controllers\OrangTua\PengumumanOrangTuaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Siswa\AbsensiSiswaController;
use App\Http\Controllers\Siswa\AbsensiQrSiswaController;
use App\Http\Controllers\Siswa\DashboardSiswaController;
use App\Http\Controllers\Siswa\NilaiSiswaController;
use App\Http\Controllers\Siswa\PengumumanSiswaController;
use App\Http\Controllers\KalenderAkademikSharedController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PengumumanPenerimaController;
use App\Http\Controllers\StorageFileController;
use Illuminate\Support\Facades\Route;

// ============================================================
// Auth Routes
// ============================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::get('/pengumuman/{pengumuman}/lampiran/{lampiran}', [PengumumanPenerimaController::class, 'download'])
        ->name('pengumuman.lampiran');
    Route::post('/pengumuman/{pengumuman}/konfirmasi', [PengumumanPenerimaController::class, 'konfirmasi'])
        ->name('pengumuman.konfirmasi');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// Halaman depan (Landing Page)
Route::get('/', fn () => view('welcome'))->name('home');

// ============================================================
// Profil (semua role)
// ============================================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// ============================================================
// Admin Routes
// ============================================================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Manajemen User
        Route::get('/users', [UserController::class, 'index'])->name('user.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('user.create');
        Route::post('/users', [UserController::class, 'store'])->name('user.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('user.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('user.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('user.destroy');
        Route::patch('/users/{user}/toggle-aktif', [UserController::class, 'toggleAktif'])->name('user.toggle-aktif');

        // Tahun Ajaran
        Route::get('/tahun-ajaran', [TahunAjaranController::class, 'index'])->name('tahun-ajaran.index');
        Route::get('/tahun-ajaran/create', [TahunAjaranController::class, 'create'])->name('tahun-ajaran.create');
        Route::post('/tahun-ajaran', [TahunAjaranController::class, 'store'])->name('tahun-ajaran.store');
        Route::get('/tahun-ajaran/{tahunAjaran}/edit', [TahunAjaranController::class, 'edit'])->name('tahun-ajaran.edit');
        Route::put('/tahun-ajaran/{tahunAjaran}', [TahunAjaranController::class, 'update'])->name('tahun-ajaran.update');
        Route::delete('/tahun-ajaran/{tahunAjaran}', [TahunAjaranController::class, 'destroy'])->name('tahun-ajaran.destroy');
        Route::patch('/tahun-ajaran/{tahunAjaran}/set-aktif', [TahunAjaranController::class, 'setAktif'])->name('tahun-ajaran.set-aktif');

        // Jurusan
        Route::get('/jurusan', [KelasController::class, 'jurusanIndex'])->name('jurusan.index');
        Route::post('/jurusan', [KelasController::class, 'jurusanStore'])->name('jurusan.store');
        Route::put('/jurusan/{jurusan}', [KelasController::class, 'jurusanUpdate'])->name('jurusan.update');
        Route::delete('/jurusan/{jurusan}', [KelasController::class, 'jurusanDestroy'])->name('jurusan.destroy');

        // Kelas (menggunakan binding 'kela' karena Laravel singularize 'kelas' -> 'kela')
        Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
        Route::get('/kelas/create', [KelasController::class, 'create'])->name('kelas.create');
        Route::post('/kelas', [KelasController::class, 'store'])->name('kelas.store');
        Route::get('/kelas/{kela}', [KelasController::class, 'show'])->name('kelas.show');
        Route::get('/kelas/{kela}/edit', [KelasController::class, 'edit'])->name('kelas.edit');
        Route::put('/kelas/{kela}', [KelasController::class, 'update'])->name('kelas.update');
        Route::delete('/kelas/{kela}', [KelasController::class, 'destroy'])->name('kelas.destroy');

        // Guru
        Route::get('/guru', [GuruController::class, 'index'])->name('guru.index');
        Route::get('/guru/create', [GuruController::class, 'create'])->name('guru.create');
        Route::post('/guru', [GuruController::class, 'store'])->name('guru.store');
        Route::get('/guru/{guru}', [GuruController::class, 'show'])->name('guru.show');
        Route::get('/guru/{guru}/edit', [GuruController::class, 'edit'])->name('guru.edit');
        Route::put('/guru/{guru}', [GuruController::class, 'update'])->name('guru.update');
        Route::delete('/guru/{guru}', [GuruController::class, 'destroy'])->name('guru.destroy');

        // Siswa
        Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
        Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
        Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
        Route::post('/siswa/bulk-action', [SiswaController::class, 'bulkAction'])->name('siswa.bulk-action');
        Route::get('/siswa/{siswa}', [SiswaController::class, 'show'])->name('siswa.show');
        Route::get('/siswa/{siswa}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
        Route::put('/siswa/{siswa}', [SiswaController::class, 'update'])->name('siswa.update');
        Route::delete('/siswa/{siswa}', [SiswaController::class, 'destroy'])->name('siswa.destroy');
        Route::patch('/siswa/{siswa}/pindah-kelas', [SiswaController::class, 'pindahKelas'])->name('siswa.pindah-kelas');

        // Mata Pelajaran
        Route::get('/mata-pelajaran', [MataPelajaranController::class, 'index'])->name('mata-pelajaran.index');
        Route::get('/mata-pelajaran/create', [MataPelajaranController::class, 'create'])->name('mata-pelajaran.create');
        Route::post('/mata-pelajaran', [MataPelajaranController::class, 'store'])->name('mata-pelajaran.store');
        Route::get('/mata-pelajaran/{mataPelajaran}/edit', [MataPelajaranController::class, 'edit'])->name('mata-pelajaran.edit');
        Route::put('/mata-pelajaran/{mataPelajaran}', [MataPelajaranController::class, 'update'])->name('mata-pelajaran.update');
        Route::delete('/mata-pelajaran/{mataPelajaran}', [MataPelajaranController::class, 'destroy'])->name('mata-pelajaran.destroy');
        Route::get('/mata-pelajaran/{mataPelajaran}/bobot', [MataPelajaranController::class, 'bobotIndex'])->name('mata-pelajaran.bobot');
        Route::post('/mata-pelajaran/{mataPelajaran}/bobot', [MataPelajaranController::class, 'bobotStore'])->name('mata-pelajaran.bobot.store');

        // Jadwal Pelajaran
        Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
        Route::get('/jadwal/grid', [JadwalController::class, 'grid'])->name('jadwal.grid');
        Route::get('/jadwal/export-pdf', [JadwalController::class, 'exportPdf'])->name('jadwal.export-pdf');
        Route::get('/jadwal/create', [JadwalController::class, 'create'])->name('jadwal.create');
        Route::post('/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
        Route::get('/jadwal/{jadwal}/edit', [JadwalController::class, 'edit'])->name('jadwal.edit');
        Route::put('/jadwal/{jadwal}', [JadwalController::class, 'update'])->name('jadwal.update');
        Route::delete('/jadwal/{jadwal}', [JadwalController::class, 'destroy'])->name('jadwal.destroy');

        // Absensi (Admin)
        Route::get('/absensi/rekap', [AbsensiAdminController::class, 'rekap'])->name('absensi.rekap');
        Route::get('/absensi/{absensi}/detail', [AbsensiAdminController::class, 'detail'])->name('absensi.detail');
        Route::put('/absensi/{absensi}/koreksi', [AbsensiAdminController::class, 'koreksi'])->name('absensi.koreksi');

        // Nilai & Rapor (Admin)
        Route::get('/nilai/laporan', [NilaiAdminController::class, 'laporan'])->name('nilai.laporan');
        Route::post('/nilai/finalisasi', [NilaiAdminController::class, 'finalisasi'])->name('nilai.finalisasi');
        Route::get('/nilai/peringkat', [NilaiAdminController::class, 'peringkat'])->name('nilai.peringkat');
        Route::get('/nilai/peringkat/export', [NilaiAdminController::class, 'exportPeringkatKelas'])->name('nilai.peringkat.export');
        Route::get('/nilai/rapor/siswa/{siswa}', [NilaiAdminController::class, 'exportRaporSiswa'])->name('nilai.rapor.siswa');
        Route::get('/nilai/rapor/kelas', [NilaiAdminController::class, 'exportRaporKelas'])->name('nilai.rapor.kelas');

        // ── RBAC: Manajemen Role & Permission (Dinamis) ──────────────
        Route::get('/roles', [RolePermissionController::class, 'roleIndex'])->name('roles.index');
        Route::get('/roles/create', [RolePermissionController::class, 'roleCreate'])->name('roles.create');
        Route::post('/roles', [RolePermissionController::class, 'roleStore'])->name('roles.store');
        Route::get('/roles/{role}/edit', [RolePermissionController::class, 'roleEdit'])->name('roles.edit');
        Route::put('/roles/{role}', [RolePermissionController::class, 'roleUpdate'])->name('roles.update');
        Route::delete('/roles/{role}', [RolePermissionController::class, 'roleDestroy'])->name('roles.destroy');

        Route::get('/permissions', [RolePermissionController::class, 'permissionIndex'])->name('permissions.index');
        Route::get('/permissions/create', [RolePermissionController::class, 'permissionCreate'])->name('permissions.create');
        Route::post('/permissions', [RolePermissionController::class, 'permissionStore'])->name('permissions.store');
        Route::delete('/permissions/{permission}', [RolePermissionController::class, 'permissionDestroy'])->name('permissions.destroy');

        Route::get('/users/{user}/roles', [RolePermissionController::class, 'userRoles'])->name('user.roles');
        Route::put('/users/{user}/roles', [RolePermissionController::class, 'userRolesUpdate'])->name('user.roles.update');

        // ── F3: Audit Log (Hanya-Baca / Append-Only) ────────────────
        Route::middleware('can:lihat-audit-log')->group(function () {
            Route::get('/audit-log', [AuditLogController::class, 'index'])->name('audit-log.index');
            Route::get('/audit-log/export', [AuditLogController::class, 'export'])->name('audit-log.export');
            Route::get('/audit-log/{activity}', [AuditLogController::class, 'show'])->name('audit-log.show');
        });

        // ── F2: Pengaturan Lokasi Sekolah & Geofencing ──────────────
        Route::get('/pengaturan-lokasi', [PengaturanLokasiController::class, 'index'])->name('pengaturan-lokasi.index');
        Route::put('/pengaturan-lokasi', [PengaturanLokasiController::class, 'update'])->name('pengaturan-lokasi.update');

        // ── F4-01: Data Orang Tua ──────────────────────────────────
        Route::resource('orang-tua', OrangTuaController::class);

        // ── F5: Pengumuman Sekolah ─────────────────────────────────
        Route::get('/pengumuman', [AdminPengumumanController::class, 'index'])->name('pengumuman.index');
        Route::get('/pengumuman/create', [AdminPengumumanController::class, 'create'])->name('pengumuman.create');
        Route::post('/pengumuman', [AdminPengumumanController::class, 'store'])->name('pengumuman.store');
        Route::get('/pengumuman/{pengumuman}/kehadiran', [AdminPengumumanController::class, 'kehadiran'])->name('pengumuman.kehadiran');
        Route::get('/pengumuman/{pengumuman}/edit', [AdminPengumumanController::class, 'edit'])->name('pengumuman.edit');
        Route::put('/pengumuman/{pengumuman}', [AdminPengumumanController::class, 'update'])->name('pengumuman.update');
        Route::delete('/pengumuman/{pengumuman}', [AdminPengumumanController::class, 'destroy'])->name('pengumuman.destroy');
        Route::patch('/pengumuman/{pengumuman}/toggle-aktif', [AdminPengumumanController::class, 'toggleAktif'])->name('pengumuman.toggle-aktif');

        // ── F5: Kalender Akademik ──────────────────────────────────
        Route::get('/kalender', [AdminKalenderController::class, 'index'])->name('kalender.index');
        Route::post('/kalender', [AdminKalenderController::class, 'store'])->name('kalender.store');
        Route::put('/kalender/{kalender}', [AdminKalenderController::class, 'update'])->name('kalender.update');
        Route::delete('/kalender/{kalender}', [AdminKalenderController::class, 'destroy'])->name('kalender.destroy');
    });

// ============================================================
// Guru Routes
// ============================================================
Route::middleware(['auth', 'role:guru,admin'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {

        Route::get('/dashboard', [DashboardGuruController::class, 'index'])->name('dashboard');

        // Jadwal
        Route::get('/jadwal', [DashboardGuruController::class, 'jadwal'])->name('jadwal');

        // Absensi
        Route::get('/absensi', [AbsensiGuruController::class, 'index'])->name('absensi.index');
        Route::get('/absensi/rekap', [AbsensiGuruController::class, 'rekap'])->name('absensi.rekap');
        Route::get('/absensi/create/{jadwal}', [AbsensiGuruController::class, 'create'])->name('absensi.create');
        Route::post('/absensi', [AbsensiGuruController::class, 'store'])->name('absensi.store');
        Route::get('/absensi/{absensi}', [AbsensiGuruController::class, 'show'])->name('absensi.show');
        Route::post('/absensi/{absensi}/override/{siswa}', [AbsensiGuruController::class, 'overrideSiswa'])->name('absensi.override');
        Route::post('/absensi/{absensi}/tolak/{siswa}', [AbsensiGuruController::class, 'tolakSiswa'])->name('absensi.tolak');

        // Sesi Absensi QR Dinamis (F1)
        Route::post('/absensi/qr/buka/{jadwal}', [AbsensiQrGuruController::class, 'buka'])->name('absensi.qr.buka');
        Route::get('/absensi/qr/{sesi}', [AbsensiQrGuruController::class, 'show'])->name('absensi.qr.show');
        Route::get('/absensi/qr/{sesi}/token', [AbsensiQrGuruController::class, 'token'])->name('absensi.qr.token');
        Route::get('/absensi/qr/{sesi}/live-status', [AbsensiQrGuruController::class, 'liveStatus'])->name('absensi.qr.status');
        Route::post('/absensi/qr/{sesi}/tolak/{siswa}', [AbsensiQrGuruController::class, 'tolakSiswa'])->name('absensi.qr.tolak');
        Route::post('/absensi/qr/{sesi}/tutup', [AbsensiQrGuruController::class, 'tutup'])->name('absensi.qr.tutup');

        // Nilai
        Route::get('/nilai', [NilaiGuruController::class, 'index'])->name('nilai.index');
        Route::get('/nilai/kelas/{kelas}', [NilaiGuruController::class, 'kelas'])->name('nilai.kelas');
        Route::get('/nilai/edit/{siswa}', [NilaiGuruController::class, 'editNilai'])->name('nilai.edit');
        Route::post('/nilai', [NilaiGuruController::class, 'storeNilai'])->name('nilai.store');
        Route::post('/nilai/detail', [NilaiGuruController::class, 'storeDetailNilai'])->name('nilai.detail.store');
        Route::delete('/nilai/detail/{detailNilai}', [NilaiGuruController::class, 'destroyDetailNilai'])->name('nilai.detail.destroy');
        Route::get('/nilai/rapor/kelas/{kelas}', [NilaiGuruController::class, 'exportRapor'])->name('nilai.rapor.kelas');

        // Pengumuman & Kalender Akademik (F5)
        Route::get('/pengumuman', [PengumumanGuruController::class, 'index'])->name('pengumuman.index');
        Route::get('/pengumuman/{pengumuman}', [PengumumanGuruController::class, 'show'])->name('pengumuman.show');
        Route::get('/kalender', [KalenderAkademikSharedController::class, 'index'])->name('kalender');
    });

// ============================================================
// Siswa Routes
// ============================================================
Route::middleware(['auth', 'role:siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {

        Route::get('/dashboard', [DashboardSiswaController::class, 'index'])->name('dashboard');

        // Jadwal
        Route::get('/jadwal', [NilaiSiswaController::class, 'jadwal'])->name('jadwal');

        // Absensi
        Route::get('/absensi', [AbsensiSiswaController::class, 'index'])->name('absensi');
        Route::get('/absensi/scan', [AbsensiQrSiswaController::class, 'index'])->name('absensi.scan');
        Route::post('/absensi/scan', [AbsensiQrSiswaController::class, 'scan'])->name('absensi.scan.post');

        // Nilai & Rapor
        Route::get('/nilai', [NilaiSiswaController::class, 'index'])->name('nilai');
        Route::get('/nilai/rapor/download', [NilaiSiswaController::class, 'downloadRapor'])->name('rapor.download');

        // Pengumuman & Kalender Akademik (F5)
        Route::get('/pengumuman', [PengumumanSiswaController::class, 'index'])->name('pengumuman.index');
        Route::get('/pengumuman/{pengumuman}', [PengumumanSiswaController::class, 'show'])->name('pengumuman.show');
        Route::get('/kalender', [KalenderAkademikSharedController::class, 'index'])->name('kalender');
    });

// ============================================================
// Orang Tua Routes (F4 & F5)
// ============================================================
Route::middleware(['auth', 'role:orang_tua', 'can:lihat-data-anak'])
    ->prefix('orang-tua')
    ->name('orang-tua.')
    ->group(function () {
        Route::get('/dashboard', [DashboardOrangTuaController::class, 'dashboard'])->name('dashboard');
        Route::post('/switch-anak/{siswa}', [DashboardOrangTuaController::class, 'switchAnak'])->name('switch-anak');

        Route::get('/jadwal', [JadwalOrangTuaController::class, 'index'])->name('jadwal');
        Route::get('/absensi', [AbsensiOrangTuaController::class, 'index'])->name('absensi');
        Route::get('/nilai', [NilaiOrangTuaController::class, 'index'])->name('nilai');
        Route::get('/nilai/rapor/{siswa}', [NilaiOrangTuaController::class, 'raporPdf'])->name('nilai.rapor-pdf');

        Route::get('/pengumuman', [PengumumanOrangTuaController::class, 'index'])->name('pengumuman');
        Route::get('/pengumuman/{pengumuman}', [PengumumanOrangTuaController::class, 'show'])->name('pengumuman.show');
        Route::get('/kalender', [KalenderAkademikSharedController::class, 'index'])->name('kalender');
    });

// ============================================================
// Pusat Notifikasi (F6 - Semua Pengguna Terotentikasi)
// ============================================================
Route::middleware('auth')->group(function () {
    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifikasi/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
    Route::get('/notifikasi/pengaturan', [NotificationController::class, 'settings'])->name('notifications.settings');
    Route::put('/notifikasi/pengaturan', [NotificationController::class, 'updateSettings'])->name('notifications.settings.update');
    Route::post('/notifikasi/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::get('/notifikasi/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::delete('/notifikasi/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
});

// ============================================================
// Fallback Layanan File Publik (Production Image & File Delivery)
// ============================================================
Route::get('/storage/{path}', [StorageFileController::class, 'show'])
    ->where('path', '.*')
    ->name('storage.file');


