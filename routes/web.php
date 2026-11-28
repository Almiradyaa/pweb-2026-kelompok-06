use App\Http\Controllers\PeminjamanController;

Route::middleware(['auth', 'verified'])->group(function () {

    // Khusus Anggota (Pengajuan & Pengembalian Awal)
    Route::middleware('role:anggota')->group(function () {
        Route::post('/pinjam', [PeminjamanController::class, 'store'])->name('pinjam.store');
        Route::post('/pinjam/{id}/kembali-awal', [PeminjamanController::class, 'earlyReturn'])->name('pinjam.earlyReturn');
    });

    // Khusus Pustakawan (Persetujuan & Sirkulasi)
    Route::middleware('role:pustakawan')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/sirkulasi', [PeminjamanController::class, 'index'])->name('sirkulasi.index');
        Route::post('/sirkulasi/{id}/approve', [PeminjamanController::class, 'approve'])->name('sirkulasi.approve');
        Route::post('/sirkulasi/{id}/reject', [PeminjamanController::class, 'reject'])->name('sirkulasi.reject');
        Route::post('/sirkulasi/{id}/return', [PeminjamanController::class, 'returnBook'])->name('sirkulasi.return');
    });
});