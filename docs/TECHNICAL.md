# Dokumentasi Teknis
## Sertikom – The Nice Park Rumpin

## 1. Kondisi Project

Project memakai Laravel 13.43.0 dan berjalan dengan PHP 8.4. `composer.json` menetapkan rentang PHP `^8.3`. Dependency terkait mencakup Endroid QR Code 5.1 untuk SVG lokal, Midtrans PHP SDK, PhpSpreadsheet untuk ekspor Excel, Laravel Breeze, dan Pest. Frontend memakai Blade, Vite, Alpine.js, dan Tailwind CSS.

Fitur yang tersedia meliputi katalog, detail dan upload gambar produk, pemesanan tiket umum, pengajuan sekolah, persetujuan admin, pembayaran Midtrans, pemeriksaan status, e-ticket dengan QR check-in admin, diskon, kode redeem, keuangan, ekspor `.xlsx`, inventaris lokasi, serta halaman admin/customer. Hasil suite otomatis terbaru ada di TESTING.md.

## 2. Arsitektur

Ikuti struktur Laravel yang telah ada. Gunakan Eloquent untuk relasi dan query, validasi Laravel pada batas request, middleware untuk role, Blade untuk halaman, dan service untuk alur bisnis lintas model. Model inti: User, Ticket, Registration, Payment, PromoCode, FinancialEntry, dan VenueProduct.

`CatalogController` menangani katalog/detail. `CheckoutService` menghitung dan memproses pemesanan serta pembayaran. `PaymentController` menyediakan checkout, pemeriksaan status, dan endpoint notifikasi. `PromoCodePreviewController` menghitung estimasi diskon tanpa mereservasi kode. Route admin mengelola produk, jadwal pemesanan, pengajuan sekolah, kode redeem, keuangan, dan inventaris. Nama route yang aktif tercatat pada `routes/web.php`.

## 3. Alur Pemesanan

1. Validasi login, pemilik, jenis tiket, status aktif, tanggal, jumlah, dan kuota.
2. Ambil harga ticket dari database; jangan menerima total dari browser.
3. Simpan registration dan alokasi kuota dalam transaksi database dengan perlindungan konkurensi.
4. Untuk school, tunggu persetujuan admin sebelum membuat pembayaran.
5. Buat order ID unik untuk setiap percobaan pembayaran.
6. Buat Snap transaction melalui SDK/backend dengan gross_amount dari server.
7. Simpan token dan URL Snap pada payment yang terkait registration/user.
8. Browser menggunakan Snap untuk checkout; callback/redirect hanya untuk tampilan.
9. Webhook memvalidasi signature, lalu meminta status order ke API Midtrans sebelum memperbarui payment secara idempoten.
10. Setelah status sukses terverifikasi, konfirmasi registration dan terbitkan e-ticket satu kali.

Aturan reservasi kuota, tanggal, pembatalan, masa berlaku, dan refund perlu keputusan client. Hindari mengasumsikan masa hold atau pengembalian kuota sebelum aturan ditetapkan.

E-ticket menampilkan satu QR untuk seluruh registration. QR berisi URL halaman validasi admin dan dibuat lokal sebagai SVG; kamera perangkat membuka URL tersebut, lalu admin memeriksa pesanan dan mengonfirmasi check-in. GET hanya menampilkan status. POST mengunci registration dalam transaksi dan mencatat check-in satu kali, hanya untuk pesanan confirmed dengan e-ticket terbit, pembayaran terverifikasi, dan tanggal kunjungan hari ini.

Preview kode redeem memakai harga dan jumlah dari server. Endpoint tiket umum hanya menerima produk aktif; endpoint paket sekolah memeriksa kepemilikan pelanggan, persetujuan, dan status aktif paket. Preview memakai `TicketPricingService` tanpa reservasi. Checkout tetap memeriksa ulang ketersediaan kode dengan row lock dan menghitung total akhir.

Jadwal admin memfilter `visit_date` untuk hari ini, besok, pekan kalender berikutnya dari Senin sampai Minggu, atau tanggal pilihan (`date=YYYY-MM-DD`). Tanggal pilihan mengesampingkan periode cepat. Daftar menampilkan pemesan, produk, jumlah, status pesanan, dan status pembayaran terbaru.

Penghapusan produk dari dashboard memakai soft delete. Produk langsung hilang dari katalog dan tidak dapat dipesan baru, sementara relasi registration tetap menampilkan produk pada riwayat. Proses checkout yang sudah disetujui dan sinkronisasi pembayaran sekolah lama tetap dapat menemukan produk terhapus agar alur transaksi berjalan hingga selesai. Migration `2026_12_02_115404_add_soft_deletes_to_tickets_table` harus diterapkan sebelum fitur hapus digunakan.

## 4. Midtrans Snap Sandbox

### Dependency dan environment

SDK PHP tersedia pada versi 2.6.2. Gunakan Sandbox untuk pengembangan dan pengujian. Backend membuat transaksi Snap dan mengarahkan browser ke `redirect_url` yang dikembalikan SDK. Implementasi saat ini tidak memanggil Snap.js dari browser. Production memakai host dan key berbeda; pengujian suite tidak mengesahkan konfigurasi Production.

Variabel environment yang dibaca konfigurasi project:

    MIDTRANS_SERVER_KEY=...
    MIDTRANS_READ_SERVER_KEY=...
    MIDTRANS_SIGNATURE_KEY=...
    MIDTRANS_IS_PRODUCTION=false

`MIDTRANS_SERVER_KEY` membuat transaksi Snap. `MIDTRANS_READ_SERVER_KEY` meminta status order dari server. `MIDTRANS_SIGNATURE_KEY` memverifikasi signature notifikasi. Jangan menaruh key di dokumentasi, log, screenshot, atau repository.

### Siklus pembayaran

- Backend membuat request dengan order_id unik dan gross_amount berdasarkan database.
- Snap membatasi order_id pada 50 karakter dengan karakter yang didukung Midtrans. API menerima gross_amount dalam integer untuk IDR; konversi dari DECIMAL lokal harus eksak dan server tidak boleh membulatkan nominal secara diam-diam.
- Backend mengembalikan `redirect_url` Snap dan browser diarahkan ke URL tersebut. Aplikasi saat ini tidak memanggil Snap.js dari frontend.
- Browser dapat kembali ke halaman aplikasi setelah interaksi, tetapi redirect bukan sumber kebenaran status.
- Midtrans mengirim HTTP notification ke endpoint server yang dikonfigurasi.
- Endpoint harus HTTPS pada lingkungan yang dapat dijangkau Midtrans.
- Setelah signature lolos, handler meminta status transaksi melalui API Midtrans menggunakan Read Server Key. Handler mencocokkan order ID dan gross amount dari respons API dengan record lokal.
- `transaction_status` pada payload notifikasi bukan sumber status akhir. Signature Midtrans mencakup order ID, status code, gross amount, dan Signature Key, sehingga aplikasi mengambil status order terkini dari API sebelum memprosesnya.
- Status settlement dapat diperlakukan sukses. Capture hanya sukses jika fraud_status accept; challenge/deny bukan sukses.
- Gunakan transaksi database dan idempotensi. Satu event yang terkirim ulang tidak boleh membuat payment atau e-ticket ganda; notifikasi status berikutnya untuk order yang sama tetap perlu diproses sebagai transisi status yang sah.

Pelanggan juga dapat meminta pemeriksaan status dari dashboard. Service memuat satu payment terbaru pada registration tersebut, memanggil API status Midtrans, lalu memproses respons dengan mekanisme transaksi dan row lock yang sama. Ini bukan loop koleksi dan tidak mengurangi query count N+1.

### Signature notification

Dokumentasi Midtrans terkini menyatakan signature notification dihitung sebagai SHA512(order_id + status_code + gross_amount + Signature Secret Key). Sejak 28 Oktober 2026, Signature Secret Key terpisah dari Server Key untuk integrasi handler sendiri. Gunakan Signature Secret Key untuk signature notification dan Server Key untuk API authorization. Jangan memakai Server Key untuk signature baru bila key keduanya sudah terpisah. Rotasi key dan notifikasi tertunda perlu ditangani sesuai instruksi Midtrans.

Sumber resmi:
- [HTTP(S) Notification/Webhooks](https://docs.midtrans.com/docs/https-notification-webhooks)
- [Access Keys](https://docs.midtrans.com/docs/access-keys)
- [Snap Integration Guide](https://docs.midtrans.com/docs/snap-snap-integration-guide)
- [Handle Notifications](https://docs.midtrans.com/reference/handle-notifications)

### Pemetaan status

| Midtrans | Dampak aplikasi |
|---|---|
| pending | payment menunggu; registration belum dikonfirmasi |
| settlement | pembayaran berhasil setelah order/nominal diverifikasi |
| capture + fraud accept | berhasil setelah seluruh pemeriksaan lolos |
| capture + fraud challenge/deny | tidak menerbitkan e-ticket |
| expire | payment kedaluwarsa; tindak lanjut kuota mengikuti kebijakan |
| cancel | payment dibatalkan |
| deny | payment gagal |
| refund / partial_refund | catat pengembalian dana; status registration dan e-ticket perlu kebijakan pembatalan yang ditetapkan |

Nilai transaction_status dari Midtrans disimpan terpisah dari status registration. Jangan mereduksi seluruh status gateway ke label paid/gagal tanpa menyimpan status asal.

## 5. Schema dan Integritas

Migration menyediakan users, tickets, registrations, payments, kuota per tanggal, promo codes, catatan keuangan, inventaris lokasi, serta timestamp/admin pencatat check-in pada registrations. Rincian kolom, foreign key, cascade, dan urutan migration tersedia di DATABASE.md. Perubahan check-in memerlukan migration baru; migration tersebut belum diklaim telah diterapkan pada database tujuan.

Foreign key registrations.ticket_id membatasi penghapusan ticket; payments terhubung ke registration dan user. Pastikan payment.user_id sama dengan registration.user_id di service/policy. Unique order_id mencegah order lokal ganda. Transisi kuota dan payment harus dibungkus transaksi database dan mempertimbangkan permintaan bersamaan.

## 6. Keamanan dan Validasi

- Lindungi route admin dengan middleware/authorization di server.
- Terapkan policy/ownership check untuk setiap registration, payment, dan e-ticket pelanggan.
- Validasi quantity sebagai integer positif, ticket aktif, tanggal valid, dan kuota cukup.
- Validasi field sekolah secara kondisional.
- Preview kode redeem hanya tersedia bagi pelanggan yang login; pemesanan sekolah harus dimiliki pelanggan dan telah disetujui. Preview tidak mengunci kode, sehingga checkout harus selalu memvalidasi ulang.
- Jangan menerima harga, role, status pembayaran, atau e-ticket code sebagai nilai tepercaya dari user.
- Verifikasi signature notification dengan Signature Secret Key; cocokkan order dan nominal lokal.
- Batasi payload log; jangan menulis key, token rahasia, atau data kartu.
- Endpoint webhook memerlukan HTTPS pada deployment yang dapat diakses Midtrans.
- Proteksi formulir web dengan mekanisme CSRF Laravel; pengecualian webhook hanya bila diperlukan dan diganti verifikasi signature yang benar.
- Idempotensi mencakup pembaruan status, pemakaian kuota, dan penerbitan e-ticket.
- Route QR check-in hanya tersedia bagi admin; pelanggan hanya melihat QR dan kode e-ticket miliknya sendiri.

## 7. Kinerja dan Observabilitas

Gunakan eager loading pada daftar yang menampilkan relasi, pagination untuk tabel, dan indeks berdasarkan query aktual. Dashboard pelanggan memuat tiket dan pembayaran; jadwal admin memuat pemesan, tiket, serta satu payment terbaru; daftar keuangan memuat registration dan ticket. Catat order ID, payment ID, hasil validasi, dan error yang dapat ditindaklanjuti tanpa rahasia. Status webhook selalu direkonsiliasi melalui API status Midtrans.

## 8. Konfigurasi dan Operasional

- Pisahkan konfigurasi local/test dan production.
- Jaga .env di luar repository; sediakan contoh tanpa nilai rahasia.
- Sandbox menggunakan key dan endpoint Sandbox.
- Verifikasi URL callback/webhook dari dashboard Midtrans.
- Sebelum menjalankan migration, backup database dan periksa status migration.
- Jangan menggunakan migrate:fresh pada database dengan data penting.

