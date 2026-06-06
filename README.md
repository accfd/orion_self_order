# Orion Self Order — Mie Gacoan Replication 🍜🥤

Sistem replikasi **Orion Self Order** digital milik **Mie Gacoan** yang diakses pelanggan melalui pemindaian QR Code di meja outlet. Aplikasi ini dibangun secara khusus untuk kebutuhan Tugas Besar Pemrograman Basis Data (TB PBD) Semester 4.

---

## 🛠️ Stack Teknologi

*   **Backend Framework**: PHP CodeIgniter v4.6.5
*   **Database**: MySQL
*   **Frontend**: HTML5, Vanilla CSS, Bootstrap v5.3, Vanilla JavaScript (Mobile-First responsive)
*   **Session State**: CI4 Session (tamu tanpa login akun, diidentifikasi melalui nomor meja / tipe order)

---

## ✨ Fitur Utama

1.  **Halaman Landing & Validasi Meja**:
    *   Pemilihan tipe pesanan (*Dine In* / *Take Away*).
    *   Validasi nomor meja/pager secara real-time berdasarkan data meja aktif di database outlet terkait.
2.  **Halaman Menu Dinamis**:
    *   Navigasi kategori menu menggunakan scroll tab horizontal minimalis.
    *   Kategori *"Favorit banyak orang!"* diatur dalam scroll horizontal horizontal scrollable cards.
    *   Kategori normal tersusun rapi dalam format grid 2 kolom.
    *   Pembaruan status border oranye dan tombol kuantitas `(-) Qty (+)` asinkron jika menu sudah masuk keranjang.
3.  **Kustomisasi Detail Produk**:
    *   Pilihan paket pendukung (kategori Mie, Dimsum, Minuman) dan opsi packaging (*PAC MIE GACOAN*).
    *   Centang indikator hijau jika kustomisasi wajib sudah terpenuhi.
    *   Input catatan khusus untuk dapur/bar pada masing-masing item.
4.  **Ulasan Belanja & Perhitungan Pajak**:
    *   Kalkulasi subtotal secara langsung tanpa reload halaman.
    *   Penerapan otomatis pajak restoran PB1 (10%).
    *   Fitur pembulatan otomatis khas kasir Gacoan (pembulatan ke kelipatan Rp100 terdekat).
    *   Bottom-sheet modal catatan tambahan transaksi global.
5.  **Penerapan Voucher / Promo**:
    *   Modal input kode voucher terintegrasi database (Gunakan kode promo: `GACOANHEMAT` untuk potongan harga Rp5.000).
6.  **Gerbang Pembayaran Ganda**:
    *   **Pembayaran Online (QRIS)**: Menampilkan QR Code transaksi dinamis, countdown timer aktif 10 menit, dan simulator tombol bayar instan.
    *   **Bayar di Kasir (Tunai)**: Menghasilkan struk transaksi digital belum terbayar, barcode pesanan, dan kode alfabet unik 8-digit (misal: `CLEFLFHD`) untuk dipindai oleh kasir fisik outlet.
7.  **Profil Tamu & Riwayat Transaksi**:
    *   Menu riwayat pemesanan yang melacak histori transaksi berdasarkan nomor WhatsApp pelanggan saat ini.
    *   Modal pengaturan bahasa (Indonesia 🇮🇩 / English 🇬🇧) berbasis session.

---

## ⚙️ Petunjuk Pemasangan Lokal

### 1. Kebutuhan Sistem
*   PHP v8.1 atau lebih tinggi
*   Composer
*   MySQL / MariaDB

### 2. Kloning & Pemasangan Dependensi
Masuk ke direktori proyek lokal Anda di terminal:
```bash
composer install
```

### 3. Konfigurasi Lingkungan (`.env`)
Salin file template `env` menjadi `.env` di direktori utama:
```bash
cp env .env
```
Buka berkas `.env` tersebut dan sesuaikan baris kredensial basis data Anda:
```env
database.default.hostname = localhost
database.default.database = orion_self_order
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
```

### 4. Setup Database
1. Buat database baru bernama `orion_self_order` pada phpMyAdmin / MySQL Client Anda.
2. Impor struktur tabel dan relasi dari file SQL bawaan: [orion_self_order.sql](file:///d:/##%20SEMESTER%204/TB%20PBD/orion_self_order/orion_self_order.sql).
3. Jalankan Database Seeder untuk mengisi data menu, outlet, meja, status, dan voucher:
```bash
php spark db:seed MenuSeeder
```

### 5. Menjalankan Server Lokal
Nyalakan local server development:
```bash
php spark serve
```
Buka tautan berikut pada browser Anda untuk mensimulasikan scan QR meja dari outlet Padang Khatib:
👉 **[http://localhost:8080/?scrt=1](http://localhost:8080/?scrt=1)**

---

## 📂 Struktur Folder Utama
```
orion_self_order/
├── app/
│   ├── Config/          # Konfigurasi Aplikasi & Rute (Routes.php)
│   ├── Controllers/     # Logika Kontroler Utama (Order.php)
│   ├── Database/        # Seeders & Migrasi (MenuSeeder.php)
│   ├── Models/          # Model Relasi Database (TransaksiModel, dll)
│   └── Views/
│       └── order/       # Halaman HTML & Logic (landing, menu, detail, cart, payment, qris, summary, profile)
├── public/
│   └── assets/          # Aset Gambar, Logo, dan CSS
├── orion_self_order.sql # Skema Dump Database Fisik
└── README.md            # Dokumentasi Proyek
```
