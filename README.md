# Praktikum 10 – PHP OOP dan Modular

## Deskripsi Project

Project ini merupakan hasil Praktikum 10 Pemrograman Web yang menerapkan konsep Object Oriented Programming (OOP), Class Library, koneksi database MySQL, dan struktur aplikasi modular menggunakan PHP.

Project ini memiliki fitur CRUD (Create, Read, Update, Delete) untuk mengelola data artikel melalui aplikasi berbasis web.

## Teknologi yang Digunakan

- PHP
- MySQL
- HTML
- XAMPP
- Visual Studio Code
- Git dan GitHub

## Struktur Folder

```text
lab10_php_oop/
│
├── class/
│   ├── Database.php
│   └── Form.php
│
├── module/
│   └── artikel/
│       ├── index.php
│       ├── tambah.php
│       ├── ubah.php
│       └── hapus.php
│
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
├── screenshots/
│   ├── daftar-artikel.png
│   ├── tambah-artikel.png
│   ├── ubah-artikel.png
│   ├── hapus-artikel.png
│   ├── routing-404.png
│   └── koneksi-database.png
│
├── .htaccess
├── config.php
├── db_test.php
├── form_input.php
├── index.php
├── mahasiswa.php
├── mobil.php
├── simpan.php
├── tambah_user.php
├── user_test.php
└── README.md
```

## Konfigurasi Database

Database yang digunakan dalam project ini adalah MySQL dengan nama `latihan_oop`.

### Struktur Tabel Artikel

| Nama Kolom | Tipe Data | Keterangan |
|---|---|---|
| id | INT | Primary Key, Auto Increment |
| judul | VARCHAR(200) | Judul artikel |
| isi | TEXT | Isi artikel |
| created_at | TIMESTAMP | Tanggal pembuatan |

### SQL Database

```sql
CREATE DATABASE IF NOT EXISTS latihan_oop;

USE latihan_oop;

CREATE TABLE artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Konfigurasi Koneksi

Pengaturan koneksi database terdapat pada file `config.php`.

```php
<?php

$config = [
    "host" => "localhost",
    "username" => "root",
    "password" => "",
    "db_name" => "latihan_oop"
];

?>
```

## Fitur Aplikasi

### 1. Create (Tambah Artikel)
Digunakan untuk menambahkan artikel baru ke dalam database melalui form input.

### 2. Read (Daftar Artikel)
Digunakan untuk menampilkan seluruh data artikel yang tersimpan di database.

### 3. Update (Ubah Artikel)
Digunakan untuk memperbarui judul dan isi artikel berdasarkan ID.

### 4. Delete (Hapus Artikel)
Digunakan untuk menghapus artikel berdasarkan ID dengan konfirmasi penghapusan.

## Routing Aplikasi

Aplikasi menggunakan sistem routing dengan bantuan file `.htaccess`.

| URL | Fungsi |
|---|---|
| `/artikel/index` | Menampilkan daftar artikel |
| `/artikel/tambah` | Menambahkan artikel |
| `/artikel/ubah?id=1` | Mengubah artikel |
| `/artikel/hapus?id=1` | Menghapus artikel |
| `/admin/rahasia` | Pengujian halaman 404 |

## Dokumentasi Screenshots

### 1. Class Mobil
Menampilkan source code penerapan class dan object pada PHP.

![Class Mobil](screenshots/01-class-mobil.png)

### 2. Hasil Program Mobil
Menampilkan hasil eksekusi program class Mobil.

![Hasil Mobil](screenshots/02-hasil-mobil.png)

### 3. Class Form
Menampilkan source code class Form sebagai class library.

![Class Form](screenshots/03-class-form.png)

### 4. Form Input Mahasiswa
Menampilkan hasil implementasi form input menggunakan class Form.

![Form Input Mahasiswa](screenshots/04-form-input-mahasiswa.png)

### 5. Koneksi Database
Menampilkan hasil pengujian koneksi PHP dengan database MySQL.

![Koneksi Database](screenshots/05-koneksi-database.png)

### 6. Database phpMyAdmin
Menampilkan database dan tabel yang digunakan dalam aplikasi.

![Database phpMyAdmin](screenshots/06-database-phpmyadmin.png)

### 7. Struktur Direktori
Menampilkan struktur folder dan file project Praktikum 10.

![Struktur Direktori](screenshots/07-struktur-direktori.png)

### 8. Tampilan Template
Menampilkan implementasi template header, sidebar, konten, dan footer.

![Tampilan Template](screenshots/08-tampilan-template.png)

### 9. Pengujian Routing
Menampilkan hasil routing halaman dan pengujian error 404.

![Routing 404](screenshots/09-routing-404.png)

### 10. Pengujian CRUD
Menampilkan hasil pengujian fitur Create, Read, Update, dan Delete artikel.

![Pengujian CRUD](screenshots/10-pengujian-crud.png)

## Pertanyaan Pemahaman

### 1. Jelaskan perbedaan class dan object dengan contoh.

Class merupakan cetak biru atau rancangan untuk membuat object. Sedangkan object adalah hasil dari class yang sudah dibuat. Contohnya, Mobil merupakan class, sedangkan mobilA dan mobilB merupakan object yang dibuat dari class Mobil.

### 2. Apa fungsi constructor dan kapan `__construct()` dijalankan?

Constructor berfungsi untuk memberikan nilai awal pada property object. Method `__construct()` akan dijalankan secara otomatis ketika sebuah object dibuat menggunakan keyword `new`.

### 3. Jelaskan perbedaan public, private, dan protected.

- **Public:** Dapat diakses dari luar maupun dalam class.
- **Private:** Hanya dapat diakses dari class itu sendiri.
- **Protected:** Dapat diakses dari class itu sendiri dan class turunannya.

### 4. Apa fungsi `$this` di dalam method class?

`$this` digunakan untuk mengakses property dan method milik object yang sedang digunakan. Contohnya, `$this->warna` digunakan untuk mengakses property warna pada object tersebut.

### 5. Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?

Karena class library berisi kumpulan definisi class, property, dan method yang digunakan kembali oleh program lain. Class tersebut perlu dipanggil dan dibuat object-nya terlebih dahulu agar method di dalamnya dapat dijalankan.

### 6. Jelaskan alur penggunaan class Form dari membuat object hingga menampilkan form.

Pertama, memanggil file Form.php menggunakan `require_once`. Selanjutnya membuat object menggunakan keyword `new Form()`, menambahkan field menggunakan method `addField()`, kemudian memanggil method `displayForm()` untuk menampilkan form pada halaman browser.

### 7. Apa tanggung jawab class Database?

Class Database bertanggung jawab mengelola koneksi ke database serta menjalankan operasi pengolahan data seperti menampilkan, menambahkan, mengubah, dan menghapus data.

### 8. Mengapa konfigurasi koneksi dipisahkan dari class Database?

Agar pengaturan koneksi database lebih terorganisir dan mudah diubah tanpa harus mengedit kode utama class Database. Selain itu, konfigurasi dapat digunakan kembali oleh bagian aplikasi lainnya.

### 9. Apa perbedaan module dan template?

Module berisi halaman atau fitur aplikasi, seperti daftar artikel, tambah artikel, ubah artikel, dan hapus artikel. Sedangkan template berisi bagian tampilan yang digunakan bersama, seperti header, sidebar, dan footer.

### 10. Apa fungsi index.php sebagai front controller?

`index.php` berfungsi sebagai gerbang utama aplikasi yang menerima request pengguna, membaca URL, menentukan route, dan memanggil halaman modul yang sesuai.

### 11. Bagaimana .htaccess meneruskan URL ke index.php?

File `.htaccess` menggunakan aturan URL rewrite dari Apache untuk meneruskan permintaan URL ke `index.php`, sehingga pengguna tidak perlu menuliskan nama file index.php secara langsung pada URL.

### 12. Mengapa router perlu whitelist route?

Whitelist route digunakan untuk membatasi halaman yang boleh diakses melalui aplikasi. Dengan demikian, hanya route yang sudah terdaftar yang dapat dijalankan, sedangkan route yang tidak tersedia akan menghasilkan halaman 404.

### 13. Apa risiko SQL injection dan bagaimana prepared statement membantu menguranginya?

SQL injection merupakan serangan yang memanfaatkan input pengguna untuk memanipulasi perintah SQL. Prepared statement membantu mengurangi risiko tersebut dengan memisahkan perintah SQL dari nilai input sehingga input diproses sebagai data, bukan sebagai perintah SQL.

### 14. Jelaskan alur request browser hingga konten modul ditampilkan.

Ketika pengguna membuka URL melalui browser, request diterima oleh Apache. Selanjutnya aturan `.htaccess` meneruskan request ke `index.php`. Router membaca URL dan memeriksa whitelist route. Jika route valid, aplikasi memuat template dan konten modul yang sesuai. Jika route tidak valid, aplikasi menampilkan halaman 404.

## Kesimpulan

Berdasarkan Praktikum 10 yang telah dikerjakan, dapat disimpulkan bahwa PHP OOP membantu membuat program lebih terstruktur dengan menggunakan konsep class dan object. Praktikum ini juga memberikan pemahaman mengenai penggunaan class library, pengelolaan form, koneksi database, serta penerapan CRUD.

Selain itu, penggunaan struktur modular, template, dan routing membuat aplikasi lebih mudah dikelola dan dikembangkan. Melalui praktikum ini, saya dapat memahami bagaimana menggabungkan konsep PHP OOP dengan database MySQL untuk membangun aplikasi web sederhana yang memiliki fitur tambah, tampil, ubah, dan hapus data artikel.

---

# Praktikum 11 – Autentikasi dan Manajemen Sesi PHP

## Deskripsi Praktikum

Praktikum 11 merupakan pengembangan dari project Praktikum 10 dengan menambahkan fitur autentikasi dan manajemen sesi menggunakan PHP. Fitur ini memungkinkan pengguna melakukan registrasi, login, logout, serta membatasi akses halaman berdasarkan status login dan role pengguna.

Project tetap menggunakan struktur modular dan konsep OOP yang telah dibuat pada Praktikum 10.

## Teknologi yang Digunakan

- PHP
- MySQL
- HTML
- XAMPP
- Visual Studio Code
- phpMyAdmin
- Git dan GitHub

## Struktur Folder Praktikum 11

Struktur folder mengalami penambahan beberapa file dan folder untuk mendukung fitur autentikasi.

```text
lab10_php_oop/
├── class/
│   ├── Database.php
│   ├── Form.php
│   └── Auth.php
│
├── module/
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   └── hapus.php
│   │
│   ├── auth/
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   │
│   ├── dashboard/
│   │   └── index.php
│   │
│   ├── admin/
│   │   └── kelola.php
│   │
│   └── profile/
│       └── index.php
│
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
├── screenshots/
├── .htaccess
├── config.php
├── index.php
└── README.md
```

## Konfigurasi Database

Database yang digunakan adalah `latihan_oop`.

Pada Praktikum 11, tabel `users` dikembangkan untuk menyimpan informasi akun pengguna.

### Struktur Tabel Users

| Nama Kolom | Tipe Data | Keterangan |
|---|---|---|
| id | INT | Primary Key, Auto Increment |
| nama | VARCHAR | Nama pengguna |
| email | VARCHAR | Email pengguna |
| password_hash | VARCHAR(255) | Password yang telah di-hash |
| role | VARCHAR(20) | Hak akses pengguna |

Role pengguna secara default adalah `user`. Role `admin` digunakan untuk pengujian hak akses halaman admin.

## Fitur Praktikum 11

### 1. Registrasi Pengguna

Pengguna dapat membuat akun baru dengan mengisi nama, email, password, dan konfirmasi password. Password disimpan dalam bentuk hash menggunakan `password_hash()`.

### 2. Login

Pengguna dapat masuk menggunakan email dan password yang telah didaftarkan. Sistem memeriksa password menggunakan `password_verify()`.

### 3. Session

Session digunakan untuk menyimpan informasi pengguna yang sedang login, seperti nama, email, dan role.

### 4. Dashboard

Dashboard merupakan halaman khusus pengguna yang sudah berhasil login. Halaman ini menampilkan informasi pengguna.

### 5. Logout

Logout digunakan untuk mengakhiri sesi pengguna sehingga halaman yang dilindungi tidak dapat diakses kembali tanpa login.

### 6. Hak Akses Berdasarkan Role

Aplikasi membedakan hak akses pengguna berdasarkan role.

- User hanya dapat mengakses halaman yang diperbolehkan untuk pengguna biasa.
- Admin dapat mengakses halaman khusus pengelolaan admin.
- Pengguna dengan role yang tidak sesuai akan mendapatkan pesan 403 Forbidden.

### 7. Halaman Profil

Halaman profil menampilkan nama, email, dan role pengguna yang diambil dari session.

## Latihan dan Tugas Pengembangan Praktikum 11

### 1. Integrasi dengan Project Praktikum 10

Fitur autentikasi diintegrasikan ke dalam project Praktikum 10 dengan tetap mempertahankan fitur CRUD artikel, class Form, class Database, template, dan sistem routing.

### 2. Menu Login dan Registrasi

Menu Login dan Registrasi ditampilkan ketika pengguna belum login. Setelah pengguna berhasil login, navigasi menampilkan menu Daftar Artikel, Tambah Artikel, Dashboard, Profil, dan Logout.

### 3. Pembatasan Akses Halaman

Halaman tambah, ubah, dan hapus artikel dilindungi menggunakan autentikasi. Pengguna harus login terlebih dahulu untuk mengakses halaman tersebut.

### 4. Halaman Profil Pengguna

Halaman profil dibuat untuk menampilkan informasi pengguna berupa nama, email, dan role yang diambil dari session.

### 5. Aturan Role Admin

Ditambahkan halaman khusus admin melalui route `/admin/kelola`. Sistem menggunakan `Auth::requireRole("admin")` untuk membatasi akses berdasarkan role pengguna.

Pengujian dilakukan dengan hasil:
- Role user mendapatkan pesan 403 Forbidden.
- Role admin berhasil membuka halaman Kelola Admin.

### 6. Pembatasan Role pada Registrasi Publik

Registrasi publik tidak menyediakan pilihan role admin. Setiap pengguna yang mendaftar secara otomatis mendapatkan role `user`.

### 7. Pembaruan Dokumentasi README

README diperbarui dengan menambahkan struktur direktori Praktikum 11, skema tabel users, daftar route, fitur autentikasi, hasil pengujian, dokumentasi screenshot, serta kendala dan solusi selama praktikum.

## 15. Pertanyaan Pemahaman Praktikum 11

### 1. Apa perbedaan autentikasi dan otorisasi?

Autentikasi adalah proses untuk memastikan identitas pengguna melalui pemeriksaan email dan password. Sedangkan otorisasi adalah proses menentukan hak akses pengguna terhadap halaman atau fitur tertentu berdasarkan role yang dimiliki.

### 2. Mengapa password tidak boleh disimpan sebagai teks biasa?

Password tidak boleh disimpan sebagai teks biasa karena dapat diketahui secara langsung apabila database diakses oleh pihak yang tidak berwenang. Oleh karena itu, password harus disimpan dalam bentuk hash menggunakan fungsi `password_hash()` agar lebih aman.

### 3. Apa perbedaan password_hash() dan password_verify()?

`password_hash()` digunakan untuk mengubah password menjadi bentuk hash sebelum disimpan ke database. Sedangkan `password_verify()` digunakan untuk memeriksa apakah password yang dimasukkan pengguna sesuai dengan hash yang tersimpan di database.

### 4. Apa fungsi session_start() dan mengapa dipanggil sebelum output?

`session_start()` berfungsi untuk memulai atau melanjutkan session PHP sehingga data pengguna dapat disimpan dan diakses selama sesi berlangsung. Fungsi ini harus dipanggil sebelum output HTML agar pengelolaan session dan header HTTP dapat berjalan dengan benar.

### 5. Mengapa session_regenerate_id(true) dipanggil setelah login?

`session_regenerate_id(true)` digunakan untuk membuat session ID baru setelah pengguna berhasil login dan menghapus session ID lama. Hal ini membantu mencegah serangan session fixation yang memanfaatkan session ID yang sudah diketahui pihak lain.

### 6. Data apa yang layak disimpan ke session?

Data yang layak disimpan ke session adalah informasi penting pengguna yang diperlukan selama login, seperti ID pengguna, nama, email, dan role. Password asli maupun password hash tidak boleh disimpan ke dalam session.

### 7. Mengapa route dashboard harus diperiksa di sisi server?

Route dashboard harus diperiksa di sisi server agar hanya pengguna yang sudah login yang dapat mengaksesnya. Pemeriksaan di sisi server lebih aman karena pengguna tidak dapat melewati pembatasan hanya dengan mengubah URL secara langsung.

### 8. Apa perbedaan menyembunyikan menu dan membatasi akses route?

Menyembunyikan menu hanya mengatur tampilan navigasi agar menu tertentu tidak terlihat oleh pengguna. Sedangkan membatasi akses route merupakan pemeriksaan keamanan di sisi server untuk mencegah pengguna membuka halaman yang tidak memiliki izin, meskipun mengetahui URL-nya.

### 9. Mengapa role tidak boleh dipilih bebas saat registrasi publik?

Role tidak boleh dipilih bebas karena pengguna dapat memilih role admin dan memperoleh hak akses yang seharusnya hanya diberikan kepada administrator. Oleh karena itu, registrasi publik secara otomatis menetapkan role pengguna sebagai `user`.

### 10. Jelaskan alur login hingga dashboard ditampilkan.

Alur login dimulai ketika pengguna memasukkan email dan password melalui form login. Sistem kemudian mencari data pengguna berdasarkan email di database. Setelah itu, password diperiksa menggunakan `password_verify()`. Jika sesuai, sistem membuat session yang berisi informasi pengguna dan mengarahkan pengguna ke dashboard. Jika tidak sesuai, sistem menampilkan pesan kesalahan login.

## Kesimpulan Pertanyaan Pemahaman

Berdasarkan pertanyaan pemahaman Praktikum 11, dapat disimpulkan bahwa autentikasi, otorisasi, password hashing, dan session merupakan bagian penting dalam menjaga keamanan aplikasi web. Penerapan pembatasan akses berdasarkan role juga membantu memastikan setiap pengguna hanya dapat mengakses halaman sesuai dengan hak aksesnya.

## Routing Praktikum 11

| URL | Fungsi |
|---|---|
| `/auth/register` | Registrasi pengguna |
| `/auth/login` | Login pengguna |
| `/auth/logout` | Logout pengguna |
| `/dashboard/index` | Dashboard pengguna |
| `/profile/index` | Profil pengguna |
| `/admin/kelola` | Halaman khusus admin |
| `/halaman/tidakada` | Pengujian route 404 |

Route artikel dari Praktikum 10 tetap dipertahankan.

## Pengujian Praktikum 11

Pengujian dilakukan untuk memastikan fitur autentikasi, session, dan hak akses berjalan dengan baik.

| No. | Pengujian | Hasil |
|---|---|---|
| 1 | Registrasi pengguna | Berhasil |
| 2 | Penyimpanan password dalam bentuk hash | Berhasil |
| 3 | Login dengan akun terdaftar | Berhasil |
| 4 | Login menggunakan password salah | Ditolak |
| 5 | Akses dashboard tanpa login | Dialihkan ke login |
| 6 | Logout pengguna | Berhasil |
| 7 | Akses halaman admin menggunakan role user | Ditolak dengan 403 |
| 8 | Akses halaman admin menggunakan role admin | Berhasil |
| 9 | Menampilkan halaman profil | Berhasil |
| 10 | Pengujian route tidak terdaftar | Menampilkan 404 |

## Dokumentasi Screenshots Praktikum 11

### 1. Struktur Direktori Praktikum 11

Menampilkan struktur folder dan file setelah penambahan fitur autentikasi.

![Struktur Direktori Praktikum 11](screenshots/11-01-struktur-direktori.png)

### 2. Form Registrasi

Menampilkan halaman registrasi pengguna.

![Form Registrasi](screenshots/11-02-registrasi.png)

### 3. Password Hash pada Database

Menampilkan password pengguna yang tersimpan dalam bentuk hash melalui phpMyAdmin.

![Password Hash](screenshots/11-03-password-hash.png)

### 4. Form Login

Menampilkan halaman login pengguna.

![Form Login](screenshots/11-04-login.png)

### 5. Dashboard Pengguna

Menampilkan halaman dashboard setelah pengguna berhasil login.

![Dashboard](screenshots/11-05-dashboard.png)

### 6. Pengujian Logout

Menampilkan proses logout pengguna.

![Logout](screenshots/11-06-logout.png)

### 7. Pengujian Akses Tanpa Login

Menampilkan hasil pengalihan ke halaman login ketika pengguna belum login mencoba membuka halaman yang dilindungi.

![Akses Tanpa Login](screenshots/11-07-akses-tanpa-login.png)

### 8. Pengujian Role User (403)

Menampilkan pesan 403 ketika pengguna dengan role user mencoba membuka halaman admin.

![Role User 403](screenshots/11-08-role-user-403.png)

### 9. Pengujian Role Admin

Menampilkan halaman Kelola Admin yang berhasil dibuka menggunakan akun dengan role admin.

![Role Admin](screenshots/11-09-role-admin.png)

### 10. Halaman Profil

Menampilkan informasi nama, email, dan role pengguna.

![Halaman Profil](screenshots/11-10-halaman-profil.png)

### 11. Menu Profil

Menampilkan menu Profil pada navigasi aplikasi.

![Menu Profil](screenshots/11-11-menu-profil.png)

### 12. Pengujian Routing 404

Menampilkan pesan 404 ketika pengguna membuka route yang tidak terdaftar.

![Routing 404](screenshots/11-12-routing-404.png)

## Kendala dan Solusi

### 1. Kesalahan Sintaks pada Routing

**Kendala:** Terjadi parse error ketika menambahkan route `admin/kelola` ke dalam array `$routes`.

**Solusi:** Memperbaiki penulisan `__DIR__` dan menambahkan tanda koma pada akhir deklarasi route sebelumnya.

### 2. Pengujian Hak Akses Admin

**Kendala:** Akun dengan role `user` tidak dapat membuka halaman admin.

**Solusi:** Melakukan pengujian dengan mengubah role akun sementara menjadi `admin` melalui phpMyAdmin. Setelah pengujian berhasil, role dikembalikan menjadi `user`.

## Cara Menjalankan Project

1. Jalankan Apache dan MySQL melalui XAMPP.
2. Pastikan database `latihan_oop` sudah tersedia.
3. Simpan project di dalam folder `htdocs`.
4. Periksa konfigurasi koneksi database pada `config.php`.
5. Buka browser.
6. Akses aplikasi melalui alamat berikut:

`http://localhost/lab10_php_oop/`

## Kesimpulan Praktikum 11

Berdasarkan Praktikum 11 yang telah dikerjakan, dapat disimpulkan bahwa autentikasi dan manajemen session merupakan bagian penting dalam pengembangan aplikasi web. Melalui praktikum ini, fitur registrasi, login, logout, dan pembatasan hak akses berhasil diterapkan pada project Praktikum 10.

Penggunaan password hashing membantu menjaga keamanan password pengguna, sedangkan session digunakan untuk mempertahankan status login. Selain itu, penerapan role user dan admin memungkinkan aplikasi membatasi akses halaman sesuai hak akses masing-masing pengguna.

Penambahan halaman profil, dashboard, serta pengujian route 403 dan 404 membuat aplikasi menjadi lebih lengkap dan terstruktur.

# Praktikum 12 – REST API PHP

## Deskripsi
Praktikum 12 membahas implementasi REST API menggunakan PHP untuk mengelola data artikel. API dibuat dengan memanfaatkan metode HTTP dan JavaScript Fetch API untuk melakukan komunikasi antara halaman web dan server.

## Tujuan Praktikum
1. Memahami konsep REST API menggunakan PHP.
2. Mengimplementasikan HTTP method GET, POST, PUT, dan DELETE.
3. Menggunakan Fetch API untuk mengambil dan mengirim data ke server.
4. Menerapkan validasi data pada API.
5. Menerapkan autentikasi untuk membatasi akses pengelolaan data artikel.
6. Menguji respons API menggunakan browser dan Developer Tools.

## Fitur yang Diimplementasikan

- **GET** – Mengambil dan menampilkan daftar artikel.
- **POST** – Menambahkan artikel baru.
- **PUT** – Memperbarui data artikel.
- **DELETE** – Menghapus artikel.
- **Validasi** – Memeriksa kelengkapan data judul dan isi artikel.
- **Autentikasi** – Membatasi operasi pengelolaan artikel agar hanya dapat dilakukan setelah login.
- **Fetch API** – Menghubungkan halaman web dengan REST API tanpa memuat ulang halaman.

## Struktur File

```text
lab10_php_oop/
├── api/
│   └── artikel.php
├── assets/
│   └── js/
│       └── artikel-api.js
├── class/
│   ├── Auth.php
│   └── Database.php
├── module/
│   └── artikel/
│       └── api-demo.php
├── template/
├── index.php
└── README.md
```

## Pengujian API

Pengujian dilakukan melalui browser dan Developer Tools (Console).

| No. | Pengujian | Hasil |
|---|---|---|
| 1 | GET – Menampilkan data artikel | Berhasil |
| 2 | POST – Menambahkan artikel | Berhasil |
| 3 | Validasi – Mengirim data kosong | Berhasil, HTTP 400 |
| 4 | Autentikasi – Menguji akses tanpa login | Berhasil, HTTP 401 |
| 5 | PUT – Memperbarui artikel | Berhasil |
| 6 | DELETE – Menghapus artikel | Berhasil |
| 7 | Verifikasi DELETE – Memeriksa data setelah dihapus | Berhasil |


## Dokumentasi Screenshot

### 1. Pengujian GET
![GET API](screenshots/12-get-api.png)

### 2. Pengujian POST
![POST API](screenshots/12-post-api.png)

### 3. Pengujian Validasi
![Validasi API](screenshots/12-validasi-api.png)

### 4. Pengujian Autentikasi
![Autentikasi API](screenshots/12-auth-api.png)

### 5. Pengujian PUT
![PUT API](screenshots/12-put-api.png)

### 6. Pengujian DELETE
![DELETE API](screenshots/12-delete-api.png)

### 7. Verifikasi DELETE
![Verifikasi DELETE](screenshots/12-verifikasi-delete.png)


## Kesimpulan

Pada Praktikum 12, REST API berhasil diimplementasikan menggunakan PHP dengan metode GET, POST, PUT, dan DELETE. Pengujian menunjukkan bahwa API dapat mengambil, menambahkan, memperbarui, dan menghapus data artikel. Selain itu, validasi input dan autentikasi juga berhasil diterapkan untuk menjaga proses pengelolaan data.

Praktikum ini memberikan pemahaman mengenai penggunaan REST API dan Fetch API dalam pengembangan aplikasi web berbasis PHP.

# PRAKTIKUM 13 – TESTING, DEBUGGING, EVALUASI PERFORMA DAN USABILITY

## 1. Identitas Praktikum

| Keterangan | Detail |
|---|---|
| Mata Kuliah | Pemrograman Web |
| Praktikum | 13 |
| Topik | Testing, Debugging, Evaluasi Performa dan Usability |
| Nama Proyek | Lab10 PHP OOP |
| Bahasa Pemrograman | PHP, JavaScript |
| Database | MySQL |
| Tools | Visual Studio Code, XAMPP, Chrome DevTools |

## 2. Deskripsi Praktikum

Praktikum 13 membahas pengujian kualitas aplikasi web melalui functional testing, debugging, performance testing, dan usability testing.

Pada praktikum ini dilakukan pengujian terhadap aplikasi Lab10 PHP OOP untuk memastikan setiap fitur berjalan dengan baik, menemukan dan memperbaiki kesalahan, mengukur performa halaman, serta mengevaluasi kemudahan penggunaan aplikasi melalui pengujian kepada responden.

Pengujian juga mencakup fitur pencarian artikel, pagination, dan pengambilan data menggunakan AJAX atau Fetch API.

## 3. Tujuan Praktikum

1. Menguji fungsi utama aplikasi web.
2. Mengidentifikasi dan memperbaiki kesalahan pada aplikasi.
3. Melakukan regression testing setelah perbaikan.
4. Mengukur performa halaman menggunakan Developer Tools dan Lighthouse.
5. Mengevaluasi usability aplikasi melalui responden.
6. Mendokumentasikan hasil pengujian dan memberikan rekomendasi perbaikan.

## 4. Lingkungan Pengujian

| Komponen | Keterangan |
|---|---|
| Sistem Operasi | Windows |
| Code Editor | Visual Studio Code |
| Web Server | Apache (XAMPP) |
| Database Server | MySQL |
| Bahasa Pemrograman | PHP dan JavaScript |
| Browser | Microsoft Edge / Chromium |
| Developer Tools | Chrome DevTools |
| Lokasi Pengujian | Localhost |

## 5. Deskripsi Aplikasi dan Fitur yang Diuji

Aplikasi yang diuji merupakan aplikasi manajemen artikel berbasis PHP OOP.

Fitur yang diuji meliputi:

- Login dan logout pengguna.
- Pembatasan akses halaman tanpa login.
- Validasi formulir.
- Tambah, edit, dan hapus artikel.
- Menampilkan daftar artikel.
- Pencarian artikel menggunakan AJAX.
- Pagination daftar artikel.
- Pengambilan data melalui API berbentuk JSON.
- Penanganan kesalahan ketika request gagal.

## 6. Pengujian Fungsional (Functional Testing)

Pengujian fungsional dilakukan untuk memastikan setiap fitur aplikasi menghasilkan keluaran sesuai dengan yang diharapkan.

### 6.1 Daftar Test Case

| ID | Fitur yang Diuji | Hasil Pengujian | Status |
|---|---|---|---|
| TC-01 | Login valid | Pengguna berhasil masuk ke aplikasi. | PASS |
| TC-02 | Login tidak valid | Login ditolak ketika password salah. | PASS |
| TC-03 | Akses tanpa login | Halaman terlindungi tidak dapat diakses tanpa sesi login. | PASS |
| TC-04 | Logout | Sesi berakhir dan akses halaman terlindungi ditolak. | PASS |
| TC-05 | Validasi form kosong | Sistem menampilkan validasi ketika data wajib kosong. | PASS |
| TC-06 | Tambah artikel | Artikel berhasil disimpan dan ditampilkan. | PASS |
| TC-07 | Edit artikel | Perubahan artikel berhasil disimpan. | PASS |
| TC-08 | Hapus artikel | Artikel berhasil dihapus dari daftar. | PASS |
| TC-09 | API berhasil | Endpoint mengembalikan respons JSON. | PASS |
| TC-10 | API gagal | Kegagalan request ditangani dengan pesan kesalahan. | PASS |

### 6.2 Pengujian Tambahan AJAX dan Pagination

Pengujian tambahan dilakukan untuk memastikan fitur pencarian dan pagination berjalan dengan baik.

| No | Pengujian | Hasil |
|---|---|---|
| 1 | Pencarian kata kunci javascript | Data ditemukan. |
| 2 | Pencarian kata kunci html | Data ditemukan. |
| 3 | Pencarian kata kunci css | Data ditemukan. |
| 4 | Menghapus kata kunci pencarian | Seluruh data ditampilkan kembali. |
| 5 | Pencarian data tidak ditemukan | Sistem menampilkan informasi data tidak ditemukan. |
| 6 | Pencarian karakter khusus | Sistem tidak mengalami error. |
| 7 | Pagination halaman pertama | Data halaman pertama ditampilkan. |
| 8 | Pagination halaman kedua | Data halaman kedua ditampilkan. |
| 9 | Navigasi tombol Previous | Kembali ke halaman sebelumnya. |
| 10 | Request ketika offline | Sistem menampilkan pesan kegagalan pengambilan data. |
| 11 | Request setelah koneksi dipulihkan | Pencarian berjalan kembali. |
| 12 | Parameter page=999 | API mengembalikan halaman terakhir yang tersedia. |

## 7. Debugging dan Perbaikan

### 7.1 Temuan Masalah

Saat proses pengujian ditemukan masalah pada halaman daftar artikel, yaitu data artikel ditampilkan lebih dari satu kali.

### 7.2 Analisis Penyebab

Masalah terjadi karena daftar artikel dirender melalui PHP sekaligus melalui JavaScript AJAX sehingga terjadi tampilan data ganda.

### 7.3 Perbaikan

Perbaikan dilakukan pada file:

`module/artikel/index.php`

Struktur halaman diperbaiki agar daftar artikel ditampilkan melalui AJAX saja dan tidak dirender kembali secara bersamaan oleh PHP.

### 7.4 Hasil Setelah Perbaikan

Setelah perbaikan, daftar artikel dapat ditampilkan dengan normal tanpa duplikasi. Pengujian pencarian juga dilakukan kembali untuk memastikan fungsi tetap berjalan.

**Catatan dokumentasi:** Screenshot kondisi sebelum perbaikan tidak tersedia. Kondisi masalah dijelaskan berdasarkan proses debugging yang telah dilakukan, bukan menggunakan screenshot pengganti.

### 7.5 Regression Testing

Regression testing dilakukan dengan menguji ulang fitur setelah perbaikan.

Hasil pengujian:
- Daftar artikel tampil normal.
- Pencarian artikel berhasil.
- Data dapat ditampilkan kembali setelah koneksi dipulihkan.
- Tidak ditemukan kembali masalah tampilan artikel ganda pada pengujian ulang.

## 8. Pengujian Keamanan Dasar

Pengujian keamanan dilakukan menggunakan input yang mengandung tag script.

Contoh input:

`<script>alert('XSS Test')</script>`

Hasil pengujian menunjukkan bahwa input tersebut ditampilkan sebagai teks dan tidak menjalankan JavaScript pada halaman yang diuji.

Pengujian ini menunjukkan bahwa payload tersebut tidak dieksekusi pada tampilan yang diuji. Pengujian ini belum membuktikan seluruh aplikasi bebas dari kerentanan XSS.

## 9. Evaluasi Performa

Evaluasi performa dilakukan menggunakan tab Network pada Developer Tools dan Lighthouse.

### 9.1 Pengukuran Network

| Indikator | Halaman Login | Halaman Artikel |
|---|---:|---:|
| Jumlah Request | 2 | 4 |
| Transferred | 1,6 kB | 5,5 kB |
| Resources | 32,1 kB | 40,3 kB |
| Finish | 288 ms | 70 ms |
| DOMContentLoaded | 250 ms | 51 ms |

### 9.2 Hasil Lighthouse

Pengujian Lighthouse dilakukan pada dua halaman, yaitu halaman login dan halaman daftar artikel.

Hasil audit yang tercatat menunjukkan skor 100/100 pada kedua halaman.

### 9.3 Analisis Performa

Berdasarkan hasil pengukuran, halaman daftar artikel memiliki waktu penyelesaian request lebih singkat dibandingkan halaman login pada kondisi pengujian tersebut.

Penggunaan pagination membantu membatasi jumlah data yang ditampilkan dalam satu halaman sehingga pengambilan data menjadi lebih terstruktur.

**Catatan:** Data pengukuran sebelum optimasi tidak terdokumentasi. Oleh karena itu, perbandingan angka sebelum dan sesudah optimasi belum dapat dihitung secara kuantitatif. Hasil yang tersedia merupakan hasil pengukuran yang tercatat setelah pengembangan aplikasi.

### 9.4 Rekomendasi Optimasi

1. Mengoptimalkan ukuran gambar dan aset statis.
2. Mengurangi request yang tidak diperlukan.
3. Mengoptimalkan query database.
4. Menggunakan pagination untuk pengambilan data dalam jumlah besar.
5. Memanfaatkan caching untuk aset statis jika sesuai.

## 10. Evaluasi Usability

Pengujian usability dilakukan kepada tiga responden untuk mengetahui kemudahan penggunaan aplikasi.

### 10.1 Skenario Pengujian

| Kode | Skenario | Kriteria Keberhasilan |
|---|---|---|
| U-01 | Login ke aplikasi | Responden berhasil login. |
| U-02 | Melihat dan mencari artikel | Responden menemukan halaman daftar artikel. |
| U-03 | Menambahkan artikel | Responden berhasil menambahkan artikel. |
| U-04 | Mengedit artikel | Responden berhasil mengubah artikel. |
| U-05 | Logout | Responden berhasil keluar dari aplikasi. |

### 10.2 Hasil Pengujian Responden

| Responden | Total Nilai | Rata-rata |
|---|---:|---:|
| R1 | 20/25 | 4,00 |
| R2 | 22/25 | 4,40 |
| R3 | 18/25 | 3,60 |
| **Keseluruhan** | **60/75** | **4,00** |

Seluruh responden berhasil menyelesaikan lima skenario pengujian, sehingga total terdapat 15 tugas yang berhasil diselesaikan dari 15 tugas yang diuji.

### 10.3 Hasil Kuesioner

Kuesioner menggunakan skala Likert 1–5 dengan lima pernyataan.

| Nilai | Keterangan |
|---|---|
| 5 | Sangat Setuju |
| 4 | Setuju |
| 3 | Netral |
| 2 | Tidak Setuju |
| 1 | Sangat Tidak Setuju |

Hasil rekapitulasi:
- Total skor: 60
- Skor maksimal: 75
- Rata-rata keseluruhan: 4,00 dari 5,00
- Persentase skor maksimal: 80%

Hasil tersebut menunjukkan bahwa responden memberikan penilaian positif terhadap kemudahan penggunaan aplikasi. Evaluasi ini merupakan pengujian awal dengan tiga responden dan tidak mewakili seluruh populasi pengguna.

## 11. Analisis dan Rekomendasi

| No. | Temuan | Dampak | Prioritas | Rekomendasi |
|---|---|---|---|---|
| 1 | Daftar artikel sempat tampil ganda. | Mengganggu tampilan dan pembacaan data. | Tinggi | Menggunakan satu mekanisme rendering daftar artikel. |
| 2 | Bukti performa sebelum optimasi tidak terdokumentasi. | Perbandingan peningkatan performa tidak dapat dihitung. | Sedang | Melakukan pengukuran baseline sebelum optimasi pada pengujian berikutnya. |
| 3 | Pengujian usability masih menggunakan tiga responden. | Hasil belum mewakili seluruh pengguna. | Rendah | Menambah jumlah responden pada evaluasi selanjutnya. |

## 12. Pertanyaan Refleksi

### 1. Apa perbedaan pengujian fungsional dan nonfungsional? Berikan contoh dari aplikasi Anda.

Pengujian fungsional bertujuan memastikan fitur aplikasi berjalan sesuai kebutuhan, contohnya login, logout, tambah artikel, edit artikel, dan hapus artikel.

Pengujian nonfungsional bertujuan mengevaluasi kualitas aplikasi, seperti performa, keamanan, dan kemudahan penggunaan. Contohnya pengukuran waktu pemuatan halaman dan pengujian usability kepada responden.

### 2. Mengapa test case perlu memiliki hasil yang diharapkan dan hasil aktual?

Karena hasil yang diharapkan menjadi acuan untuk membandingkan hasil sebenarnya. Dengan demikian, penguji dapat mengetahui apakah suatu fitur berjalan sesuai kebutuhan atau masih memiliki kesalahan.

### 3. Bagaimana Anda membedakan masalah pada frontend, backend, database, dan API?

Masalah frontend dapat diperiksa melalui tampilan halaman dan Console browser. Masalah backend dapat diperiksa melalui kode PHP dan log server. Masalah database dapat diperiksa melalui koneksi, query, dan data pada MySQL. Sementara masalah API dapat diperiksa melalui Network dengan melihat URL, status request, dan respons JSON.

### 4. Mengapa error detail tidak sebaiknya ditampilkan kepada pengguna pada lingkungan produksi?

Karena informasi error yang terlalu detail dapat memperlihatkan struktur aplikasi, lokasi file, query database, atau informasi internal lainnya. Hal tersebut dapat dimanfaatkan oleh pihak yang tidak bertanggung jawab. Sebaiknya pengguna hanya menerima pesan kesalahan yang mudah dipahami, sedangkan detail error disimpan dalam log.

### 5. Apa indikator performa yang paling relevan untuk halaman yang Anda uji? Jelaskan alasannya.

Indikator yang relevan adalah jumlah request, ukuran transfer data, waktu penyelesaian request, dan waktu DOMContentLoaded. Indikator tersebut membantu mengetahui seberapa banyak sumber daya yang dimuat dan seberapa cepat halaman mulai dapat digunakan.

### 6. Temuan usability apa yang paling menghambat responden dan bagaimana Anda akan memperbaikinya?

Berdasarkan pengujian, seluruh responden berhasil menyelesaikan lima skenario tugas. Belum terdapat hambatan besar yang tercatat. Namun, evaluasi berikutnya dapat menggali komentar responden lebih mendalam untuk mengetahui bagian navigasi atau formulir yang masih dapat disederhanakan.

### 7. Mengapa pengujian ulang diperlukan setelah perbaikan kode?

Pengujian ulang diperlukan untuk memastikan masalah sebelumnya benar-benar sudah diperbaiki dan perubahan kode tidak menyebabkan kesalahan baru pada fitur lain. Proses ini disebut regression testing.

## 13. Kesimpulan

Berdasarkan seluruh rangkaian pengujian Praktikum 13, aplikasi Lab10 PHP OOP telah melalui pengujian fungsional, debugging, pengujian keamanan dasar, evaluasi performa, dan usability testing.

Sepuluh test case fungsional berhasil dijalankan. Masalah tampilan artikel ganda berhasil diperbaiki dan dilakukan pengujian ulang. Pengujian tambahan pada fitur pencarian AJAX dan pagination juga menunjukkan hasil yang sesuai dengan skenario yang dilakukan.

Pada evaluasi usability, tiga responden berhasil menyelesaikan seluruh 15 tugas dengan rata-rata penilaian kuesioner sebesar 4,00 dari 5,00 atau 80% dari skor maksimal.

Hasil ini menunjukkan bahwa aplikasi telah berjalan dengan baik pada skenario pengujian yang dilakukan. Meskipun demikian, pengujian lanjutan tetap diperlukan, khususnya untuk memperoleh data performa sebelum dan sesudah optimasi serta memperluas evaluasi usability.

## 14. Dokumentasi Screenshot

### 1. Pengujian Login Berhasil
![Login Berhasil](screenshots/13-01-login-berhasil.png)

### 2. Pengujian Login Gagal
![Login Gagal](screenshots/13-02-login-gagal.png)

### 3. Pengujian Akses Tanpa Login
![Akses Tanpa Login](screenshots/13-03-akses-tanpa-login.png)

### 4. Pengujian Logout
![Logout](screenshots/13-04-logout.png)

### 5. Pengujian Validasi Form Kosong
![Validasi Form Kosong](screenshots/13-05-validasi-form-kosong.png)

### 6. Pengujian Tambah Artikel
![Tambah Artikel](screenshots/13-06-tambah-artikel.png)

### 7. Pengujian Edit Artikel
![Edit Artikel](screenshots/13-07-edit-artikel.png)

### 8. Pengujian Hapus Artikel
![Hapus Artikel](screenshots/13-08-hapus-artikel.png)

### 9. Pengujian API Berhasil dengan JSON
![API Berhasil JSON](screenshots/13-09-api-berhasil-json.png)

### 10. Pengujian API Gagal
![API Gagal](screenshots/13-10-api-gagal.png)

### 11. Daftar Artikel Halaman Pertama
![Daftar Artikel Halaman 1](screenshots/13-11-daftar-artikel-halaman-1.png)

### 12. Daftar Artikel Halaman Kedua
![Daftar Artikel Halaman 2](screenshots/13-12-daftar-artikel-halaman-2.png)

### 13. Pengujian Pencarian Berhasil
![Pencarian Berhasil](screenshots/13-13-pencarian-berhasil.png)

### 14. Pengujian Pencarian Tidak Ditemukan
![Pencarian Tidak Ditemukan](screenshots/13-14-pencarian-tidak-ditemukan.png)

### 15. Pengujian Network Fetch Request
![Network Fetch Request](screenshots/13-15-network-fetch-request.png)

### 16. Pengujian Network Offline Error
![Network Offline Error](screenshots/13-16-network-offline-error.png)

### 17. Pengujian API Pagination Page 999
![API Pagination Page 999](screenshots/13-17-api-pagination-page-999.png)

### 18. Pengujian Keamanan XSS
![Pengujian Keamanan XSS](screenshots/13-18-uji-keamanan-xss.png)

### 19. Dokumentasi Debugging Setelah Perbaikan
![Debugging Sesudah Perbaikan](screenshots/13-19-debugging-sesudah-perbaikan.png)

### 20. Pengujian Regression Test
![Regression Test](screenshots/13-20-regression-test.png)

### 21. Pengujian Performa Login melalui Network
![Performa Login Network](screenshots/13-21-performa-login-network.png)

### 22. Pengujian Performa Artikel melalui Network
![Performa Artikel Network](screenshots/13-22-performa-artikel-network.png)

### 23. Hasil Lighthouse Halaman Login
![Lighthouse Login](screenshots/13-23-lighthouse-login.png)

### 24. Hasil Lighthouse Halaman Artikel
![Lighthouse Artikel](screenshots/13-24-lighthouse-artikel.png)

### 25. Pengujian Usability Responden 1
![Usability Responden 1](screenshots/13-25-usability-responden-1.png)

### 26. Pengujian Usability Responden 2
![Usability Responden 2](screenshots/13-26-usability-responden-2.png)

### 27. Pengujian Usability Responden 3
![Usability Responden 3](screenshots/13-27-usability-responden-3.png)

### 28. Hasil Kuesioner Usability
![Hasil Kuesioner Usability](screenshots/13-28-hasil-kuesioner-usability.png)
