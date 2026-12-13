# INVENTARIS — Sistem Informasi Manajemen Inventaris Laboratorium Komputer Berbasis Web

INVENTARIS membantu pencatatan aset laboratorium komputer, pengelompokan kategori, pemantauan stok, dan pencatatan mutasi. Proyek menggunakan HTML5, CSS3 native, PHP native dengan PDO, dan MySQL/MariaDB. Semua akun terdaftar menggunakan ruang inventaris bersama.

## Fitur

- Register, login, dan logout menggunakan session serta `password_hash()` / `password_verify()`.
- CRUD kategori dan aset dengan relasi foreign key.
- Prefix kategori tiga huruf yang unik dan kode aset otomatis, misalnya `KOM001`.
- Kode aset tetap saat aset diedit; counter tersimpan di database sehingga nomor tidak digunakan ulang setelah aset dihapus.
- Pencarian berdasarkan kode atau nama aset serta filter kategori.
- Unggah foto JPG, PNG, atau WEBP maksimal 2 MB dengan validasi ekstensi, MIME, dan gambar.
- Mutasi stok masuk/keluar dalam transaksi; stok keluar tidak dapat melebihi stok tersedia.
- Status stok: Tersedia (> 5), Menipis (1–5), dan Habis (0).
- Dashboard menampilkan jumlah aset, unit, kategori, stok menipis/habis, dan mutasi terbaru.
- Prepared statements, escaping HTML, dan proteksi CSRF.

## Instalasi baru di XAMPP

1. Salin folder proyek ke `C:\xampp\htdocs\inventaris`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka phpMyAdmin dan import `database.sql`. Satu file ini membuat database, seluruh tabel dan relasi, serta akun demo, kategori, dan contoh aset.
4. Buka `http://localhost/inventaris/`.
5. Akun demo: username `admin`, password `Admin123!`. Gunakan hanya untuk demo lokal.

## Memperbarui database lama

1. Di phpMyAdmin, pilih database `inventaris_web`, lalu pilih **Export** → **Quick** → format **SQL** → **Go**. Pastikan file backup tersimpan.
2. Setelah backup tersedia, pilih database `inventaris_web` dan import `database.sql`.
3. Script menambahkan kolom dan counter kode barang yang belum ada serta memberi kode pada barang lama. ID, akun, foto, stok, relasi, dan riwayat mutasi yang ada tetap dipertahankan. Data demo hanya dimasukkan saat instalasi baru.
4. Muat ulang aplikasi. Jangan jalankan pembaruan sebelum membuat backup.

## Pengujian

Sintaks seluruh file PHP diperiksa menggunakan `php -l`. Uji integrasi database dapat dilakukan setelah mengimpor `database.sql` ke instalasi XAMPP.
