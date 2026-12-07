# Lab10Web - Praktikum 11: Autentikasi dan Manajemen Sesi PHP

Lanjutan base project Praktikum 10 (PHP OOP + framework modular) dengan fitur registrasi, login, logout, session, dan hak akses (role).

## Cara Menjalankan
1. Salin folder `Lab10Web` ke `htdocs` (XAMPP) / `www` (Laragon). Aktifkan `mod_rewrite`.
2. Import `database.sql` melalui phpMyAdmin (atau jalankan ALTER TABLE bila tabel `users` Praktikum 10 sudah ada).
3. Sesuaikan `config.php` (DB_*, `BASE_URL`) dan `RewriteBase` di `.htaccess` dengan nama folder.
4. Buka `http://localhost/Lab10Web/`.

## Struktur Direktori
```
Lab10Web/
├── .htaccess
├── config.php
├── index.php            (front controller + routing whitelist)
├── database.sql
├── class/  Database.php  Form.php  Auth.php [BARU]
├── module/
│   ├── artikel/  index tambah ubah hapus
│   ├── auth/     register login logout        [BARU]
│   ├── dashboard/ index                       [BARU]
│   ├── profil/   index                        [BARU]
│   └── admin/    kelola                       [BARU]
└── template/ header.php sidebar.php footer.php
```

## Skema Tabel `users`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, PK, AI | |
| nama | VARCHAR(100) | |
| email | VARCHAR(150) | UNIQUE |
| password_hash | VARCHAR(255) | hasil `password_hash()` |
| role | VARCHAR(20) | default `user` |

## Daftar Route
| Route | Akses |
|---|---|
| artikel/index | publik |
| artikel/tambah, artikel/ubah, artikel/hapus | wajib login |
| auth/register, auth/login | publik |
| auth/logout | publik (menghapus session) |
| dashboard/index, profil/index | wajib login |
| admin/kelola | wajib login + role `admin` (403 bila bukan) |
| route lain | 404 |

## Akun Uji
Tidak ada password asli di repository. Daftar lewat `auth/register`, lalu untuk akun admin jalankan:
```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
```

## Fitur Keamanan
- `password_hash()` / `password_verify()`, prepared statement, `htmlspecialchars()` (helper `e()`).
- `session_regenerate_id(true)` setelah login; cookie session `httponly` + `samesite`.
- Pemeriksaan akses di sisi server (router), bukan hanya menyembunyikan menu.
- Role selalu `user` pada registrasi publik.
- Hapus/ubah artikel memakai POST + token CSRF.
- Pesan login gagal bersifat umum.

## Skenario Pengujian
| No | Skenario | Hasil |
|---|---|---|
| 1 | Akses /auth/register | Form tampil |
| 2 | Data kosong/email tidak valid | Ditolak server |
| 3 | Password < 8 karakter | Ditolak |
| 4 | Email sudah dipakai | "Email sudah terdaftar." |
| 5 | Registrasi valid | Tersimpan, password berupa hash |
| 6 | Login password salah | Pesan umum |
| 7 | Login benar | Masuk dashboard |
| 8 | Dashboard tanpa login | Redirect ke login |
| 9 | Refresh dashboard | Tetap login |
| 10 | Logout lalu akses dashboard | Ditolak |
| 11 | Route tak terdaftar | 404 |
| 12 | User biasa buka admin/kelola | 403 |

## Kendala & Solusi (isi dengan pengalaman sendiri)
1. *Headers already sent* → `session_start()` dipindah ke baris pertama `index.php`.
2. *404 route auth* → periksa `RewriteBase` dan `mod_rewrite`.
