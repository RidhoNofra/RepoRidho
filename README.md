# CRUD Buah Sekolah (PHP + SQLite)

Project ini dibuat untuk memenuhi tugas CRUD Web Programming dengan fitur tambahan e-commerce sederhana (halaman **BELI**) dan autentikasi role (**admin** & **user**).

## Fitur Utama
- Login/logout + role-based access.
- Admin: Create, Read, Update, Delete (soft delete + undo) data barang/buah.
- User non-admin: read-only data barang.
- Halaman BELI dengan katalog + upload gambar produk.
- Jika stok kosong akan tampil label **Stock habis**.
- Perhitungan total harga realtime berdasarkan jumlah barang yang dipilih.
- Database SQLite dengan prepared statements, foreign key, dan transaksi checkout.

## Akun Default
- Admin: `admin` / `admin123`
- User: `siswa` / `siswa123`

## Menjalankan Aplikasi
```bash
php -S 0.0.0.0:8000
```
Lalu buka `http://localhost:8000`.

## Struktur File Penting
- `db.php` → koneksi + inisialisasi database.
- `functions.php` → helper auth, flash message, upload image.
- `products.php`, `product_form.php` → CRUD barang.
- `beli.php`, `order_submit.php` → fitur pembelian.
- `partials/layout.php`, `app.css` → UI layout & styling.

## Testing Dasar
- Validasi sintaks PHP (`php -l`) seluruh file utama.
