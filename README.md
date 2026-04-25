# UMKM Food

A simple PHP web app for ordering food, built with Bootstrap and PHP session cart functionality.

## Fitur

- Halaman beranda sederhana
- Daftar menu dengan tombol tambah ke keranjang
- Keranjang belanja dengan daftar item dan total harga
- Checkout dengan form nama dan alamat
- Penyimpanan pesanan ke database MySQL

## Struktur Proyek

- `index.php` - Halaman utama
- `menu.php` - Daftar menu dan form penambahan ke keranjang
- `cart.php` - Tampilan keranjang dan hapus item
- `checkout.php` - Form checkout dan ringkasan pesanan
- `config/database.php` - Koneksi MySQL
- `data/menu.php` - Data menu makanan/minuman
- `assets/css/style.css` - Styling custom

## Persiapan

1. Pastikan XAMPP sudah terpasang dan Apache + MySQL berjalan.
2. Tempatkan folder `umkm_food` di dalam folder `htdocs`.
3. Buka browser dan akses `http://localhost/umkm_food/`.

## Konfigurasi Database

Database default diset ke:

- Host: `localhost`
- User: `root`
- Password: `""` (kosong)
- Database: `umkm_food`

Buat database dan tabel `orders` dengan SQL berikut:

```sql
CREATE DATABASE IF NOT EXISTS umkm_food;
USE umkm_food;

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    alamat TEXT NOT NULL,
    total INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

Jika ingin mengubah konfigurasi MySQL, edit `config/database.php`.

## Cara Pakai

1. Buka `http://localhost/umkm_food/`.
2. Klik tombol `Lihat Menu` untuk melihat daftar makanan dan minuman.
3. Tambahkan item ke keranjang dengan tombol `Tambah`.
4. Buka `Keranjang` untuk melihat item dan total harga.
5. Klik `Checkout`, isi nama dan alamat, lalu submit.

## Catatan

- Data menu disimpan di `data/menu.php`, sehingga menambah atau mengubah menu dapat dilakukan langsung di file tersebut.
- Keranjang menggunakan `$_SESSION`, jadi item akan hilang saat sesi berakhir atau setelah checkout.
- Pastikan tabel `orders` sudah dibuat agar checkout dapat menyimpan pesanan.
