# Mini Hadir diSini

[![Laravel tests](https://github.com/RapssSukyy/mini-hadir-disini/actions/workflows/laravel-tests.yml/badge.svg)](https://github.com/RapssSukyy/mini-hadir-disini/actions/workflows/laravel-tests.yml)

Mini Hadir diSini adalah aplikasi absensi harian untuk UMKM dan komunitas. Admin dapat mengelola anggota, mencatat jam masuk dan pulang dalam WIB, serta mengunduh rekap kehadiran untuk periode yang dipilih.

![Dashboard absensi desktop dengan data anggota fiktif](docs/screenshots/desktop-absensi.png)

## Fitur

- Login admin dengan pembatasan percobaan masuk dan proteksi halaman internal.
- Tambah, cari, ubah, dan hapus anggota. Riwayat kehadiran melindungi anggota dari penghapusan.
- Satu check-in dan satu check-out per anggota per tanggal WIB, dengan ringkasan dari database.
- Filter tanggal dan unduhan rekap Excel dalam format XLSX.
- Antarmuka Neo Glass × Aurora yang responsif, dengan animasi ringan dan dukungan navigasi keyboard.

## Teknologi

PHP 8.2+, Laravel 12, Blade, dan MariaDB. Tampilan memakai CSS, JavaScript, dan SVG lokal. Plus Jakarta Sans disertakan dengan [SIL Open Font License](public/fonts/OFL.txt).

## Screenshot

Screenshot memakai akun dan data anggota fiktif.

| Halaman | Desktop | Mobile |
| --- | --- | --- |
| Masuk admin | [Lihat](docs/screenshots/desktop-login.png) | [Lihat](docs/screenshots/mobile-login.png) |
| Absensi | [Lihat](docs/screenshots/desktop-absensi.png) | [Lihat](docs/screenshots/mobile-absensi.png) |
| Anggota | [Lihat](docs/screenshots/desktop-anggota.png) | [Lihat](docs/screenshots/mobile-anggota.png) |
| Rekap | [Lihat](docs/screenshots/desktop-rekap.png) | [Lihat](docs/screenshots/mobile-rekap.png) |

[Lihat semua screenshot](docs/screenshots/)

## Instalasi lokal

### 1. Pasang dependensi dan buat konfigurasi lokal

Jalankan dari direktori yang berisi `artisan`. Siapkan PHP 8.2 atau lebih baru dengan `pdo_mysql`, Composer, dan MariaDB. Windows dengan XAMPP dapat memakai layanan **MySQL** dari XAMPP.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Di macOS atau Linux, gunakan `cp .env.example .env` untuk menyalin templat. Saat sudah memiliki instalasi lokal, gunakan kembali `.env` yang ada.

### 2. Konfigurasi MariaDB

Buat database lokal, misalnya `remidi_konsili_absensi` dengan karakter `utf8mb4`. Atur nilai berikut pada `.env` dan isi `DB_USERNAME` serta `DB_PASSWORD` sesuai akun MariaDB lokal.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=remidi_konsili_absensi
DB_USERNAME=
DB_PASSWORD=
```

```sh
php artisan config:clear
php artisan migrate
```

### 3. Buat akun admin dan jalankan aplikasi

```sh
php artisan admin:create
php artisan serve
```

Perintah `admin:create` meminta nama, email, dan kata sandi lewat terminal. Buka [halaman masuk](http://127.0.0.1:8000/login) dan gunakan akun tersebut.

## Data demo

```sh
php artisan db:seed --class=DemoAttendanceSeeder
```

Pada database kosong, seeder menambahkan 12 anggota fiktif. Pada tanggal saat seeder dijalankan (WIB), empat anggota berstatus Selesai, empat Hadir, dan empat Belum hadir. Seeder melewati kode yang sudah dipakai anggota lain serta mempertahankan akun dan catatan absensi yang sudah ada.

## Pengujian

```sh
php artisan test
```

GitHub Actions menjalankan pengujian secara otomatis pada push ke `main` dan pull request. [Lihat hasil CI](https://github.com/RapssSukyy/mini-hadir-disini/actions/workflows/laravel-tests.yml).

Suite Laravel memakai SQLite in-memory melalui `phpunit.xml` dan memerlukan ekstensi `pdo_sqlite`. Cakupannya meliputi autentikasi, pengelolaan anggota, absensi WIB, filter dan ekspor XLSX, serta pengulangan seeder.

## SQL untuk dokumentasi remidi

[Unduh snapshot SQL demo](docs/sql/mini-hadir-disini-demo.sql). Impor ke database kosong terpisah untuk meninjau struktur tabel dan contoh data. Snapshot menggunakan data fiktif, sementara pembuatan akun admin dilakukan lewat `php artisan admin:create`.
