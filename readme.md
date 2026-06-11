# SIMPEG — Sistem Informasi Kepegawaian SMAN 7 Bungo

Aplikasi web berbasis PHP untuk mengelola data kepegawaian, absensi, dan penggajian di lingkungan SMAN 7 Bungo. Dibangun menggunakan arsitektur Clean Architecture / Domain-Driven Design tanpa framework eksternal.

---

## Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Arsitektur](#arsitektur)
- [Struktur Direktori](#struktur-direktori)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi & Konfigurasi](#instalasi--konfigurasi)
- [Peran Pengguna & Hak Akses](#peran-pengguna--hak-akses)
- [Daftar Route](#daftar-route)
- [HTTP Response Code](#http-response-code)
- [Halaman Error](#halaman-error)
- [Konfigurasi Database](#konfigurasi-database)
- [Migrasi Database](#migrasi-database)

---

## Fitur Utama

- **Autentikasi** — login berbasis session dengan validasi role
- **Master Data** — kelola data Golongan, Jabatan, dan Pengguna
- **Absensi** — input absensi harian, input massal per tanggal, riwayat per bulan
- **Penggajian** — kalkulasi gaji otomatis berdasarkan golongan dan potongan absensi, proses gaji massal per periode, cetak slip gaji
- **Laporan** — laporan gaji dan absensi per periode dengan ekspor CSV
- **Profil** — setiap pengguna dapat melihat dan mengubah data profil sendiri

---

## Arsitektur

Aplikasi menggunakan pendekatan **Clean Architecture** berlapis:

```
┌─────────────────────────────────┐
│  06WebApi      (Controller)     │  ← HTTP request masuk, validasi input
├─────────────────────────────────┤
│  04Application (Use Case)       │  ← Orkestrasi bisnis, command & query
├─────────────────────────────────┤
│  02Domain      (Entity)         │  ← Aturan bisnis murni, tanpa dependency
├─────────────────────────────────┤
│  05Infrastructure (DB, DI)      │  ← PDO, dependency injection, migrasi
└─────────────────────────────────┘

03Shared   → DTO (Request/Response) antar lapisan
01Base     → Value object, enum Role
07Client   → Service layer untuk query kompleks lintas entitas
08Bsui     → View / tampilan PHP (Bootstrap 5)
```

Pola yang digunakan: **CQRS** (Command Query Responsibility Segregation) — setiap operasi tulis menggunakan `*Command`, setiap operasi baca menggunakan `*Query`.

---

## Struktur Direktori

```
/
├── index.php                          # Entry point & router utama
├── .htaccess                          # Rewrite rule Apache
│
├── 01Base/
│   ├── User/Enums/Role.php            # Enum role pengguna
│   └── ValueObject/ValueObject.php
│
├── 02Domain/
│   ├── Abstracts/                     # AuditableEntity, Entity
│   └── Entities/
│       ├── Master/                    # GolonganEntity, JabatanEntity, UserEntity
│       └── Transaction/               # AbsensiEntity, PenggajianEntity
│
├── 03Shared/
│   ├── Master/                        # DTO untuk Golongan, Jabatan, User
│   └── Transaction/                   # DTO untuk Absensi, Penggajian, Laporan
│
├── 04Application/
│   ├── Master/                        # Command & Query handlers
│   └── Transaction/                   # Command & Query handlers
│
├── 05Infrastructure/
│   ├── AppDbContext.php               # Singleton PDO wrapper
│   ├── DatabaseMigration.php          # Auto migration & seeder
│   └── DependencyInjection.php        # Container manual DI
│
├── 06WebApi/
│   ├── AuthController.php
│   ├── DashboardController.php
│   ├── ProfileController.php
│   ├── Master/                        # GolonganController, JabatanController, UserController
│   └── Transaction/                   # AbsensiController, PenggajianController, LaporanController
│
├── 07Client/
│   ├── Master/                        # Service layer read (Golongan, Jabatan, User)
│   └── Transaction/                   # Service layer read (Absensi, Penggajian, Laporan)
│
└── 08Bsui/
    ├── auth/login.php
    ├── dashboard/index.php
    ├── layouts/app.php                # Layout utama Bootstrap 5
    ├── master/                        # View golongan, jabatan, user
    ├── profile/index.php
    └── transaction/                   # View absensi, penggajian, laporan, slip gaji
```

---

## Persyaratan Sistem

| Komponen | Versi Minimum                     |
| -------- | --------------------------------- |
| PHP      | 8.1+                              |
| MySQL    | 5.7+ / MariaDB 10.4+              |
| Apache   | 2.4+ (mod_rewrite aktif)          |
| Browser  | Chrome 90+, Firefox 88+, Edge 90+ |

---

## Instalasi & Konfigurasi

### 1. Clone / salin file ke direktori web server

```bash
# Contoh untuk XAMPP
cp -r simpeg/ /xampp/htdocs/simpeg
```

### 2. Konfigurasi environment database

Set variabel environment berikut, atau biarkan default (cocok untuk XAMPP lokal):

| Variabel  | Default             | Keterangan     |
| --------- | ------------------- | -------------- |
| `DB_HOST` | `localhost`         | Host MySQL     |
| `DB_PORT` | `3306`              | Port MySQL     |
| `DB_NAME` | `simpeg_sman7bungo` | Nama database  |
| `DB_USER` | `root`              | Username MySQL |
| `DB_PASS` | _(kosong)_          | Password MySQL |

Cara set di Apache `VirtualHost` atau `.env` equivalent:

```apache
SetEnv DB_HOST     localhost
SetEnv DB_PORT     3306
SetEnv DB_NAME     simpeg_sman7bungo
SetEnv DB_USER     root
SetEnv DB_PASS     rahasia123
```

### 3. Pastikan `mod_rewrite` aktif

```apache
# httpd.conf atau .htaccess sudah disediakan
AllowOverride All
```

### 4. Akses aplikasi

```
http://localhost/simpeg/
```

Database dan tabel akan dibuat otomatis saat pertama kali diakses. Akun default Admin TU akan di-seed secara otomatis.

---

## Peran Pengguna & Hak Akses

| Fitur                         | Admin TU | Kepala Sekolah | Guru | Staff TU |
| ----------------------------- | :------: | :------------: | :--: | :------: |
| Login / Logout                |    ✓     |       ✓        |  ✓   |    ✓     |
| Dashboard                     |    ✓     |       ✓        |  ✓   |    ✓     |
| Kelola data golongan          |    ✓     |       —        |  —   |    —     |
| Kelola data jabatan           |    ✓     |       —        |  —   |    —     |
| Kelola data pengguna          |    ✓     |       —        |  —   |    —     |
| Kelola absensi (semua)        |    ✓     |       —        |  —   |    —     |
| Input absensi massal          |    ✓     |       —        |  —   |    —     |
| Kelola penggajian (semua)     |    ✓     |       —        |  —   |    —     |
| Proses gaji massal            |    ✓     |       —        |  —   |    —     |
| Lihat semua absensi           |    ✓     |       ✓        |  —   |    —     |
| Lihat semua penggajian        |    ✓     |       ✓        |  —   |    —     |
| Cetak semua slip gaji         |    ✓     |       ✓        |  —   |    —     |
| Laporan gaji & absensi        |    ✓     |       ✓        |  —   |    —     |
| Ekspor laporan CSV            |    ✓     |       ✓        |  —   |    —     |
| Lihat absensi diri sendiri    |    ✓     |       ✓        |  ✓   |    ✓     |
| Lihat penggajian diri sendiri |    ✓     |       ✓        |  ✓   |    ✓     |
| Cetak slip gaji diri sendiri  |    ✓     |       ✓        |  ✓   |    ✓     |
| Lihat & ubah profil sendiri   |    ✓     |       ✓        |  ✓   |    ✓     |

---

## Daftar Route

### Autentikasi

| Method | URL       | Controller & Action         |
| ------ | --------- | --------------------------- |
| GET    | `/`       | `AuthController::loginPage` |
| GET    | `/login`  | `AuthController::loginPage` |
| POST   | `/login`  | `AuthController::login`     |
| GET    | `/logout` | `AuthController::logout`    |

### Dashboard

| Method | URL          | Controller & Action          |
| ------ | ------------ | ---------------------------- |
| GET    | `/dashboard` | `DashboardController::index` |

### Master — Golongan

| Method | URL                       | Controller & Action           | Akses    |
| ------ | ------------------------- | ----------------------------- | -------- |
| GET    | `/master/golongan`        | `GolonganController::index`   | Admin TU |
| POST   | `/master/golongan/create` | `GolonganController::create`  | Admin TU |
| POST   | `/master/golongan/update` | `GolonganController::update`  | Admin TU |
| POST   | `/master/golongan/delete` | `GolonganController::delete`  | Admin TU |
| GET    | `/master/golongan/get`    | `GolonganController::getById` | Admin TU |

### Master — Jabatan

| Method | URL                      | Controller & Action          | Akses    |
| ------ | ------------------------ | ---------------------------- | -------- |
| GET    | `/master/jabatan`        | `JabatanController::index`   | Admin TU |
| POST   | `/master/jabatan/create` | `JabatanController::create`  | Admin TU |
| POST   | `/master/jabatan/update` | `JabatanController::update`  | Admin TU |
| POST   | `/master/jabatan/delete` | `JabatanController::delete`  | Admin TU |
| GET    | `/master/jabatan/get`    | `JabatanController::getById` | Admin TU |

### Master — Pengguna

| Method | URL                   | Controller & Action       | Akses    |
| ------ | --------------------- | ------------------------- | -------- |
| GET    | `/master/user`        | `UserController::index`   | Admin TU |
| POST   | `/master/user/create` | `UserController::create`  | Admin TU |
| POST   | `/master/user/update` | `UserController::update`  | Admin TU |
| POST   | `/master/user/delete` | `UserController::delete`  | Admin TU |
| GET    | `/master/user/get`    | `UserController::getById` | Admin TU |

### Transaksi — Absensi

| Method | URL                              | Controller & Action             | Akses                    |
| ------ | -------------------------------- | ------------------------------- | ------------------------ |
| GET    | `/transaksi/absensi`             | `AbsensiController::index`      | Semua (filtered by role) |
| POST   | `/transaksi/absensi/create`      | `AbsensiController::create`     | Admin TU                 |
| POST   | `/transaksi/absensi/create-bulk` | `AbsensiController::createBulk` | Admin TU                 |
| POST   | `/transaksi/absensi/update`      | `AbsensiController::update`     | Admin TU                 |
| POST   | `/transaksi/absensi/delete`      | `AbsensiController::delete`     | Admin TU                 |
| GET    | `/transaksi/absensi/get`         | `AbsensiController::getById`    | Admin TU                 |
| GET    | `/transaksi/absensi/status-hari` | `AbsensiController::statusHari` | Admin TU                 |

### Transaksi — Penggajian

| Method | URL                                    | Controller & Action                   | Akses                    |
| ------ | -------------------------------------- | ------------------------------------- | ------------------------ |
| GET    | `/transaksi/penggajian`                | `PenggajianController::index`         | Semua (filtered by role) |
| POST   | `/transaksi/penggajian/create`         | `PenggajianController::create`        | Admin TU                 |
| POST   | `/transaksi/penggajian/create-bulk`    | `PenggajianController::createBulk`    | Admin TU                 |
| POST   | `/transaksi/penggajian/update`         | `PenggajianController::update`        | Admin TU                 |
| POST   | `/transaksi/penggajian/delete`         | `PenggajianController::delete`        | Admin TU                 |
| GET    | `/transaksi/penggajian/get`            | `PenggajianController::getById`       | Admin TU                 |
| GET    | `/transaksi/penggajian/slip`           | `PenggajianController::slipGaji`      | Semua (filtered by role) |
| GET    | `/transaksi/penggajian/getUserData`    | `PenggajianController::getUserData`   | Admin TU                 |
| GET    | `/transaksi/penggajian/status-periode` | `PenggajianController::statusPeriode` | Admin TU                 |

### Transaksi — Laporan

| Method | URL                          | Controller & Action          | Akses                     |
| ------ | ---------------------------- | ---------------------------- | ------------------------- |
| GET    | `/transaksi/laporan`         | `LaporanController::index`   | Admin TU & Kepala Sekolah |
| GET    | `/transaksi/laporan/export`  | `LaporanController::export`  | Admin TU & Kepala Sekolah |
| GET    | `/transaksi/laporan/absensi` | `LaporanController::absensi` | Admin TU & Kepala Sekolah |

### Profil

| Method | URL               | Controller & Action         | Akses |
| ------ | ----------------- | --------------------------- | ----- |
| GET    | `/profile`        | `ProfileController::index`  | Semua |
| POST   | `/profile/update` | `ProfileController::update` | Semua |

---

## HTTP Response Code

Berikut kode HTTP yang digunakan beserta konteks kemunculannya:

| Kode | Status                | Sumber                                                 | Penyebab                                                                   |
| ---- | --------------------- | ------------------------------------------------------ | -------------------------------------------------------------------------- |
| 200  | OK                    | Semua controller (default)                             | Permintaan berhasil diproses                                               |
| 302  | Found (Redirect)      | Semua controller                                       | Redirect setelah login, logout, atau operasi CRUD sukses                   |
| 400  | Bad Request           | `PenggajianController::getUserData`                    | `user_id` tidak valid atau tidak dikirim                                   |
| 401  | Unauthorized          | `PenggajianController::getUserData`                    | Pengguna belum login saat mengakses endpoint AJAX                          |
| 403  | Forbidden             | Semua controller (guard `requireAdmin`)                | Pengguna login tapi role tidak memiliki izin akses fitur                   |
| 404  | Not Found             | `index.php` (router), `PenggajianController::slipGaji` | URL tidak cocok dengan route mana pun, atau data slip gaji tidak ditemukan |
| 500  | Internal Server Error | `index.php` (bootstrap)                                | Controller/class/method tidak ditemukan, error koneksi database            |

---

## Halaman Error

Tempatkan file berikut di direktori `08Bsui/errors/` lalu panggil dari `index.php` sesuai kode respons:

```
08Bsui/errors/
├── 400.php   ← Permintaan tidak valid
├── 401.php   ← Tidak terautentikasi
├── 403.php   ← Akses ditolak
├── 404.php   ← Halaman tidak ditemukan
└── 500.php   ← Kesalahan server
```

Contoh penggunaan di `index.php`:

```php
if (!$routeMatch) {
    http_response_code(404);
    require BASE_PATH . '/08Bsui/errors/404.php';
    exit;
}
```

---

## Konfigurasi Database

Koneksi database dikelola oleh `AppDbContext` (Singleton) di `05Infrastructure/AppDbContext.php`. Database akan dibuat otomatis jika belum ada.

```
Database: simpeg_sman7bungo
Charset:  utf8mb4
Collation: utf8mb4_unicode_ci
```

---

## Migrasi Database

Migrasi berjalan otomatis setiap kali aplikasi diakses. Tabel `_migrations` digunakan untuk melacak migrasi yang sudah dijalankan. Tidak perlu menjalankan perintah migrasi manual.

Seeder default akan membuat akun **Admin TU** awal jika belum ada data pengguna:

| Field    | Nilai default |
| -------- | ------------- |
| Username | `admin`       |
| Password | `admin123`    |
| Role     | `admin_tu`    |

> **Catatan:** Segera ubah password default setelah instalasi pertama.

---

## Konfigurasi Debug

Di `index.php`, terdapat konstanta `DEBUG_MODE`:

```php
define('DEBUG_MODE', true);  // Development
define('DEBUG_MODE', false); // Production
```

Saat `DEBUG_MODE = true`, detail error akan ditampilkan di halaman. Pastikan nilainya `false` di lingkungan produksi.

---

_SIMPEG SMAN 7 Bungo — v1.0.0_
