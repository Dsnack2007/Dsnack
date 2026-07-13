# Sistem Informasi Penjualan Toko D'Snack

Sistem E-Commerce berbasis web untuk penjualan makanan ringan tradisional menggunakan PHP Native dan Bootstrap 5.

## 📋 Fitur Utama

### Untuk Customer:
- ✅ Registrasi dan Login
- ✅ Melihat katalog produk
- ✅ Pencarian dan filter produk berdasarkan kategori
- ✅ Keranjang belanja
- ✅ Checkout dan pemesanan
- ✅ Riwayat pesanan
- ✅ Manajemen profil

### Untuk Admin:
- ✅ Dashboard dengan statistik
- ✅ Manajemen produk (CRUD)
- ✅ Manajemen kategori
- ✅ Manajemen pesanan & update status
- ✅ Manajemen pelanggan
- ✅ Laporan penjualan

## 🛠️ Teknologi

- **Backend:** PHP Native
- **Frontend:** HTML5, CSS3, Bootstrap 5
- **Database:** MySQL
- **Icons:** Bootstrap Icons
- **Font:** Google Fonts (Poppins)

## 📁 Struktur Folder

```
dsnack/
├── admin/                  # Panel Admin
│   ├── index.php          # Dashboard
│   ├── products.php       # Manajemen Produk
│   ├── product-add.php    # Tambah Produk
│   ├── categories.php     # Manajemen Kategori
│   ├── orders.php         # Manajemen Pesanan
│   ├── customers.php      # Manajemen Pelanggan
│   └── reports.php        # Laporan Penjualan
├── includes/
│   ├── config.php         # Konfigurasi & Koneksi DB
│   ├── header.php         # Header Template
│   └── footer.php         # Footer Template
├── uploads/
│   └── products/          # Upload gambar produk
├── index.php              # Halaman Utama
├── login.php              # Login
├── register.php           # Registrasi
├── logout.php             # Logout
├── products.php           # Daftar Produk
├── product-detail.php     # Detail Produk
├── cart.php               # Keranjang Belanja
├── cart-action.php        # Aksi Keranjang
├── checkout.php           # Checkout
├── orders.php             # Daftar Pesanan User
├── order-detail.php       # Detail Pesanan
├── profile.php            # Profil User
├── about.php              # Tentang Kami
├── database.sql           # Database Schema
└── README.md              # Dokumentasi
```

## 🚀 Instalasi

### Prasyarat:
- XAMPP / WAMP / LAMP Stack
- PHP 8.0 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi

### Langkah Instalasi:

1. **Clone atau download** proyek ini ke folder `htdocs` (XAMPP):
   ```bash
   cd C:/xampp/htdocs
   # Copy folder dsnack ke sini
   ```

2. **Buat Database:**
   - Buka phpMyAdmin (http://localhost/phpmyadmin)
   - Buat database baru bernama `db_dsnack`
   - Import file `database.sql`

3. **Konfigurasi Database:**
   Edit file `includes/config.php` jika perlu:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');  // Sesuaikan password MySQL
   define('DB_NAME', 'db_dsnack');
   ```

4. **Akses Website:**
   - Frontend: http://localhost/dsnack
   - Admin Panel: http://localhost/dsnack/admin

## 👤 Akun Default

### Admin:
- **Username:** admin
- **Password:** admin

### Customer:
- **Username:** user
- **Password:** user

## 📊 Struktur Database

### Tabel Utama:
1. **users** - Data pengguna (admin & customer)
2. **kategori** - Kategori produk
3. **barang** - Data produk/barang
4. **keranjang** - Keranjang belanja
5. **pemesanan** - Data pesanan
6. **detail_pemesanan** - Detail item pesanan
7. **penjualan** - Record transaksi selesai
8. **pembelian** - Data pembelian dari supplier
9. **detail_pembelian** - Detail pembelian

## 🎨 Screenshot

### Halaman Utama
- Hero section dengan banner promosi
- Statistik toko
- Kategori produk
- Produk terbaru

### Panel Admin
- Dashboard dengan statistik real-time
- Manajemen produk dengan gambar
- Update status pesanan
- Laporan penjualan dengan filter tanggal

## 📝 Fitur Berdasarkan Paper TA

Sistem ini dibangun berdasarkan analisis paper Tugas Akhir Toko D'Snack dengan fitur:

1. **Use Case User:** Login, Logout, Browse Products, Cart, Checkout
2. **Use Case Master:** Register, Entry Data Barang, Entry Data Pelanggan
3. **Use Case Transaksi:** Entry Pemesanan, Entry Penjualan, Cetak Nota
4. **Use Case Laporan:** Cetak Laporan Penjualan, Laporan Stok

## 🔒 Keamanan

- Password di-hash menggunakan `password_hash()` PHP
- Input di-escape untuk mencegah SQL Injection
- Session management untuk autentikasi
- Role-based access control (Admin/Customer)

## 📄 Lisensi

Proyek ini dibuat untuk keperluan akademis (Kuliah Kerja Praktek).

---

**Toko D'Snack** - Makanan Ringan Tradisional Berkualitas Sejak 2007
