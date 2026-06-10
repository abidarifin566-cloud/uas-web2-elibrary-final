# E-Library — Sistem Manajemen Perpustakaan Digital

Aplikasi web **CodeIgniter 3** (MVC) untuk mengelola katalog buku, anggota, sirkulasi peminjaman, dan denda.

## Persyaratan

- PHP 8.x (disarankan 8.2+)
- MySQL / MariaDB
- Apache (XAMPP) dengan `mod_rewrite`
- [Composer](https://getcomposer.org/)

## Instalasi

1. Clone repository ke folder web server, misalnya:
   ```
   c:\xampp\htdocs\webpro2\webpro2
   ```

2. Import database:
   ```bash
   mysql -u root -p < elibrary.sql
   ```
   Atau import `elibrary.sql` lewat phpMyAdmin ke database `elibrary`.

3. Sesuaikan koneksi database di `application/config/database.php` jika perlu (default: `root` tanpa password, DB `elibrary`).

4. Install dependensi PHP:
   ```bash
   composer install
   ```
   Paket utama: **Dompdf**, **TCPDF**, **PhpSpreadsheet**.

5. Pastikan folder dapat ditulis:
   - `ci_sessions/`
   - `application/logs/`
   - `uploads/covers/` dan `uploads/thumbs/`

6. Akses aplikasi:
   ```
   http://localhost/webpro2/webpro2/
   ```

## Akun demo (setelah import `elibrary.sql`)

| Role    | Username | Password   |
|---------|----------|------------|
| Admin   | admin    | password   |
| Anggota | siswa    | password   |

*(Hash di `elibrary.sql` menggunakan bcrypt untuk kata sandi `password`.)*

## Fitur utama

- Login session (role **admin** & **anggota**)
- Katalog buku + pencarian
- Peminjaman & pengembalian (+ denda keterlambatan)
- Upload cover buku dengan resize (library Upload + Image_lib CI)
- Laporan **PDF** (TCPDF / Dompdf) dan **Excel** (PhpSpreadsheet)
- REST API JSON (`/api/buku`, `/api/katalog`, dll. — lihat menu API Docs setelah login)
- Database transaction pada proses peminjaman & pendaftaran anggota

## Struktur penting

```
application/
  controllers/   # Logika request
  models/        # Akses database
  views/         # Tampilan + layouts/
  libraries/     # Pdf_gen (Dompdf)
system/          # Core CodeIgniter 3
vendor/          # Composer (PDF, Excel)
elibrary.sql     # Skema & data awal
```

## Laporan PDF

- **TCPDF:** `laporan/pdf_peminjaman`, `laporan/pdf_denda`
- **Dompdf (custom library Pdf_gen):** `laporan/pdf_peminjaman_gen`, `laporan/pdf_denda_gen`

Keduanya membutuhkan `composer install` agar library tersedia.

## Lisensi & pengumpulan

Proyek tugas Web Programming — upload ke GitHub anggota kelompok sesuai instruksi dosen.
