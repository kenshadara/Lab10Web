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