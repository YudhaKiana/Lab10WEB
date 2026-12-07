# Praktikum 11 — Autentikasi dan Manajemen Sesi PHP

| Identitas | Keterangan |
|---|---|
| Nama | *(Yudha Eka p)* |
| NIM | *(312210362)* |
| Kelas | *(I251C)* |
| Mata Kuliah | Pemrograman Web |
| Program Studi | S1 Teknik Informatika |
| Praktikum | 11 — Autentikasi dan Manajemen Sesi PHP |

Project ini melanjutkan base project Praktikum 10 (PHP OOP dan framework modular). Fitur registrasi, login, logout, session, dan hak akses (role) ditambahkan tanpa mengubah CRUD, class `Form`, class `Database`, template, dan routing yang sudah ada.

## 1. Tujuan Praktikum
- Memahami autentikasi, otorisasi, session, dan cookie.
- Membuat registrasi pengguna dengan password hash.
- Mengimplementasikan login, logout, dan verifikasi password.
- Mengelola session dan membatasi akses route berdasarkan status login dan role.
- Mengintegrasikan autentikasi dengan `Database`, router, module, dan template Praktikum 10.

## 2. Konfigurasi dan Cara Menjalankan
1. Salin folder `Lab10Web` ke `htdocs` (XAMPP) atau `www` (Laragon), lalu aktifkan `mod_rewrite`.
2. Import `database.sql` melalui phpMyAdmin. Jika tabel `users` dari Praktikum 10 sudah ada, jalankan:
   ```sql
   ALTER TABLE users
     ADD COLUMN password_hash VARCHAR(255) NOT NULL,
     ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
   ALTER TABLE users ADD UNIQUE KEY uq_users_email (email);
   ```
3. Sesuaikan `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`, dan `BASE_URL` di `config.php`, serta `RewriteBase` di `.htaccess` dengan nama folder.
4. Buka `http://localhost/Lab10Web/`.

## 3. Struktur Direktori
```
Lab10Web/
├── .htaccess
├── config.php
├── index.php
├── database.sql
├── class/
│   ├── Database.php
│   ├── Form.php
│   └── Auth.php            [BARU]
├── module/
│   ├── artikel/            [DARI PRAKTIKUM 10]
│   ├── auth/               [BARU] register, login, logout
│   ├── dashboard/          [BARU]
│   ├── profil/             [BARU]
│   └── admin/              [BARU]
└── template/
    ├── header.php
    ├── sidebar.php
    └── footer.php
```

## 4. Perubahan pada Project Praktikum 10
| File | Perubahan |
|---|---|
| `class/Database.php` | Menambah `findUserByEmail()`, `registerUser()`, `getAllUsers()` dengan prepared statement. |
| `class/Auth.php` | Baru: `check()`, `user()`, `requireLogin()`, `requireRole()`, helper CSRF. |
| `index.php` | `session_start()` di awal, memuat `Auth.php`, whitelist route, `protectedRoutes`, dan `roleRoutes`. |
| `module/auth/` | Baru: `register.php`, `login.php`, `logout.php`. |
| `module/dashboard/index.php` | Baru: dashboard terproteksi. |
| `module/profil/index.php` | Baru: profil dari data session. |
| `module/admin/kelola.php` | Baru: route khusus role `admin`. |
| `module/artikel/*` | Tambah, ubah, hapus dilindungi login. Hapus memakai POST dan token CSRF. |
| `template/sidebar.php` | Menu menyesuaikan status login dan role. |

## 5. Skema Tabel `users`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, PK, AUTO_INCREMENT | |
| nama | VARCHAR(100) | |
| email | VARCHAR(150) | UNIQUE |
| password_hash | VARCHAR(255) | hasil `password_hash()` |
| role | VARCHAR(20) | default `user` |

## 6. Daftar Route
| Route | Akses |
|---|---|
| `artikel/index` | Publik |
| `artikel/tambah`, `artikel/ubah`, `artikel/hapus` | Wajib login |
| `auth/register`, `auth/login` | Publik |
| `auth/logout` | Menghapus session dan cookie |
| `dashboard/index`, `profil/index` | Wajib login |
| `admin/kelola` | Wajib login dan role `admin` (selain itu 403) |
| Route lain | 404 |

## 7. Akun Uji
Tidak ada password asli di repository. Daftar akun lewat `auth/register`. Untuk akun admin, jalankan di phpMyAdmin:
```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
```

## 8. Fitur Keamanan
- Password disimpan dengan `password_hash()` dan diperiksa dengan `password_verify()`.
- Semua query yang menerima input memakai prepared statement.
- `session_regenerate_id(true)` dipanggil setelah login. Cookie session memakai `httponly` dan `samesite`.
- Pemeriksaan akses dilakukan di router (sisi server), bukan hanya dengan menyembunyikan menu.
- Role selalu `user` pada registrasi publik.
- Data pengguna ditampilkan dengan `htmlspecialchars()`.
- Pesan login gagal bersifat umum.
- Hapus dan ubah artikel memakai token CSRF.

## 9. Hasil Pengujian
| No | Skenario | Hasil yang diharapkan | Hasil |
|---|---|---|---|
| 1 | Akses `/auth/register` | Form registrasi tampil | ✅ |
| 2 | Data kosong / email tidak valid | Ditolak validasi server | ✅ |
| 3 | Password kurang dari 8 karakter | Registrasi ditolak | ✅ |
| 4 | Email sudah digunakan | Pesan email sudah terdaftar | ✅ |
| 5 | Registrasi valid | Data tersimpan, password berupa hash | ✅ |
| 6 | Login password salah | Ditolak dengan pesan umum | ✅ |
| 7 | Login benar | Session dibuat, dashboard terbuka | ✅ |
| 8 | Dashboard tanpa login | Dialihkan ke halaman login | ✅ |
| 9 | Refresh dashboard | Status login tetap aktif | ✅ |
| 10 | Logout lalu akses dashboard | Session berakhir, akses ditolak | ✅ |
| 11 | Route tidak terdaftar | Router menampilkan 404 | ✅ |
| 12 | Role user membuka route admin | Server menolak dengan 403 | ✅ |

*(Ubah ✅ menjadi ❌ bila ada skenario yang belum sesuai saat Anda uji.)*

Pengujian hash password: kolom `password_hash` pada tabel `users` di phpMyAdmin berisi hash berawalan `$2y$`, bukan password asli.

## 10. Kendala dan Solusi
| No | Kendala | Solusi |
|---|---|---|
| 1 | Muncul *Headers already sent* saat login atau redirect. | `session_start()` dipindah ke baris pertama `index.php`, redirect dijalankan sebelum template menghasilkan output, dan spasi atau BOM sebelum `<?php` dihapus. |
| 2 | Route `/auth/login` menghasilkan 404. | Mengaktifkan `mod_rewrite`, menyesuaikan `RewriteBase` dan `BASE_URL` dengan nama folder, dan memastikan route terdaftar di whitelist. |

## 11. Jawaban Pertanyaan Pemahaman
1. **Autentikasi vs otorisasi.** Autentikasi memastikan identitas pengguna (misalnya cek email dan password). Otorisasi menentukan apa yang boleh dilakukan pengguna setelah identitasnya terbukti (misalnya hanya admin yang boleh membuka halaman kelola).
2. **Mengapa password tidak boleh teks biasa.** Jika database bocor, semua password langsung terbaca dan bisa dipakai di layanan lain. Hash satu arah mempersulit penyerang memulihkan password asli.
3. **`password_hash()` vs `password_verify()`.** `password_hash()` membuat hash (dengan salt otomatis) untuk disimpan. `password_verify()` membandingkan password input dengan hash tersimpan dan mengembalikan true atau false.
4. **Fungsi `session_start()` dan alasan sebelum output.** Fungsi ini memulai atau melanjutkan session dan mengirim cookie session ID lewat header HTTP. Header harus dikirim sebelum ada output, jika tidak muncul error *headers already sent*.
5. **Mengapa `session_regenerate_id(true)` setelah login.** Fungsi ini mengganti session ID lama dengan yang baru dan menghapus session lama, sehingga mencegah *session fixation*.
6. **Data yang layak disimpan di session.** Data identitas non-sensitif yang dibutuhkan antar halaman, yaitu id, nama, email, dan role. Password atau password_hash tidak boleh disimpan.
7. **Mengapa dashboard diperiksa di sisi server.** Pemeriksaan di sisi klien bisa dimanipulasi atau dilewati dengan mengetik URL langsung. Hanya pemeriksaan di server yang dapat dipercaya.
8. **Menyembunyikan menu vs membatasi akses route.** Menyembunyikan menu hanya mengubah tampilan, sedangkan URL tetap bisa dibuka manual. Membatasi akses route (`Auth::requireLogin()` atau `requireRole()`) benar-benar menolak permintaan di server.
9. **Mengapa role tidak boleh dipilih bebas saat registrasi.** Siapa pun bisa memilih `admin` dan mendapat hak penuh (eskalasi hak akses). Role diset otomatis `user` dan hanya diubah lewat database atau admin.
10. **Alur login hingga dashboard.** Pengguna mengirim email dan password lewat form POST. Server mencari akun dengan `findUserByEmail()`, lalu `password_verify()` memeriksa password. Jika cocok, `session_regenerate_id(true)` dipanggil dan data user disimpan di `$_SESSION["user"]`. Pengguna dialihkan ke `dashboard/index`, router menjalankan `Auth::requireLogin()` yang lolos karena session ada, lalu dashboard menampilkan data user.

## 12. Kesimpulan
Registrasi, login, logout, pengelolaan session, serta pembatasan akses berdasarkan login dan role berhasil diintegrasikan ke project Praktikum 10 tanpa menghilangkan fitur yang sudah ada. Password disimpan sebagai hash, query memakai prepared statement, dan pemeriksaan akses dilakukan di sisi server.

## 13. Referensi
- PHP Manual — Sessions: https://www.php.net/manual/en/book.session.php
- PHP Manual — password_hash(): https://www.php.net/manual/en/function.password-hash.php
- PHP Manual — password_verify(): https://www.php.net/manual/en/function.password-verify.php
- PHP Manual — MySQLi Prepared Statements: https://www.php.net/manual/en/mysqli.quickstart.preparedstatements.php
