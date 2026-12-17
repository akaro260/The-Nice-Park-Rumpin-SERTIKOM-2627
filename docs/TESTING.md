# Dokumentasi Pengujian
## Sertikom – The Nice Park Rumpin

## 1. Tujuan

Pengujian membuktikan alur autentikasi, role, kepemilikan data, kuota, harga server-side, persetujuan sekolah, webhook Midtrans, dan e-ticket. Jangan menandai skenario lulus tanpa eksekusi dan bukti hasil.

## 2. Jenis Pengujian

| Jenis | Cakupan |
|---|---|
| Unit | Perhitungan total, pemetaan status, logika kecil |
| Feature | HTTP, autentikasi, validasi, akses admin/customer, pemesanan |
| Database | Migration, foreign key, unique key, kuota, integritas relasi |
| Integrasi | Snap Sandbox, signature, payload notifikasi, status transaksi |
| Responsif dan aksesibilitas | Breakpoint, keyboard, fokus, label, kontras, status tekstual |

Project menggunakan Pest. Jalankan pengujian hanya pada environment lokal/test dan jangan gunakan kredensial Production.

## 3. Matriks Skenario

| ID | Area | Skenario | Hasil yang diharapkan |
|---|---|---|---|
| TC-01 | Auth | Registrasi valid | Akun dibuat dengan role pelanggan yang benar |
| TC-02 | Auth | Email sudah digunakan | Validasi menolak |
| TC-03 | Auth | Login valid | Sesi terbentuk |
| TC-04 | Auth | Password salah | Akses ditolak |
| TC-05 | Auth | Logout | Sesi berakhir |
| TC-06 | Akses | Customer membuka URL admin | Ditolak oleh server |
| TC-07 | Akses | Admin membuka halaman admin | Diizinkan |
| TC-08 | Akses | Customer membuka registration/payment user lain | Ditolak |
| TC-09 | Katalog | Pengunjung membuka katalog | Produk aktif tampil |
| TC-10 | Katalog | Membuka detail produk | Harga dan ketentuan sesuai data |
| TC-11 | Booking | Membuat pesanan valid | Registration terhubung ke user dan ticket |
| TC-12 | Booking | Quantity nol, negatif, atau bukan integer | Validasi menolak |
| TC-13 | Harga | Browser mengubah harga/total | Server tetap menghitung dari database |
| TC-14 | Booking | Memesan produk nonaktif | Ditolak |
| TC-15 | Kuota | Kuota tidak mencukupi | Ditolak tanpa membuat kuota negatif |
| TC-16 | Kuota | Dua permintaan merebut kuota terakhir bersamaan | Maksimal satu yang berhasil |
| TC-17 | Katalog | Menggunakan filter | Hasil sesuai filter dan produk aktif |
| TC-18 | Sekolah | Pengajuan dengan data lengkap | Data rombongan tersimpan |
| TC-19 | Sekolah | Data wajib atau jumlah peserta tidak valid | Validasi menolak |
| TC-20 | Sekolah | Admin menyetujui | Status registration berubah sesuai alur |
| TC-21 | Sekolah | Admin menolak tanpa alasan | Ditolak bila alasan diwajibkan |
| TC-22 | Sekolah | Pengajuan ditolak mencoba membayar | Transaksi tidak dibuat |
| TC-23 | Sekolah | Pengajuan belum disetujui mencoba membayar | Transaksi tidak dibuat |
| TC-24 | Akses | Customer mencoba menyetujui pengajuan sendiri | Ditolak |
| TC-25 | Midtrans | Membuat transaksi Snap Sandbox | Token/URL tersimpan pada order lokal |
| TC-26 | Webhook | Signature tidak valid | Status tidak berubah |
| TC-27 | Webhook | Order ID tidak dikenal | Ditolak/dicatat tanpa membuat payment |
| TC-28 | Webhook | Nominal berbeda dari record lokal | Tidak dianggap berhasil |
| TC-29 | Webhook | Status pending | Registration belum confirmed dan e-ticket belum terbit |
| TC-30 | Webhook | Settlement terverifikasi | Payment sukses dan proses konfirmasi berjalan |
| TC-31 | Webhook | Capture dengan fraud accept | Berhasil jika pemeriksaan lain lolos |
| TC-32 | Webhook | Capture dengan fraud challenge/deny | Tidak sukses |
| TC-33 | Webhook | Expire, cancel, atau deny | Status sesuai; e-ticket tidak diterbitkan |
| TC-34 | Webhook | Notifikasi yang sama dikirim ulang | Tidak membuat payment/kuota/e-ticket ganda |
| TC-35 | Webhook | Notifikasi valid diterima atau pelanggan memeriksa status transaksi | Backend meminta status order terbaru ke Midtrans; respons API menentukan status payment |
| TC-36 | E-ticket | Payment sukses terverifikasi | Kode unik dan waktu terbit tersimpan satu kali |
| TC-37 | E-ticket | Payment belum sukses | E-ticket tidak tersedia |
| TC-38 | Akses | Customer membuka e-ticket user lain | Ditolak |
| TC-39 | Admin | Menambah atau mengubah ticket | Data tervalidasi dan tersimpan |
| TC-40 | Admin | Menghapus ticket yang direferensikan | Foreign key membatasi; nonaktifkan sebagai alternatif |
| TC-41 | Admin | Filter registration/payment | Hasil sesuai status yang dipilih |
| TC-42 | UI | Form pada ponsel | Field dan aksi utama berada dalam viewport |
| TC-43 | Aksesibilitas | Navigasi keyboard | Fokus terlihat dan aksi utama dapat digunakan |
| TC-44 | UI | Status memakai warna | Label teks tetap menjelaskan status |
| TC-45 | Keamanan | Input berbahaya | Validasi/escaping mencegah eksekusi |
| TC-46 | Keamanan | Form web tanpa token CSRF | Ditolak sesuai perlindungan Laravel |
| TC-47 | Diskon admin | Admin menyimpan diskon persentase atau nominal yang valid | Konfigurasi tersimpan pada produk yang dipilih |
| TC-48 | Diskon admin | Persentase nol/100 atau lebih, nominal sama dengan/melebihi harga normal, atau hasil di bawah Rp1 | Validasi menolak konfigurasi |
| TC-49 | Diskon admin | Tanggal mulai melewati tanggal akhir | Validasi menolak rentang |
| TC-50 | Diskon | Periksa tanggal mulai dan akhir, diskon nonaktif, sebelum mulai, dan setelah akhir | Batas tanggal inklusif berlaku di `Asia/Jakarta`; harga normal dipakai saat promo nonaktif atau di luar rentang |
| TC-51 | Katalog | Produk dengan diskon aktif ditampilkan | Harga normal, harga setelah diskon, dan label promo sesuai hitungan backend |
| TC-52 | Harga umum | Pesan beberapa tiket dengan diskon nominal dan ubah nominal di browser | Potongan diterapkan per tiket dan total dihitung backend |
| TC-53 | Paket sekolah | Checkout setelah pengajuan disetujui saat promo aktif | Potongan nominal diterapkan sekali pada harga paket, bukan per peserta; tanggal pengajuan tidak mengunci promo |
| TC-54 | Snapshot | Ubah harga atau konfigurasi diskon setelah payment dibuat | Rincian payment dan riwayat transaksi tetap memakai snapshot |
| TC-55 | Midtrans | Payment memakai harga diskon dan webhook mengirim nominal berbeda | `gross_amount` berisi total akhir; nominal webhook yang tidak cocok tidak dianggap berhasil |
| TC-56 | Payment | Promo berakhir saat payment masih menunggu, lalu payment kedaluwarsa dan dicoba lagi | Payment lama mempertahankan snapshot sampai kedaluwarsa; percobaan baru menghitung harga terbaru |
| TC-57 | Diskon | Persentase menghasilkan nilai pecahan Rupiah | Harga per unit dibulatkan ke Rupiah terdekat dengan aturan half-up, konsisten pada katalog dan checkout |
| TC-58 | Redeem admin | Admin membuat kode, mengubah status aktif, dan mencoba duplikat atau input tidak valid | Kode dinormalisasi huruf kapital, unik, valid, dan hanya admin dapat mengelolanya |
| TC-59 | Redeem tiket umum | Pelanggan memasukkan kode saat memesan produk yang juga punya diskon produk | Kode menggantikan promo produk; snapshot payment menyimpan kode dan harga yang dihitung server |
| TC-60 | Redeem sekolah | Pelanggan memasukkan kode saat checkout setelah persetujuan admin | Potongan nominal berlaku sekali untuk satu pengajuan, bukan per peserta, dan menggantikan promo produk |
| TC-61 | Redeem payment | Kode direservasi ketika payment pending lalu payment expire | Kode dilepaskan dan dapat digunakan pada percobaan payment baru |
| TC-62 | Redeem validasi | Potongan kode nominal sama dengan atau lebih besar dari harga produk | Checkout menolak kode tanpa membuat registration atau payment |
| TC-63 | Redeem konfigurasi | Jenis diskon tersimpan tidak dikenal | Checkout menolak kode dan tidak membuat registration atau payment |
| TC-64 | Keuangan | Ringkasan periode menggabungkan payment terverifikasi dan pemasukan manual, serta mengecualikan payment pending | Total pemasukan dan selisih sesuai data periode |
| TC-65 | Keuangan | Admin menambah, mengubah, dan menghapus catatan pemasukan atau pengeluaran | Data tervalidasi dan perubahan tersimpan |
| TC-66 | Inventaris | Admin menambah dan mengubah barang lokasi | Nama, kategori, satuan, stok, modal, harga jual, dan status tersimpan |
| TC-67 | Inventaris | Admin menghapus barang yang masih memiliki stok | Penghapusan ditolak sampai stok dicatat menjadi nol |
| TC-68 | Akses | Tamu atau customer membuka halaman keuangan dan inventaris | Tamu diarahkan ke login; customer ditolak |
| TC-69 | Ekspor keuangan | Admin mengekspor rentang tanggal ke Excel | Workbook berisi ringkasan, semua pembayaran terverifikasi, dan catatan manual yang sesuai filter |
| TC-70 | Ekspor keuangan | Rentang tanggal terbalik atau pengguna tidak berwenang meminta ekspor | Validasi menolak rentang; tamu/customer tidak dapat mengunduh |
| TC-71 | Ekspor keuangan | Kategori atau keterangan manual diawali karakter formula Excel | Nilai diekspor sebagai teks, bukan formula |
| TC-72 | Payment status | Beberapa payment terhubung ke satu registration | Pemeriksaan memakai payment terbaru dan meminta status order ke Midtrans |
| TC-73 | Webhook | `transaction_status` di payload berbeda dari status API Midtrans | Backend memakai status API setelah signature notification diverifikasi |
| TC-74 | E-ticket QR | Pelanggan membuka e-ticket setelah pembayaran terverifikasi | QR lokal ditampilkan bersama kode teks cadangan |
| TC-75 | Check-in | Admin mengonfirmasi e-ticket valid pada tanggal kunjungan | Seluruh pesanan ditandai check-in satu kali; GET tidak mengubah status dan pemindaian ulang tidak menggandakan check-in |
| TC-76 | Check-in | Pembayaran belum terverifikasi, e-ticket belum terbit, atau tanggal tidak sesuai | Check-in ditolak dan status tetap tidak berubah |
| TC-77 | Check-in | Tamu atau customer membuka halaman validasi / mengirim konfirmasi | Tamu diarahkan ke login; customer ditolak; data check-in tidak berubah |
| TC-78 | Redeem preview | Pelanggan memeriksa kode pada tiket umum dengan jumlah lebih dari satu | Diskon dan total estimasi dihitung dari database, kode tidak direservasi, kode tidak tersedia ditolak, dan produk nonaktif tidak dapat diperiksa |
| TC-79 | Redeem preview | Pemilik menguji kode pada paket sekolah yang disetujui | Diskon diterapkan sekali per pengajuan; pelanggan lain dan pengajuan yang belum disetujui ditolak |
| TC-80 | Jadwal admin | Admin memilih hari ini, besok, atau minggu kalender berikutnya | Hanya pemesanan pada tanggal kunjungan yang dipilih ditampilkan; minggu depan mencakup Senin sampai Minggu dan status pembayaran terbaru terlihat |
| TC-81 | Jadwal admin | Tamu/customer membuka halaman jadwal atau memilih periode tidak dikenal | Tamu diarahkan ke login, customer ditolak, dan periode tidak valid ditolak |
| TC-82 | Produk | Admin menghapus produk yang memiliki pesanan | Produk dihapus dari katalog tanpa menghapus registration, kuota, atau gambar; relasi produk pada riwayat tetap tersedia |
| TC-83 | Paket sekolah | Produk dihapus setelah pengajuan sekolah tercatat | Pengajuan dan checkout yang sudah disetujui tetap dapat diproses serta status pembayarannya dapat disinkronkan |
| TC-84 | Jadwal admin | Admin memilih tanggal kunjungan spesifik atau format tanggal tidak valid | Hanya pesanan pada tanggal tersebut ditampilkan; tanggal pilihan mengesampingkan periode cepat dan format tidak valid ditolak |

## 4. Pengujian Midtrans

- Gunakan akun, API key, dan endpoint Sandbox.
- Aplikasi saat ini mengarahkan browser ke `redirect_url` dari Snap API; tidak memakai Snap.js di browser.
- Server Key, Read Server Key, dan Signature Secret Key tidak boleh masuk ke browser, log, screenshot, atau repository.
- Webhook lokal memerlukan endpoint HTTPS yang dapat dijangkau Midtrans, misalnya tunnel yang disetujui tim.
- Uji pembayaran sukses, pending, gagal, expired, fraud challenge, serta notifikasi berulang.
- Catat order ID dan status tanpa menyimpan secret.
- Redirect pelanggan hanya mengubah tampilan; webhook/status server menentukan hasil pembayaran.

Ikuti mekanisme signature yang berlaku untuk akun Midtrans. Per 28 Oktober 2026, integrasi handler sendiri memakai Signature Secret Key terpisah untuk memverifikasi signature notification; Server Key dipakai untuk API authorization. Rincian ada di TECHNICAL.md.

## 5. Pencatatan Hasil

Catat commit/build, environment (local/Sandbox), waktu, status, bukti non-rahasia, dan tindak lanjut. Status yang digunakan: Pass, Fail, Not Tested.

| Rentang ID | Status terakhir | Catatan |
|---|---|---|
| TC-01 sampai TC-46 | Belum dipetakan per kasus | Beberapa alur dicakup oleh suite otomatis; status baris individual tidak diklaim tanpa pemetaan test yang spesifik. |
| TC-47 sampai TC-54 | Pass (otomatis) | Dicakup oleh `tests/Feature/CatalogAndBookingTest.php`: CRUD diskon, validasi, periode, katalog, checkout, dan snapshot. |
| TC-55 | Not Tested | Belum ada skenario khusus nominal webhook yang berbeda untuk payment diskon. |
| TC-56 | Pass (otomatis) | Skenario payment sekolah kedaluwarsa lalu checkout ulang dengan harga terbaru di `tests/Feature/CatalogAndBookingTest.php`. |
| TC-57 | Pass (otomatis) | Pembulatan persentase half-up diverifikasi di katalog dan nominal checkout pada `tests/Feature/CatalogAndBookingTest.php`. |
| TC-58 sampai TC-63 | Pass (otomatis) | Dicakup oleh `tests/Feature/CatalogAndBookingTest.php`: akses admin, normalisasi dan validasi termasuk konfigurasi rusak, penerapan untuk tiket umum/sekolah, reservasi, konsumsi setelah settlement, dan pelepasan setelah expire. |
| TC-64 sampai TC-68 | Pass (otomatis) | Dicakup oleh `tests/Feature/AdminFinanceInventoryTest.php`: perhitungan pemasukan terverifikasi, CRUD catatan manual, validasi inventaris, perlindungan stok saat hapus, dan otorisasi admin. |
| TC-69 sampai TC-71 | Pass (otomatis) | `tests/Feature/AdminFinanceInventoryTest.php` memeriksa isi workbook, filter tanggal, akses admin, validasi rentang, serta escaping teks yang bisa dianggap formula. |
| TC-72 sampai TC-73 | Pass (otomatis) | `tests/Feature/CatalogAndBookingTest.php` memeriksa pilihan payment terbaru dan memastikan status notifikasi tidak menggantikan hasil pemeriksaan API Midtrans. |
| TC-74 sampai TC-77 | Pass (otomatis) | `tests/Feature/AdminTicketCheckInTest.php` mencakup QR e-ticket, check-in pesanan multi-tiket, GET tanpa mutasi, duplikasi, pembayaran/tanggal/e-ticket tidak valid, serta pembatasan akses admin. |
| TC-78 sampai TC-84 | Pass (otomatis) | Dicakup oleh `tests/Feature/CatalogAndBookingTest.php` dan `tests/Feature/AdminBookingScheduleTest.php`: preview harga server-side tanpa reservasi, kepemilikan paket sekolah, filter jadwal periode dan tanggal pilihan, validasi tanggal, akses admin, serta soft delete yang mempertahankan riwayat dan alur sekolah yang sudah disetujui. |

**Bukti eksekusi terbaru:** `php artisan test --compact` pada 2 Desember 2026 lulus dengan 68 test dan 583 assertion; `npm run build` juga berhasil. Pengujian Midtrans memakai mock dan tidak menguji koneksi Sandbox langsung. Migration soft delete produk belum diverifikasi pada database tujuan dan harus diterapkan sebelum fitur hapus dipakai di sana.

Pengguna sebelumnya melaporkan pengujian manual pada UI browser, migration MySQL, dan Midtrans Sandbox. Hasilnya belum dikonfirmasi, jadi dokumentasi ini tidak mencatatnya sebagai lulus.

## 6. Kriteria Penerimaan

Rilis dapat diajukan setelah skenario prioritas tinggi berjalan, tidak ada bug kritis, role dan ownership terbukti, nominal berasal dari server, webhook valid dan idempoten, serta e-ticket hanya terbit pada pembayaran berhasil. Catat kegagalan dan hasil ulang sebelum menyatakan skenario lulus.

