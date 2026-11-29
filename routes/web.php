<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnggotaAreaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PustakawanDashboardController;
use App\Http\Controllers\Admin\PenulisController;
use App\Http\Controllers\Admin\AnggotaController;

/*
|--------------------------------------------------------------------------
| Halaman Publik & Sisi Anggota / Pengunjung
|--------------------------------------------------------------------------
*/
Route::get('/', [AnggotaAreaController::class, 'landing'])->name('home');
Route::get('/katalog', [AnggotaAreaController::class, 'catalog'])->name('katalog');
Route::get('/detail-buku/{id?}', [AnggotaAreaController::class, 'detailBuku'])->name('buku.detail.view');

/*
|--------------------------------------------------------------------------
| Dashboard Umum & Pengelolaan Akun Pengguna Login
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [AnggotaAreaController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/pinjam-detail/{id?}', [AnggotaAreaController::class, 'pinjamDetail'])->name('pinjam.detail');
    Route::get('/baca-buku/{id?}', [AnggotaAreaController::class, 'bacaBuku'])->name('buku.baca');
});

/*
|--------------------------------------------------------------------------
| Rute Terproteksi Berdasarkan Peran (Anggota & Pustakawan)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // Khusus Anggota (Pengajuan & Pengembalian Awal)
    Route::middleware('role:anggota')->group(function () {
        Route::post('/pinjam', [PeminjamanController::class, 'store'])->name('pinjam.store');
        Route::post('/pinjam/{id}/kembali-awal', [PeminjamanController::class, 'earlyReturn'])->name('pinjam.earlyReturn');
    });

    // Khusus Pustakawan (CRUD Penulis, CRUD Anggota, Persetujuan & Sirkulasi)
    Route::middleware('role:pustakawan')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('penulis', PenulisController::class)
            ->parameters(['penulis' => 'penulis'])
            ->except('show');

        Route::resource('anggota', AnggotaController::class)
            ->parameters(['anggota' => 'anggota'])
            ->except('show');
        Route::patch('/anggota/{anggota}/toggle-ban', [AnggotaController::class, 'toggleBan'])
            ->name('anggota.toggle-ban');

        Route::get('/sirkulasi', [PeminjamanController::class, 'index'])->name('sirkulasi.index');
        Route::get('/sirkulasi/riwayat', [PeminjamanController::class, 'riwayat'])->name('sirkulasi.riwayat');
        Route::patch('/sirkulasi/{id}/approve', [PeminjamanController::class, 'approve'])->name('sirkulasi.approve');
        Route::patch('/sirkulasi/{id}/reject', [PeminjamanController::class, 'reject'])->name('sirkulasi.reject');
        Route::patch('/sirkulasi/{id}/return', [PeminjamanController::class, 'returnBook'])->name('sirkulasi.return');
    });
});

/*
|--------------------------------------------------------------------------
| Rute Dashboard & CRUD Buku Khusus untuk Pustakawan
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:pustakawan'])->group(function () {
    Route::get('/pustakawan/dashboard', [PustakawanDashboardController::class, 'index'])
        ->name('pustakawan.dashboard');

    Route::resource('buku', BukuController::class);
});

/*
|--------------------------------------------------------------------------
| Rute Preview Sementara UI Frontend (Non-Production)
|--------------------------------------------------------------------------
*/
if (! app()->isProduction()) {
    Route::view('/preview-daftar-email', 'auth.register-email');
    Route::view('/preview-daftar-sandi', 'auth.register-password');
    Route::view('/preview-otp', 'auth.verify-otp');
    Route::view('/preview-daftar-profil', 'auth.register-profile');
    Route::view('/preview-login', 'auth.login');
    Route::view('/preview-landing', 'anggota.landing');
    Route::view('/preview-katalog', 'anggota.catalog');
    Route::view('/preview-baca', 'anggota.baca-buku');

    Route::get('/preview-antre', function () {
        return view('anggota.pinjam-detail', ['status' => 'antre']);
    });

    Route::get('/preview-dipinjam', function () {
        return view('anggota.pinjam-detail', ['status' => 'dipinjam']);
    });

    // Preview Halaman Sisi Pustakawan
    Route::prefix('preview-pustakawan')->group(function () {
        Route::view('/dashboard', 'pustakawan.dashboard');
        Route::view('/antrean', 'pustakawan.antrean');
        Route::view('/peminjaman-baru', 'pustakawan.peminjaman-baru');
        Route::view('/kelola-buku', 'pustakawan.kelola-buku');
        Route::view('/tambah-buku', 'pustakawan.tambah-buku');
        Route::view('/edit-buku', 'pustakawan.edit-buku');
        Route::view('/kelola-penulis', 'pustakawan.kelola-penulis');
        Route::view('/kelola-anggota', 'pustakawan.kelola-anggota');
        Route::view('/pengaturan', 'pustakawan.pengaturan');
        Route::view('/ubah-profil', 'pustakawan.ubah-profil');
        Route::view('/ubah-email', 'pustakawan.ubah-email');
        Route::view('/ubah-email-otp', 'pustakawan.ubah-email-otp');
        Route::view('/ubah-kata-sandi', 'pustakawan.ubah-kata-sandi');
        Route::view('/hapus-akun', 'pustakawan.hapus-akun');
        Route::view('/verifikasi', 'pustakawan.verifikasi');
    });
}

require __DIR__.'/auth.php';