# Laporan QA Automated Testing — Nilai Tambah 3

**Role:** Database & QA Engineer  
**Branch Aktif:** `fitur/automated-testing`  
**Tanggal Pengujian:** 29 November 2026  

---

## 1. Tujuan Pengujian

Memverifikasi secara otomatis bahwa fitur inti pengelolaan koleksi buku dan katalog berjalan sesuai spesifikasi keamanan, otorisasi peran (*role-based access control*), validasi input, serta integritas operasi database (CRUD) tanpa mengganggu data pada database utama.

## 2. Lingkup Pengujian

Pengujian otomatis (`tests/Feature/`) mencakup tiga area utama:
1. **Pembatasan Akses Berdasarkan Role (`BukuAccessTest.php`)**
   - Akses pengunjung (*guest*) ke manajemen buku.
   - Penolakan akses *role* `anggota` terhadap halaman dan aksi CRUD buku (`GET`, `POST`, `PUT`, `DELETE`).
   - Akses *role* `pustakawan` ke dashboard pustakawan serta validasi input pembuatan buku.
2. **Operasi CRUD Buku & Integritas Database (`BukuCrudTest.php`)**
   - Melihat daftar buku, menambah buku, mengubah buku, menghapus buku, serta penolakan ISBN duplikat.
3. **Akses Katalog & Detail Buku (`KatalogTest.php`)**
   - Akses halaman `/katalog` oleh pengunjung, anggota, dan pustakawan, serta akses halaman `/detail-buku`.

## 3. Lingkungan dan Konfigurasi Testing

Berdasarkan `phpunit.xml`:
- **Framework:** Laravel 12.73.0
- **PHP:** 8.5.11
- **Test Runner:** PHPUnit (bawaan proyek)
- **Environment:** `APP_ENV=testing`
- **Database Testing:** SQLite in-memory (`DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`) dengan trait `RefreshDatabase` sehingga database MySQL utama tidak tersentuh.
- **Driver Pendukung:** `CACHE_STORE=array`, `SESSION_DRIVER=array`, `QUEUE_CONNECTION=sync`, `MAIL_MAILER=array`.
- **Isolasi Data:** Seluruh test menggunakan factory/fixture lokal (`User::factory()`, `Penulis::create()`, `Buku::create()`) dan bersifat independen (tidak bergantung pada urutan eksekusi).

## 4. Daftar Skenario Pengujian

### A. `tests/Feature/BukuAccessTest.php` (7 Skenario)
1. `test_guest_cannot_access_buku_management`
2. `test_anggota_cannot_access_buku_management`
3. `test_anggota_cannot_create_buku`
4. `test_anggota_cannot_update_buku`
5. `test_anggota_cannot_delete_buku`
6. `test_pustakawan_can_access_pustakawan_dashboard`
7. `test_pustakawan_book_creation_requires_valid_data`

### B. `tests/Feature/BukuCrudTest.php` (5 Skenario)
1. `test_pustakawan_dapat_melihat_daftar_buku`
2. `test_pustakawan_dapat_menambahkan_buku`
3. `test_pustakawan_dapat_mengubah_buku`
4. `test_pustakawan_dapat_menghapus_buku`
5. `test_sistem_menolak_isbn_duplikat`

### C. `tests/Feature/KatalogTest.php` (4 Skenario)
1. `test_pengunjung_can_access_katalog`
2. `test_anggota_can_access_katalog`
3. `test_pustakawan_can_access_katalog`
4. `test_pengunjung_can_access_detail_buku`

## 5. Expected Result, Actual Result, dan Status Pengujian

### Hasil Pengujian QA (`BukuAccessTest`, `BukuCrudTest`, `KatalogTest`)

| File Test | Nama Skenario | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- |
| `BukuAccessTest` | `guest cannot access buku management` | Redirect ke `/login` (302) | Redirect ke `/login` | **PASS** |
| `BukuAccessTest` | `anggota cannot access buku management` | HTTP 403 Forbidden | HTTP 403 Forbidden | **PASS** |
| `BukuAccessTest` | `anggota cannot create buku` | HTTP 403 Forbidden & tabel `buku` tetap 0 baris | HTTP 403 Forbidden & database tetap kosong | **PASS** |
| `BukuAccessTest` | `anggota cannot update buku` | HTTP 403 Forbidden & judul buku di DB tidak berubah | HTTP 403 Forbidden & data DB tidak berubah | **PASS** |
| `BukuAccessTest` | `anggota cannot delete buku` | HTTP 403 Forbidden & data buku tetap ada di DB | HTTP 403 Forbidden & data DB tetap ada | **PASS** |
| `BukuAccessTest` | `pustakawan can access pustakawan dashboard` | HTTP 200 OK | HTTP 200 OK | **PASS** |
| `BukuAccessTest` | `pustakawan book creation requires valid data` | Session error validasi (`judul`, `penulis_id`, `isbn`, `tahun_terbit`, `stok`) | Session error validasi lengkap | **PASS** |
| `BukuCrudTest` | `pustakawan dapat melihat daftar buku` | HTTP 200 OK | HTTP 500 (`View [admin.buku.index] not found.`) | **FAIL** |
| `BukuCrudTest` | `pustakawan dapat menambahkan buku` | Data tersimpan di DB & redirect ke `route('buku.index')` | Data tersimpan di DB, namun HTTP 500 (`Route [admin.buku.index] not defined.`) | **FAIL** |
| `BukuCrudTest` | `pustakawan dapat mengubah buku` | Data terupdate di DB & redirect ke `route('buku.index')` | Data terupdate di DB, namun HTTP 500 (`Route [admin.buku.index] not defined.`) | **FAIL** |
| `BukuCrudTest` | `pustakawan dapat menghapus buku` | Data terhapus di DB & redirect ke `route('buku.index')` | Data terhapus di DB, namun HTTP 500 (`Route [admin.buku.index] not defined.`) | **FAIL** |
| `BukuCrudTest` | `sistem menolak isbn duplikat` | Session error pada `isbn` & jumlah baris `buku` tetap 1 | Session error `isbn` & jumlah baris DB tetap 1 | **PASS** |
| `KatalogTest` | `pengunjung can access katalog` | HTTP 200 OK | HTTP 500 (`View [catalog] not found.`) | **FAIL** |
| `KatalogTest` | `anggota can access katalog` | HTTP 200 OK | HTTP 500 (`View [catalog] not found.`) | **FAIL** |
| `KatalogTest` | `pustakawan can access katalog` | HTTP 200 OK | HTTP 500 (`View [catalog] not found.`) | **FAIL** |
| `KatalogTest` | `pengunjung can access detail buku` | HTTP 200 OK | HTTP 500 (`View [detail-buku] not found.`) | **FAIL** |

### Ringkasan Eksekusi Khusus QA (16 Skenario)
- **Total Pengujian QA:** **16 test** (**8 PASS**, **8 FAIL**)
  - `BukuAccessTest.php`: 7 test (**7 PASS**, 0 FAIL)
  - `BukuCrudTest.php`: 5 test (**1 PASS**, 4 FAIL)
  - `KatalogTest.php`: 4 test (0 PASS, **4 FAIL**)
- **Catatan Operasi CRUD Buku:** Pada skenario tambah, ubah, dan hapus buku di `BukuCrudTest.php`, operasi database (`Buku::create`, `$buku->update`, dan `$buku->delete`) **berhasil mengubah data pada database SQLite in-memory**, tetapi respons HTTP tetap menghasilkan **HTTP 500** karena proses *redirect* memanggil `route('admin.buku.index')` yang tidak terdaftar (`RouteNotFoundException`).

### Ringkasan Eksekusi Keseluruhan (`php artisan test`)
- **Total Seluruh Suite Laravel:** **41 test** (**30 PASS**, **11 FAIL**, 84 assertions, durasi 5.92s)
- **Rincian Seluruh Suite (termasuk test bawaan Laravel/Breeze):**
  - `Tests\Unit\ExampleTest`: 1 passed
  - `Tests\Feature\Auth\*`: 18 passed
  - `Tests\Feature\BukuAccessTest` *(QA)*: 7 passed
  - `Tests\Feature\BukuCrudTest` *(QA)*: 1 passed, 4 failed
  - `Tests\Feature\KatalogTest` *(QA)*: 4 failed
  - `Tests\Feature\ExampleTest` *(bawaan)*: 1 failed (`View [landing] not found.`)
  - `Tests\Feature\ProfileTest` *(bawaan)*: 3 passed, 2 failed (`ProfileController::destroy()` tidak tersedia)

## 6. Daftar Bug Aplikasi yang Ditemukan

Berdasarkan pesan error dan *stack trace* pada eksekusi aktual, 8 kegagalan pada skenario QA dipicu oleh ketidaksinkronan view dan route pada kode aplikasi (HTTP 500), dengan rincian sebagai berikut:

1. **View `admin.buku.index` tidak ditemukan**
   - **Lokasi:** `app/Http/Controllers/BukuController.php` (baris 27, serta `create`, `show`, `edit` yang merujuk `admin.buku.*`).
   - **Detail:** Folder `resources/views/admin/buku/` tidak tersedia; tampilan pengelolaan buku berada di `resources/views/pustakawan/`.
2. **Route `admin.buku.index` tidak terdaftar**
   - **Lokasi:** `app/Http/Controllers/BukuController.php` (baris 79, 144, 166) vs `routes/web.php` (baris 68–73).
   - **Detail:** `Route::resource('buku', BukuController::class)` didaftarkan di luar grup `name('admin.')`, sehingga nama route yang valid adalah `buku.index`, bukan `admin.buku.index`.
3. **View `catalog` tidak ditemukan pada route `/katalog`**
   - **Lokasi:** `routes/web.php` (baris 17–19).
   - **Detail:** Route memanggil `view('catalog')`, padahal file view berada di `resources/views/anggota/catalog.blade.php` (`anggota.catalog`).
4. **View `detail-buku` tidak ditemukan pada route `/detail-buku`**
   - **Lokasi:** `routes/web.php` (baris 21–23).
   - **Detail:** Route memanggil `view('detail-buku')`, padahal file view berada di `resources/views/anggota/detail-buku.blade.php` (`anggota.detail-buku`).
5. **Temuan di luar cakupan CRUD/Katalog (untuk diketahui tim):**
   - Route `/` di `routes/web.php` (baris 12–14) memanggil `view('landing')`, sedangkan file berada di `resources/views/anggota/landing.blade.php` (`anggota.landing`).
   - Route `DELETE /profile` di `routes/web.php` (baris 34) memanggil `ProfileController::destroy()`, tetapi method tersebut tidak ada di `app/Http/Controllers/ProfileController.php`.

## 7. Rekomendasi Perbaikan untuk Anggota Backend / Frontend

1. **Tim Backend (`BukuController.php` & `routes/web.php`):**
   - Ganti `redirect()->route('admin.buku.index')` di `BukuController::store()`, `update()`, dan `destroy()` menjadi `redirect()->route('buku.index')` (atau pindahkan resource `buku` ke grup `admin.` secara konsisten).
   - Sinkronkan pemanggilan view pada `BukuController` (`admin.buku.*`) dengan tim frontend (`resources/views/pustakawan/`).
2. **Tim Backend / Frontend (`routes/web.php`):**
   - Ubah `view('catalog')` menjadi `view('anggota.catalog')` pada route `/katalog`.
   - Ubah `view('detail-buku')` menjadi `view('anggota.detail-buku')` pada route `/detail-buku`.
   - Ubah `view('landing')` menjadi `view('anggota.landing')` pada route `/`.
3. **Tim Backend (`ProfileController.php`):**
   - Tambahkan kembali method `destroy()` jika fitur hapus akun digunakan, atau hapus route `DELETE /profile` dan test terkait jika fitur dinonaktifkan.

## 8. Kesimpulan Hasil Pengujian

- Pekerjaan **Automated Testing (Nilai Tambah 3)** telah diimplementasikan lengkap pada `tests/Feature/BukuAccessTest.php`, `tests/Feature/BukuCrudTest.php`, dan `tests/Feature/KatalogTest.php` dengan total **16 skenario pengujian** menggunakan SQLite in-memory.
- Seluruh mekanisme otorisasi berbasis role (`guest`, `anggota`, `pustakawan`), validasi input wajib, serta validasi ISBN unik terbukti berjalan dengan baik (**8 skenario PASS** pada fitur yang sudah terhubung penuh).
- **8 skenario FAIL** pada `BukuCrudTest` dan `KatalogTest` menjadi bukti valid yang mendeteksi ketidaksinkronan penamaan view dan route pada aplikasi untuk segera ditindaklanjuti oleh tim backend/frontend.
