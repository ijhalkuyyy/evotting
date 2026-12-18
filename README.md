# Sistem E-Voting Pemilihan Ketua Organisasi

CodeIgniter 4 · PHP 8.1+ · MySQL/MariaDB · Bootstrap 5 · Chart.js

## Cara memasang

1. **Ekstrak** ZIP ini, lalu buka terminal di folder `evoting/`.
2. **Pasang dependensi** (membutuhkan Composer dan ekstensi PHP `intl`, `mbstring`, `mysqli`):
   ```bash
   composer install
   ```
3. **Siapkan database** — pilih salah satu:
   - Impor `database/db_evoting.sql` lewat phpMyAdmin / `mysql -u root -p < database/db_evoting.sql`
     (sudah termasuk akun admin dan baris pengaturan awal), **atau**
   - Buat database kosong `db_evoting`, impor SQL-nya, lalu jalankan seeder untuk data contoh:
     ```bash
     php spark db:seed AwalSeeder
     ```
4. **Cek `.env`**: sesuaikan `database.default.*` (username/password MySQL) dan `app.baseURL`.
   Zona waktu default `Asia/Jakarta` (ganti ke `Asia/Makassar` / `Asia/Jayapura` bila perlu).
5. **Jalankan**:
   ```bash
   php spark serve
   ```
   Buka http://localhost:8080

Pastikan `writable/` dan `public/uploads/kandidat/` dapat ditulis oleh web server.

## Akun awal

| Peran  | Username | Password     |
|--------|----------|--------------|
| Admin  | `admin`  | `admin123`   |
| Pemilih contoh (hanya dari seeder) | `2024001` – `2024005` | `pemilih123` |

**Ganti password admin sebelum dipakai sungguhan**: buat hash baru dengan `php -r "echo password_hash('PasswordBaru', PASSWORD_BCRYPT);"` lalu perbarui kolom `password` pada baris `admin` di tabel `users`.

## Alur singkat

1. Login sebagai admin → **Pengaturan**: isi jadwal, aktifkan sakelar.
2. **Kandidat**: tambah pasangan calon beserta foto. **Pemilih**: tambah DPT atau biarkan pemilih mendaftar sendiri.
3. Pemilih login → **Bilik suara** → pilih → konfirmasi.
4. Admin memantau di **Hasil suara** (grafik diperbarui otomatis tiap 10 detik).

## Struktur penting

```
app/Config/Routes.php, Filters.php     route + alias filter (auth, guest, role) + CSRF global
app/Filters/                           AuthFilter, GuestFilter, RoleFilter
app/Models/                            UserModel, KandidatModel, VoteModel, PengaturanModel
app/Controllers/                       Auth, Admin, Pemilih
app/Views/                             layouts, auth, admin, pemilih
app/Helpers/evoting_helper.php         helper tampilan (error form, tanggal, foto)
app/Database/Seeds/AwalSeeder.php      admin + contoh kandidat/pemilih
database/db_evoting.sql                skema database
public/assets/, public/uploads/        CSS/JS dan foto kandidat
```

## Catatan keamanan & perilaku

- Password di-hash bcrypt (`password_hash`) dan diverifikasi dengan `password_verify`; session diregenerasi saat login.
- CSRF aktif global; semua aksi yang mengubah data (termasuk logout dan hapus) memakai POST.
- Anti double vote berlapis: cek status di server, `SELECT ... FOR UPDATE` di dalam transaksi, dan `UNIQUE(user_id)` di tabel `votes`.
- Kandidat yang sudah punya suara tidak bisa dihapus. **Reset status pilih** menghapus suara lama pemilih tersebut.
- Folder `public/uploads/` memiliki `.htaccess` yang memblokir eksekusi file PHP (untuk Apache; di Nginx atur setara).
- Untuk produksi: set `CI_ENVIRONMENT = production`, gunakan HTTPS, dan arahkan document root ke folder `public/`.
- Tampilan memuat Bootstrap, Chart.js, DataTables, dan font dari CDN sehingga butuh koneksi internet.
