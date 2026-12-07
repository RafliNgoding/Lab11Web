# Praktikum 11: Autentikasi dan Manajemen Sesi PHP - Pemrograman Web

Repository ini dibuat untuk memenuhi tugas **Praktikum 11 Pemrograman Web** di **Universitas Pelita Bangsa**.

## Identitas Mahasiswa

| Keterangan      | Data                 |
| --------------- | -------------------- |
| **Nama**        | Rafli Putra Sudrajat |
| **Kelas**       | I251B                |
| **NIM**         | 312510326            |
| **Mata Kuliah** | Pemrograman Web      |

---

## 1. Struktur File

Struktur file pada praktikum ini adalah sebagai berikut. Praktikum 11 melanjutkan project Praktikum 10 (PHP OOP dan Framework Modular), sehingga seluruh struktur lama dipertahankan dan hanya ditambah file yang bertanda `[BARU]`.

```text
Lab11Web/
├── .htaccess
├── config.php
├── index.php
├── database.sql
├── README.md
├── assets/
│   └── css/style.css
├── class/
│   ├── Database.php        (+ findUserByEmail, registerUser)
│   ├── Form.php
│   └── Auth.php            [BARU]
├── helpers/
│   └── functions.php
├── module/
│   ├── artikel/
│   ├── user/
│   ├── home/
│   ├── profil/
│   ├── kontak/
│   ├── auth/               [BARU]
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   ├── dashboard/          [BARU]
│   │   └── index.php
│   └── admin/              [BARU]
│       └── kelola.php
└── template/
    ├── header.php
    ├── sidebar.php
    ├── footer.php
    ├── 403.php             [BARU]
    └── 404.php
```

## screenshots/Struktur.png

## 2. Persiapan Database

Menambahkan kolom `password_hash` dan `role` pada tabel `users` dari Praktikum 10:

- `password_hash` menyimpan hasil `password_hash()`, bukan password asli
- `role` menentukan hak akses pengguna (`user` atau `admin`)
- `email` bersifat `UNIQUE` sehingga tidak ada email ganda

---

screenshots/alter table.png

screenshots/Desc users.png

## 3. Memperluas Class Database

Menambahkan dua method pada `class/Database.php` menggunakan prepared statement (tanda `?`) agar aman dari SQL injection:

- `findUserByEmail()` untuk mencari akun berdasarkan email
- `registerUser()` untuk menyimpan akun baru dengan role dikunci `user`

---

screenshots/database.png

## 4. Membuat Class Auth

Membuat file `class/Auth.php` untuk memusatkan pemeriksaan status login dan role, dengan method:

- `check()` dan `user()` untuk status login dan data pengguna dari session
- `login()` untuk membuat session (memanggil `session_regenerate_id(true)`)
- `logout()` untuk menghapus session dan cookie
- `requireLogin()` dan `requireRole()` untuk membatasi akses route

---

screenshots/Auth.png

## 5. Memperbarui Front Controller dan Routing

Pada `index.php`, `session_start()` diletakkan paling awal, `Auth.php` dimuat, dan route baru didaftarkan ke whitelist. Route dibagi menjadi dua kelompok:

- `$protectedRoutes` untuk halaman yang wajib login
- `$adminRoutes` untuk halaman khusus role `admin`

Pemeriksaan akses dilakukan di sisi server, bukan hanya dengan menyembunyikan menu.

---

## 6. Membuat Modul Registrasi

Membuat `module/auth/register.php` yang menerima nama, email, password, dan konfirmasi password. Alurnya:

- Validasi di server (nama wajib, email valid, password minimal 8 karakter, konfirmasi sama)
- Cek email sudah terdaftar atau belum
- Password di-hash dengan `password_hash()` sebelum disimpan

---

screenshots/01-registrasi.png

screenshots/02-registrasi-berhasil.png

## 7. Membuat Modul Login

Membuat `module/auth/login.php` yang mengambil pengguna berdasarkan email lalu memeriksa password dengan `password_verify()`. Jika benar, session dibuat dan pengguna diarahkan ke dashboard. Pesan gagal dibuat umum agar tidak membocorkan apakah suatu email terdaftar.

---

screenshots/03-login-gagal.png

## 8. Membuat Dashboard

Membuat `module/dashboard/index.php` yang hanya dapat dibuka setelah login. Halaman menampilkan nama, email, dan role dari session menggunakan `e()` (`htmlspecialchars`) agar aman dari XSS.

---

screenshots/04-dashboard.png

screenshots/07-akses-tanpa-login.png

## 9. Membuat Logout

Membuat `module/auth/logout.php` yang memanggil `Auth::logout()` untuk:

- Mengosongkan `$_SESSION`
- Menghapus cookie session
- Memanggil `session_destroy()`

Setelah logout, mengakses dashboard akan ditolak dan dialihkan ke halaman login.

---

screenshots/06-logout.png

## 10. Menyesuaikan Navigasi Template

Mengubah `template/sidebar.php` agar menu sesuai status login:

- Belum login: menu **Login** dan **Registrasi**
- Sudah login: menu **Dashboard**, **Data User**, dan **Logout**
- Role admin: ditambah menu **Kelola (Admin)**

Menyembunyikan menu bukan pengganti pemeriksaan akses di router.

---

screenshots/Sidebar.png

## 11. Hak Akses Berdasarkan Role

Route `user/tambah`, `user/ubah`, `user/hapus`, dan `admin/kelola` hanya dapat dibuka oleh role `admin`. Pengguna biasa mendapat respons **403**. Role admin tidak dapat dipilih di form registrasi; akun admin diatur melalui database.

---

screenshots/05-role-user-ditolak-403.png

screenshots/08-admin-kelola.png

## 12. Pengujian

Skenario pengujian yang dijalankan (seluruhnya berhasil):

- Akses `/auth/register` menampilkan form registrasi
- Registrasi data kosong atau email tidak valid ditolak
- Password kurang dari 8 karakter ditolak
- Email yang sudah digunakan menampilkan pesan email sudah terdaftar
- Registrasi valid menyimpan data dan password berupa hash
- Login dengan password salah ditolak dengan pesan umum
- Login benar membuat session dan membuka dashboard
- Akses dashboard tanpa login dialihkan ke halaman login
- Refresh dashboard tetap login
- Logout lalu akses dashboard ditolak
- Akses route tak terdaftar menampilkan 404
- Role `user` membuka route admin ditolak dengan 403

---

## 13. Kendala dan Solusi

1. **Login lama (satu akun admin di `config.php`) bentrok dengan sistem baru.**
   Praktikum 10 menyimpan `$_SESSION["user_login"]` dan membaca akun dari `config.php`.
   Solusinya, session diganti menjadi `$_SESSION["user"]` (id, nama, email, role), akun dibaca dari tabel `users`, dan fungsi lama `isLoggedIn()` diteruskan ke `Auth::check()` sehingga halaman artikel tetap berjalan.

2. **CRUD user error setelah kolom `password_hash NOT NULL` ditambahkan.**
   Method `insertUser()` hanya mengirim nama dan email.
   Solusinya, `insertUser()` diberi parameter hash dan role, dan form tambah/ubah user diberi field password dan role.

---

## 14. Kesimpulan

Dengan menambahkan class `Auth`, method pencarian dan registrasi pada `Database`, serta modul `auth` dan `dashboard`, aplikasi modular Praktikum 10 kini memiliki registrasi, login, logout, session, dan pembatasan akses berdasarkan status login dan role. Password disimpan sebagai hash, query memakai prepared statement, dan seluruh pemeriksaan akses dilakukan di sisi server.

---
