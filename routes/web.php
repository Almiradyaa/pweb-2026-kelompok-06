<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PustakawanDashboardController;
use App\Http\Controllers\Admin\PenulisController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\BacaBukuController;

Route::get('/', fn () => view('anggota.landing'))->name('home');

Route::get('/katalog', fn () => view('anggota.catalog'))->name('katalog');

Route::get('/detail-buku', fn () => view('anggota.detail-buku'))->name('buku.detail.view');

// Dashboard sesuai peran setelah login
Route::get('/dashboard', function () {
    return auth()->user()->isPustakawan()
        ? redirect()->route('pustakawan.dashboard')
        : view('anggota.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rute Profil & Peminjaman Pengguna Login
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/pinjam-detail', fn () => view('anggota.pinjam-detail'))->name('pinjam.detail');
});

// Rute Terproteksi Berdasarkan Peran (Anggota & Pustakawan)
Route::middleware(['auth', 'verified'])->group(function () {

    // Baca e-book: hanya peminjam aktif (atau pustakawan), dijaga BukuPolicy@baca
    Route::get('/baca/{buku}', [BacaBukuController::class, 'show'])
        ->middleware('can:baca,buku')->name('baca.show');
    Route::get('/baca/{buku}/berkas', [BacaBukuController::class, 'berkas'])
        ->middleware('can:baca,buku')->name('baca.berkas');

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

        Route::get('/sirkulasi', [PeminjamanController::class, 'index'])->name('sirkulasi.index');
        Route::post('/sirkulasi/{id}/approve', [PeminjamanController::class, 'approve'])->name('sirkulasi.approve');
        Route::post('/sirkulasi/{id}/reject', [PeminjamanController::class, 'reject'])->name('sirkulasi.reject');
        Route::post('/sirkulasi/{id}/return', [PeminjamanController::class, 'returnBook'])->name('sirkulasi.return');
    });
});

// Rute Dashboard dan CRUD Buku khusus untuk Pustakawan
Route::middleware(['auth', 'role:pustakawan'])->group(function () {
    Route::get('/pustakawan/dashboard', [PustakawanDashboardController::class, 'index'])
        ->name('pustakawan.dashboard');

    Route::resource('buku', BukuController::class);
});

// Rute Preview Sementara UI Frontend (Dari main)
if (! app()->isProduction()) {
Route::view('/preview-daftar-email', 'auth.register-email');
Route::view('/preview-daftar-sandi', 'auth.register-password');
Route::view('/preview-otp', 'auth.verify-otp');
Route::view('/preview-daftar-profil', 'auth.register-profile');
Route::view('/preview-login', 'auth.login');
Route::view('/preview-landing', 'anggota.landing');
Route::view('/preview-katalog', 'anggota.catalog');

Route::get('/preview-antre', function () {
    return view('anggota.pinjam-detail', ['status' => 'antre']);
});

Route::get('/preview-dipinjam', function () {
    return view('anggota.pinjam-detail', ['status' => 'dipinjam']);
});

Route::get('/preview-detail-buku', function () {
    return view('anggota.detail-buku');
});

Route::get('/preview-detail-antre/{slug?}', function (?string $slug = 'beautiful-boy') {
    $books = [
        'beautiful-boy' => [
            'title' => 'Beautiful Boy',
            'author' => 'David Sheff',
            'categories' => ['Non-Fiksi'],
            'is_new' => true,
            'cover' => 'images/book-4.png',
            'release_year' => '2008',
            'stock' => 0,
            'synopsis' => 'kisah nyata karya David Sheff tentang perjuangan berat seorang ayah menghadapi kecanduan metamfetamin yang menghancurkan hidup putranya yang cerdas, Nic. Melalui siklus rehabilitasi dan kekambuhan yang terus berulang, David berusaha memahami ilmu di balik kecanduan sambil menjaga kewarasannya dan tetap mencintai sang anak tanpa terjebak dalam perilaku yang merusak. Kisah ini menyoroti dampak emosional kecanduan terhadap keluarga serta keteguhan harapan di tengah ketidakberdayaan orang tua untuk menyelamatkan anaknya sendiri.',
            'available_again' => '01-01-2027',
            'return_date' => '06-01-2027',
            'queue_action' => '#antre-submit',
        ],
        'sense-and-sensibility' => [
            'title' => 'Sense and Sensibility',
            'author' => 'Jane Austen',
            'categories' => ['Fiksi'],
            'is_new' => true,
            'cover' => 'images/book-3.png',
            'release_year' => '1811',
            'stock' => 0,
            'synopsis' => 'Setelah kehilangan harta warisan, keluarga Dashwood pindah ke Barton Cottage. Elinor menghadapi cinta yang rumit dengan Edward Ferrars, sementara Marianne patah hati karena ditinggalkan John Willoughby. Setelah melewati berbagai konflik dan kekecewaan, Elinor menikahi Edward, sedangkan Marianne menikahi Kolonel Brandon.',
            'available_again' => '01-01-2027',
            'return_date' => '06-01-2027',
            'queue_action' => '#antre-submit',
        ],
    ];

    $selectedBook = $books[$slug] ?? $books['beautiful-boy'];

    $similarBooks = [
        [
            'title' => 'Persuasion',
            'author' => 'Jane Austen',
            'categories' => ['Fiksi'],
            'is_new' => true,
            'cover' => 'images/book-5.png',
            'stock' => 4,
            'url' => url('/preview-detail-antre/sense-and-sensibility'),
        ],
        [
            'title' => 'North and South',
            'author' => 'Elizabeth Gaskell',
            'categories' => ['Fiksi'],
            'is_new' => true,
            'cover' => 'images/book-9.png',
            'stock' => 2,
            'url' => url('/preview-detail-antre/beautiful-boy'),
        ],
        [
            'title' => 'Marie Antoinette',
            'author' => 'Antonia Fraser',
            'categories' => ['Non-Fiksi'],
            'is_new' => true,
            'cover' => 'images/book-8.png',
            'stock' => 3,
            'url' => url('/preview-detail-antre/sense-and-sensibility'),
        ],
    ];

    return view('anggota.detail-buku', [
        'book' => $selectedBook,
        'similarBooks' => $similarBooks,
    ]);
});

Route::get('/preview-baca-buku', function () {
    return view('anggota.baca-buku', [
        'bookTitle' => 'Baca E-Book',
        'pdfUrl' => asset('books/sample-books.pdf'),
        'initialPage' => 1,
        'backUrl' => url('/preview-dipinjam'),
    ]);
});

Route::get('/preview-pustakawan-verifikasi', function () {
    return view('pustakawan.verifikasi', [
        'adminName' => 'Admin007',
    ]);
});

Route::get('/preview-pustakawan-pengaturan', function () {
    return view('pustakawan.pengaturan');
});

Route::get('/preview-pustakawan-ubah-profil', function () {
    return view('pustakawan.ubah-profil');
});

Route::get('/preview-pustakawan-ubah-email', function () {
    return view('pustakawan.ubah-email');
});

Route::get('/preview-pustakawan-ubah-email-otp', function () {
    return view('pustakawan.ubah-email-otp');
});

Route::get('/preview-pustakawan-ubah-kata-sandi', function () {
    return view('pustakawan.ubah-kata-sandi');
});

Route::get('/preview-pustakawan-hapus-akun', function () {
    return view('pustakawan.hapus-akun', [
        'userName' => 'Emma',
    ]);
});

Route::get('/preview-pustakawan-antrean', function () {
    return view('pustakawan.antrean');
});

Route::get('/preview-pustakawan-tambah-buku', function () {
    return view('pustakawan.tambah-buku');
});

Route::get('/preview-pustakawan-peminjaman-baru', function () {
    return view('pustakawan.peminjaman-baru');
});

Route::get('/preview-pustakawan-edit-buku', function () {
    return view('pustakawan.edit-buku');
});

Route::get('/preview-pustakawan-kelola-penulis', function () {
    return view('pustakawan.kelola-penulis');
});

Route::get('/preview-pustakawan-kelola-buku', function () {
    return view('pustakawan.kelola-buku');
});

Route::get('/preview-pustakawan-kelola-anggota', function () {
    return view('pustakawan.kelola-anggota');
});

}
require __DIR__.'/auth.php';