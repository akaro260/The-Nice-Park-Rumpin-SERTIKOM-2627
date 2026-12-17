# The Nice Park Rumpin

### Web-Based Ticketing & Tourism Management System

<p align="center">
  Aplikasi pemesanan tiket wisata, pengajuan paket sekolah, pembayaran digital, dan pengelolaan operasional wisata dalam satu platform.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-Framework-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/Database-MySQL%20%7C%20SQLite-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="Database">
  <img src="https://img.shields.io/badge/Payment-Midtrans-00A5CF?style=for-the-badge" alt="Midtrans">
</p>

---

## Overview

**The Nice Park Rumpin** merupakan aplikasi web yang dikembangkan untuk mempermudah proses pemesanan tiket wisata dan pengelolaan operasional The Nice Park Rumpin.

Aplikasi menyediakan dua jenis layanan pemesanan, yaitu tiket umum dan paket kunjungan sekolah. Pelanggan dapat melakukan pemesanan secara online, memantau status transaksi, dan memperoleh e-ticket setelah pembayaran berhasil diverifikasi.

Selain layanan pemesanan, tersedia dashboard admin untuk mengelola produk, kuota kunjungan, diskon, kode redeem, laporan keuangan, dan inventaris barang lokasi.

## Features

### Customer Platform

| Feature            | Description                                                                             |
| ------------------ | --------------------------------------------------------------------------------------- |
| Authentication     | Registrasi, login, verifikasi email, reset kata sandi, dan pengelolaan profil.          |
| Ticket Catalog     | Menampilkan tiket umum dan paket sekolah aktif dari database.                           |
| Product Detail     | Menampilkan deskripsi, harga, promo, dan ketersediaan berdasarkan tanggal kunjungan.    |
| General Booking    | Pemesanan tiket umum berdasarkan tanggal kunjungan dan jumlah tiket.                    |
| School Application | Pengajuan kunjungan sekolah dengan informasi sekolah, PIC, tanggal, dan jumlah peserta. |
| Redeem Code        | Penggunaan kode redeem jika tersedia.                                                   |
| Order History      | Melihat riwayat pesanan, rincian transaksi, dan status pembayaran.                      |
| Application Status | Memantau status pengajuan sekolah dan alasan penolakan.                                 |
| E-Ticket           | Menampilkan QR dan kode cadangan setelah pembayaran berhasil diverifikasi; satu QR mewakili seluruh pesanan. |
| Payment Status     | Melanjutkan pembayaran tertunda atau meminta server memeriksa status terbaru ke Midtrans. |

### Admin Dashboard

**Product Management**

- Menambah, melihat, mengubah, dan menghapus tiket umum maupun paket sekolah.
- Mengelola nama, deskripsi, harga, kuota per tanggal, dan status aktif produk.
- Menyembunyikan produk nonaktif dari katalog publik.
- Menghapus produk dari katalog dengan soft delete; riwayat pesanan, kuota, dan gambar tetap tersimpan.
- Memvalidasi QR e-ticket dan mencatat check-in satu kali untuk seluruh pesanan pada tanggal kunjungan.

**Product Discount**

- Mengatur diskon dalam bentuk persentase atau nominal tetap.
- Menentukan tanggal mulai dan berakhirnya diskon.
- Mengaktifkan atau menonaktifkan diskon melalui dashboard.

**School Application Management**

- Melihat dan meninjau pengajuan paket sekolah.
- Menyetujui atau menolak pengajuan.
- Mencatat alasan penolakan untuk ditampilkan kepada pelanggan.
- Memungkinkan pembayaran setelah pengajuan mendapatkan persetujuan admin.

**Redeem Code Management**

- Membuat kode redeem dengan potongan persentase atau nominal tetap.
- Mengaktifkan dan menonaktifkan kode redeem.
- Melihat status penggunaan kode redeem.
- Menerapkan ketentuan satu kali penggunaan secara keseluruhan untuk tiket umum maupun paket sekolah.

**Financial Management**

- Melihat ringkasan pemasukan dan pengeluaran berdasarkan periode.
- Menghitung pemasukan tiket berdasarkan pembayaran Midtrans yang telah terverifikasi.
- Mencatat pemasukan lain dan pengeluaran secara manual.
- Mengunduh laporan keuangan dalam format `.xlsx`.
- Menyertakan ringkasan, rincian pembayaran Midtrans, dan catatan manual dalam laporan.
- Menghasilkan laporan sebagai snapshot data pada saat file diunduh, bukan sebagai log perubahan.

**Inventory Management**

- Mencatat barang inventaris lokasi.
- Mengelola kategori, jumlah stok, satuan, modal, dan harga jual.
- Memperbarui stok secara manual.
- Mencatat penjualan barang lokasi sebagai pemasukan manual karena inventaris belum terhubung dengan sistem kasir.

## Business Process

### General Ticket Booking

Proses pemesanan tiket umum dimulai dari pemilihan produk hingga pelanggan memperoleh e-ticket setelah pembayaran berhasil diverifikasi.

```mermaid
flowchart TD
    A["Browse Ticket Catalog"] --> B["Select Ticket"]
    B --> C["Select Visit Date"]
    C --> D["Enter Ticket Quantity"]
    D --> E["Apply Redeem Code (Optional)"]
    E --> F["Backend Price Calculation"]
    F --> G["Midtrans Snap Payment"]
    G --> H["Payment Verification"]
    H --> I["Order Confirmed"]
    I --> J["E-Ticket Available"]
```

### School Package Booking

Pengajuan paket sekolah harus melalui proses pemeriksaan dan persetujuan admin sebelum pelanggan dapat melakukan pembayaran.

```mermaid
flowchart TD
    A["Browse School Packages"] --> B["Submit School Application"]
    B --> C["Admin Review"]
    C --> D{"Application Decision"}
    D -->|Rejected| E["Rejection Reason"]
    D -->|Approved| F["Payment Available"]
    F --> G["Midtrans Snap Payment"]
    G --> H["Payment Verification"]
    H --> I["Application Confirmed"]
    I --> J["E-Ticket Available"]
```

## System Workflow

Bagian ini menjelaskan alur penggunaan aplikasi The Nice Park Rumpin, mulai dari autentikasi pengguna, aktivitas pelanggan, hingga pengelolaan aplikasi oleh admin.

### 1. Authentication & Role Access

Pengguna memulai dari landing page, kemudian dapat masuk melalui halaman login atau membuat akun baru. Setelah autentikasi berhasil, middleware memeriksa role pengguna untuk menentukan dashboard yang dapat diakses.

```mermaid
flowchart TD
    A([Landing Page]) --> B{Pilih Aksi}
    B -->|Login| C[Halaman Login]
    B -->|Daftar| D[Halaman Registrasi]

    D --> E[Isi Data Registrasi]
    E --> F[Proses Pembuatan Akun]
    F --> C

    C --> G[Masukkan Email dan Password]
    G --> H{Login Berhasil?}

    H -->|Tidak| C
    H -->|Ya| I[Role Middleware]

    I --> J{Identifikasi Role}
    J -->|Customer| K[Dashboard Customer]
    J -->|Admin| L[Dashboard Admin]
```

### 2. Customer Workflow

Dashboard pelanggan menyediakan akses untuk membeli tiket, melakukan pembayaran, melihat hasil pembelian, dan mendapatkan kode e-ticket.

```mermaid
flowchart TD
    A([Dashboard Customer]) --> B[Pilih Menu]

    B --> C[Halaman Pembelian Tiket]
    B --> D[Riwayat Pembelian Tiket]

    C --> E[Klik Tombol Beli]
    E --> F[Proses Pembayaran Midtrans]
    F --> G{Pembayaran Berhasil?}

    G -->|Belum Bayar| H[Tunda Pembayaran]
    G -->|Dibatalkan| I[Cancel Pembayaran]
    G -->|Berhasil| J[Pesanan Dikonfirmasi]

    H --> C
    I --> C

    J --> D
    D --> K[Klik Tombol Cetak]
    K --> L[Menampilkan QR Code / Kode E-Ticket]
```

### 3. Admin Workflow

Dashboard admin menyediakan beberapa modul untuk mengelola tiket, melihat riwayat pembelian, mengelola keuangan, dan mengelola inventaris barang lokasi.

#### Ticket Management

Admin dapat membuat tiket melalui formulir produk. Sistem melakukan validasi sebelum menyimpan data.

```mermaid
flowchart TD
    A([Dashboard Admin]) --> B[Halaman Manajemen Tiket]
    B --> C[Klik Tombol Buat Tiket]
    C --> D[Formulir Tiket]
    D --> E[Isi Data Tiket]
    E --> F{Validasi Data}

    F -->|Tidak Valid / Kosong| G[Tampilkan Pesan Error]
    G --> D

    F -->|Valid| H[Simpan Data Tiket]
    H --> I([Berhasil])
```

#### Purchase History

Admin dapat membuka halaman riwayat pembelian untuk melihat transaksi dan pembayaran pelanggan.

```mermaid
flowchart TD
    A([Dashboard Admin]) --> B[Halaman Riwayat Pembelian]
    B --> C[Menampilkan Riwayat Pembayaran]
    C --> D[Melihat Informasi Transaksi]
```

#### Financial Management

Admin dapat memilih rentang tanggal melalui filter untuk melihat ringkasan keuangan dan mengunduh laporan Excel.

```mermaid
flowchart TD
    A([Dashboard Admin]) --> B[Halaman Keuangan]
    B --> C[Atur Filter Periode]
    C --> D[Proses Data Keuangan]
    D --> E[Ringkasan Keuangan]

    E --> F[Total Pemasukan]
    E --> G[Total Pengeluaran]
    E --> H[Selisih Pemasukan dan Pengeluaran]

    E --> I[Klik Export Excel]
    I --> J[Generate File Excel]
    J --> K([File Excel Diunduh])
```

#### Inventory Management

Admin dapat melihat data inventaris yang tersedia atau menambahkan data barang melalui formulir inventaris.

```mermaid
flowchart TD
    A([Dashboard Admin]) --> B[Halaman Inventaris]
    B --> C{Data Inventaris Tersedia?}

    C -->|Ya| D[Tampilkan Data Inventaris]
    C -->|Tidak| E[Tampilkan Informasi Data Kosong]

    D --> F[Kelola Data Barang]
    E --> G[Klik Tombol Isi Data Barang]
    F --> G

    G --> H[Formulir Barang]
    H --> I[Isi Data Barang]
    I --> J{Validasi Data}

    J -->|Tidak Valid / Kosong| K[Tampilkan Pesan Error]
    K --> H

    J -->|Valid| L[Simpan Data Barang]
    L --> M([Berhasil])
```

### 4. Application Access Summary

| Role | Modul | Aktivitas |
|---|---|---|
| Customer | Dashboard | Melihat menu dan informasi akun |
| Customer | Pembelian Tiket | Memilih dan membeli tiket |
| Customer | Pembayaran | Melakukan pembayaran melalui Midtrans |
| Customer | Riwayat Pembelian | Melihat transaksi dan mencetak e-ticket |
| Admin | Manajemen Tiket | Membuat dan mengelola tiket |
| Admin | Riwayat Pembelian | Melihat transaksi pelanggan |
| Admin | Keuangan | Melihat ringkasan dan ekspor laporan Excel |
| Admin | Inventaris | Mengelola data barang lokasi |

**Catatan:** Diagram ini mengikuti alur yang terlihat pada flowchart yang kamu kirim. Proses pengajuan paket sekolah belum digambarkan secara terpisah pada flowchart tersebut. Detail alurnya perlu ditambahkan sebagai diagram tersendiri agar tidak tercampur dengan pemesanan tiket umum.
## Pricing and Payment Rules

- Backend menjadi sumber utama perhitungan harga dan total transaksi.
- Harga yang dikirim oleh browser tidak digunakan sebagai sumber nilai transaksi.
- Diskon produk hanya berlaku selama periode yang telah ditentukan admin.
- Kode redeem menggantikan diskon produk apabila digunakan dalam transaksi yang sama.
- Rincian harga, diskon, kode redeem, dan total transaksi disimpan pada data pembayaran agar riwayat tetap sesuai dengan kondisi saat pemesanan.
- Pembayaran menggunakan integrasi Midtrans Snap.
- Server memverifikasi signature notifikasi, identitas order, dan nominal transaksi sebelum mengonfirmasi pembayaran.
- Kuota tanggal kunjungan dikelola pada proses checkout.
- Kuota yang tertahan dilepaskan apabila pembayaran gagal, dibatalkan, atau kedaluwarsa.
- Setelah pembayaran terverifikasi, pesanan dikonfirmasi dan kode e-ticket ditampilkan pada dashboard pelanggan.
- QR e-ticket membuka halaman validasi yang hanya dapat digunakan admin; check-in memerlukan pembayaran terverifikasi dan tanggal kunjungan yang sesuai.

## Interface and Design

Antarmuka aplikasi dirancang menggunakan pendekatan **Tropical Adventure** dengan fokus pada konsistensi tampilan dan kemudahan penggunaan.

| Aspect          | Description                                          |
| --------------- | ---------------------------------------------------- |
| Design Approach | Clean, modern, and responsive interface              |
| Color Palette   | Tropical Adventure                                   |
| Desktop         | Layout untuk layar desktop                           |
| Mobile          | Layout responsif untuk perangkat mobile              |
| Product Catalog | Data produk ditampilkan secara dinamis dari database |

Hero memakai file statis `Hero.webp` dari public Storage. Admin dapat mengunggah foto produk dari formulir produk; file tersimpan di disk `public` pada folder `tickets`.

Untuk mengganti hero atau logo, letakkan `Hero.webp` atau `logo.webp` di `storage/app/public/`, lalu pastikan symbolic link tersedia dengan `php artisan storage:link`. Foto produk dikelola melalui dashboard admin.

## Technology Stack

| Category           | Technology     |
| ------------------ | -------------- |
| Backend Language   | PHP 8.3+       |
| Framework          | Laravel        |
| Database           | MySQL / SQLite |
| Dependency Manager | Composer       |
| Frontend Tooling   | Node.js & npm  |
| Payment Gateway    | Midtrans Snap  |
| Financial Export   | Excel `.xlsx`  |

## Requirements

Pastikan perangkat sudah memiliki kebutuhan berikut sebelum menjalankan aplikasi.

| Requirement | Minimum             |
| ----------- | ------------------- |
| PHP         | 8.3 atau lebih baru |
| Composer    | Terpasang           |
| Node.js     | Terpasang           |
| npm         | Terpasang           |
| Database    | SQLite atau MySQL   |

## Installation

### 1. Clone Repository

```powershell
git clone <URL-REPOSITORY>
cd <NAMA-FOLDER-PROYEK>
```

Ganti URL repository dan nama folder sesuai proyek yang digunakan.

### 2. Install Dependencies

Jalankan perintah berikut untuk memasang dependency PHP dan menyiapkan environment.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

### 3. Configure Database

Atur konfigurasi database pada file `.env`.

**SQLite**

```dotenv
DB_CONNECTION=sqlite
```

Jika file database belum tersedia, buat file berikut:

```text
database/database.sqlite
```

**MySQL**

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=Theniceprakrumpin
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan nama database, username, dan password dengan konfigurasi database lokal.

### 4. Run Migration

Jalankan migration untuk membuat struktur tabel database.

```powershell
php artisan migrate --no-interaction
```

Pastikan proses migration berhasil sebelum melanjutkan ke tahap berikutnya.

### 5. Install and Build Frontend

```powershell
npm install
npm run build
```

### 6. Start Development Server

```powershell
php artisan serve
```

Aplikasi dapat diakses melalui alamat berikut:

```text
http://127.0.0.1:8000
```

Untuk kebutuhan pengembangan frontend, jalankan perintah berikut pada terminal terpisah:

```powershell
npm run dev
```

## Admin Account Setup

Buat akun melalui halaman registrasi aplikasi terlebih dahulu.

Setelah akun berhasil dibuat, jalankan command berikut untuk memberikan role admin:

```powershell
php artisan app:make-admin email-terdaftar
```

Ganti `email-terdaftar` dengan alamat email akun yang sudah terdaftar.

**Catatan:**

- Command hanya berlaku untuk akun yang sudah tersedia di database.
- Jangan menyimpan kata sandi atau credential admin secara langsung di source code.

## Midtrans Configuration

Tambahkan konfigurasi berikut pada file `.env`.

```dotenv
MIDTRANS_SERVER_KEY=
MIDTRANS_READ_SERVER_KEY=
MIDTRANS_SIGNATURE_KEY=
MIDTRANS_IS_PRODUCTION=false
```

| Environment | Configuration       |
| ----------- | ------------------- |
| Development | Midtrans Sandbox    |
| Production  | Midtrans Production |

Gunakan credential Sandbox selama proses pengembangan. `MIDTRANS_SERVER_KEY` dipakai untuk membuat transaksi Snap, `MIDTRANS_READ_SERVER_KEY` untuk mengambil status transaksi, dan `MIDTRANS_SIGNATURE_KEY` untuk memverifikasi notifikasi. Pastikan konfigurasi environment sesuai dengan key yang digunakan.

Jangan mengunggah file `.env` atau membagikan credential Midtrans ke repository publik.

Untuk konfigurasi webhook dan detail implementasi pembayaran, lihat [Dokumentasi Teknis](docs/TECHNICAL.md).

## Testing

Jalankan seluruh pengujian Laravel menggunakan perintah berikut:

```powershell
php artisan test --compact
```

Hasil eksekusi terakhir pada 2 Desember 2026: 63 test lulus dengan 506 assertion. Pengujian gateway memakai mock, jadi hasil ini tidak menggantikan uji langsung pada Midtrans Sandbox.

Untuk membangun asset frontend:

```powershell
npm run build
```

## Project Documentation

Dokumentasi tambahan tersedia pada direktori `docs/`.

| Document                                                                        | Description                                        |
| ------------------------------------------------------------------------------- | -------------------------------------------------- |
| [PRD.md](docs/PRD.md)                                                           | Kebutuhan produk dan ruang lingkup.                 |
| [DATABASE.md](docs/DATABASE.md)                                                 | Struktur database dan relasi tabel.                |
| [TESTING.md](docs/TESTING.md)                                                   | Matriks pengujian aplikasi.                        |
| [PRODUCT-BACKLOG.md](docs/PRODUCT-BACKLOG.md)                                   | Daftar kebutuhan dan fitur produk.                 |
| [SPRINT-PLAN.md](docs/SPRINT-PLAN.md)                                           | Perencanaan pengerjaan sprint.                     |
| [TECHNICAL.md](docs/TECHNICAL.md)                                               | Dokumentasi teknis dan implementasi aplikasi.      |
| [DESIGN.md](docs/UI-UX/DESIGN.md)                                               | Panduan UI/UX dan aksesibilitas.                    |
| [PANDUAN-BELAJAR-DISKON.md](docs/maintenance/PANDUAN-BELAJAR-DISKON.md)         | Panduan mempelajari fitur diskon dan kode redeem.  |
| [PANDUAN-MAINTENANCE-DISKON.md](docs/maintenance/PANDUAN-MAINTENANCE-DISKON.md) | Panduan pemeliharaan fitur diskon dan kode redeem. |

## Current Limitations

Beberapa bagian aplikasi masih memiliki keterbatasan dalam implementasinya.

| Area              | Current Status                                                  |
| ----------------- | --------------------------------------------------------------- |
| Hero Image        | Menggunakan file statis `storage/app/public/Hero.webp`.         |
| Product Images    | Admin dapat mengunggah gambar ke disk `public` melalui dashboard. |
| Inventory Stock   | Stok diperbarui secara manual.                                  |
| POS Integration   | Inventaris belum terhubung dengan sistem kasir.                 |
| Inventory Revenue | Penjualan barang lokasi perlu dicatat sebagai pemasukan manual. |

## Project Information

**Project:** The Nice Park Rumpin  
**Category:** Web Application  
**Purpose:** Ticketing and Tourism Management  
**Development:** Software Engineering (RPL) Learning Project

---

<p align="center">
  <strong>The Nice Park Rumpin</strong>
  <br>
  <sub>Ticketing · School Packages · Payment · Inventory Management</sub>
  <br><br>
  <sub>Developed as a Software Engineering learning project.</sub>
</p>
