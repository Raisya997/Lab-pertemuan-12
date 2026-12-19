# Sistem Informasi Data Mahasiswa — PHP MVC OOP

## Persyaratan
- XAMPP dengan Apache, MySQL, dan PHP 8.1+.
- Ekstensi PDO MySQL aktif.

## Instalasi di XAMPP
1. Salin folder `mvc-mahasiswa` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu Import, lalu impor file `database/schema.sql`.
5. Periksa `config/database.php`. Konfigurasi bawaan XAMPP biasanya user `root` dan password kosong.
6. Buka `http://localhost/mvc-mahasiswa/public/index.php/mahasiswa` untuk daftar mahasiswa. Beranda dapat dibuka melalui `http://localhost/mvc-mahasiswa/public/index.php`.

## Fitur demo
- Daftar mahasiswa: `GET /mahasiswa`
- Form tambah: `GET /mahasiswa/create`
- Simpan: `POST /mahasiswa/store`
- Form ubah: `GET /mahasiswa/edit?id=1`
- Perbarui: `POST /mahasiswa/update`
- Hapus: `POST /mahasiswa/delete`

## Struktur folder
```
mvc-mahasiswa/
├── app/
│   ├── Controllers/   # HomeController, MahasiswaController
│   ├── Core/          # Router, Database, helpers
│   ├── Models/        # Mahasiswa
│   └── Views/         # home dan halaman CRUD
├── config/database.php
├── database/schema.sql
└── public/            # index.php, .htaccess, assets/style.css
```

## Catatan keamanan
- Semua nilai dinamis yang ditampilkan ke HTML di-escape dengan helper `e()` yang memanggil `htmlspecialchars()`.
- Query database menggunakan prepared statements PDO.
- Form POST memakai token CSRF.
- Penghapusan dilakukan melalui POST, bukan tautan GET.

Router sudah mendukung URL langsung melalui `index.php/mahasiswa` maupun URL rewrite `/mahasiswa`. Karena itu, URL `http://localhost/mvc-mahasiswa/public/index.php/mahasiswa` tetap dapat digunakan meskipun `mod_rewrite` tidak aktif.
