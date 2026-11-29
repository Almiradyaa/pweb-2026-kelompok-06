# batabutu - Sistem Informasi Perpustakaan Digital (e-Library)

**batabutu** adalah aplikasi web Perpustakaan Digital (*e-Library*) berbasis Laravel yang dirancang untuk memudahkan pengelolaan koleksi buku, data penulis dan anggota, serta sirkulasi peminjaman, antrean (*waitlist*), dan pembacaan e-book secara daring berdasarkan hak akses peran (**Pustakawan** dan **Anggota**).

---

## Fitur

### Fitur Wajib
- **Autentikasi & Otorisasi Peran:** Registrasi akun baru (otomatis sebagai `anggota`), login, logout, manajemen profil pengguna (ubah nama, email, dan kata sandi), serta pembatasan akses halaman menggunakan *middleware* peran (`pustakawan` dan `anggota`).
- **Katalog Publik & Pencarian Buku:** Daftar koleksi buku pada halaman beranda (`/`) dan katalog (`/katalog`) lengkap dengan fitur pencarian judul/penulis, filter kategori serta status ketersediaan stok, dan halaman detail informasi serta sinopsis buku (`/detail-buku/{id}`).
- **Manajemen Koleksi Buku & Penulis (Pustakawan):** CRUD lengkap data buku (`/buku`) dan data penulis (`/admin/penulis`) disertai pengaturan stok, kategori, serta konfirmasi sebelum penghapusan data.
- **Manajemen Anggota (Pustakawan):** Pengelolaan data anggota perpustakaan (`/admin/anggota`) termasuk pemantauan pinjaman aktif serta fitur pembekuan/aktifkan akun anggota (*ban / unban*).
- **Sirkulasi Peminjaman & Antrean (Anggota & Pustakawan):**
  - **Anggota:** Mengajukan peminjaman buku, masuk daftar antrean (*waitlist*) saat stok habis, memantau ringkasan status di dashboard (`/dashboard`) maupun detail transaksi (`/pinjam-detail/{id}`), membaca e-book PDF langsung di peramban (`/baca-buku/{id}`), dan melakukan pengembalian lebih awal.
  - **Pustakawan:** Memantau statistik ringkasan dan aktivitas terbaru pada dashboard (`/pustakawan/dashboard`), menyetujui atau menolak pengajuan peminjaman, mencatat pengembalian buku (`/admin/sirkulasi`), serta melihat riwayat sirkulasi (`/admin/sirkulasi/riwayat`).

### Fitur Tambahan (3 Fitur)
1. **Unggah File Sampul & E-Book PDF (`Storage`):** Pustakawan dapat mengunggah gambar sampul (*cover*) buku dan berkas e-book format `.pdf` melalui penyimpanan lokal terpublikasi (`storage/app/public` via `php artisan storage:link`) untuk ditampilkan di katalog dan dibaca oleh anggota.
2. **Notifikasi Email Otomatis (`Laravel Mail`):** Pengiriman email pemberitahuan otomatis kepada anggota ketika status pengajuan peminjaman disetujui atau ditolak oleh pustakawan menggunakan kelas *Mailable* dan konfigurasi SMTP/Mailtrap.
3. **Pengujian Otomatis (`PHPUnit`):** Pengujian skenario fitur dan otorisasi lintas peran (registrasi, pemisahan akses `pustakawan` vs `anggota`, manajemen profil) menggunakan rangkaian pengujian otomatis (`php artisan test`).

---

## Teknologi & Library Tambahan

- **Backend Framework:** Laravel 12 / 13 (PHP 8.2+)
- **Frontend & Styling:** Blade Template Engine, Tailwind CSS, Vite, Alpine.js
- **Database:** MySQL / MariaDB (dengan dukungan SQLite untuk pengujian otomatis)
- **Autentikasi Starter Kit:** `laravel/breeze` (Blade stack)
- **Pengujian Otomatis:** `phpunit/phpunit` (bawaan Laravel)
- **Layanan Mail Pengujian:** SMTP / Mailtrap (untuk notifikasi email sirkulasi)

---

## Cara Instalasi

Ikuti langkah-langkah berikut untuk menjalankan aplikasi dari hasil *clone* baru di lingkungan lokal:

```bash
# 1. Clone repositori
git clone https://github.com/<organisasi-atau-username>/pweb-2026-kelompok-06.git
cd pweb-2026-kelompok-06

# 2. Instal dependensi PHP dan JavaScript
composer install
npm install

# 3. Salin konfigurasi environment dan buat application key
cp .env.example .env
php artisan key:generate

# 4. Sesuaikan konfigurasi database (DB_DATABASE, DB_USERNAME, DB_PASSWORD)
#    serta konfigurasi MAIL_* di file .env

# 5. Jalankan migrasi tabel dan isi data awal (seeder)
php artisan migrate --seed

# 6. Buat symbolic link storage agar sampul dan file PDF dapat diakses publik
php artisan storage:link

# 7. Jalankan server pengembangan (buka 2 terminal terpisah)
npm run dev        # Terminal 1 (kompilasi aset Vite/Tailwind)
php artisan serve  # Terminal 2 (server aplikasi di http://127.0.0.1:8000)
```

---

## Akun Uji

Akun berikut tersedia secara otomatis setelah menjalankan `php artisan migrate --seed`:

| Peran | Email | Password |
| :--- | :--- | :--- |
| Pustakawan | `pm@batabutu.test` | `password` |
| Anggota | `anggota@batabutu.test` | `password` |

---

## Anggota Tim

| Nama | NIM | Peran |
| :--- | :--- | :--- |
| Dita Ayodya Al Mira | D121241008 | Project Manager (PM) & Dokumentasi / DevOps |
| Andi Rosiqah S. | D121241030 | Backend Developer 1 |
| Annisa Latifa Alquraini | D121241038 | Backend Developer 2 |
| Aulia Dwinastasha Lubis | D121241050 | Frontend / UI Developer 1 |
| Andi Nurul Aliyah Haris | D121241080 | Frontend / UI Developer 2 |
| Siti Nurauliya | D121241003 | Database & QA Engineer |

---

## Tautan
- **Video Demo:** [https://drive.google.com/drive/folders/18EKwsA3w02FH2T5dtE3VmB3FTx8pqE3e?usp=sharing]
