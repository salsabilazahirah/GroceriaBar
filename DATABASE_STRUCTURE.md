# 📊 STRUKTUR DATABASE - GROCERIA JUICE BAR

## Database: `sertifikasi`

---

## 📋 DAFTAR TABEL

### 1. **users** - Tabel User (Admin & Customer)
Menyimpan data user (admin dan customer)

| Kolom | Tipe | Deskripsi |
|-------|------|-----------|
| `id` | bigint (PK) | ID unik user |
| `name` | varchar(255) | Nama lengkap user |
| `email` | varchar(255) | Email (unique) |
| `password` | varchar(255) | Password (hashed) |
| `role` | varchar(50) | Role: 'admin' atau 'user' |
| `created_at` | timestamp | Waktu registrasi |
| `updated_at` | timestamp | Waktu update terakhir |

**Data Default:**
- Admin: `admin@groceria.com` / Password: `123`

---

### 2. **products** - Tabel Produk Juice
Menyimpan data menu juice (sayur dan buah)

| Kolom | Tipe | Deskripsi |
|-------|------|-----------|
| `id` | bigint (PK) | ID unik produk |
| `name` | varchar(255) | Nama juice |
| `description` | text | Deskripsi produk |
| `price` | decimal(10,2) | Harga asli |
| `discount` | int | Diskon dalam persen (0-100) |
| `category` | varchar(100) | Kategori: 'Vegetables' atau 'Fruits' |
| `image` | varchar(255) | Path gambar di storage |
| `is_active` | boolean | Status aktif (1) atau tidak (0) |
| `created_at` | timestamp | Waktu dibuat |
| `updated_at` | timestamp | Waktu update terakhir |

**Data Default (10 Produk Juice):**
1. Carrot Juice - Rp 25,000 (10% OFF) - Vegetables
2. Tomato Juice - Rp 20,000 (15% OFF) - Vegetables  
3. Spinach Green Juice - Rp 22,000 (0% OFF) - Vegetables
4. Beetroot Juice - Rp 28,000 (20% OFF) - Vegetables
5. Cucumber Mint Juice - Rp 18,000 (10% OFF) - Vegetables
6. Orange Juice - Rp 23,000 (15% OFF) - Fruits
7. Apple Juice - Rp 24,000 (10% OFF) - Fruits
8. Watermelon Juice - Rp 20,000 (0% OFF) - Fruits
9. Mango Juice - Rp 26,000 (20% OFF) - Fruits
10. Strawberry Juice - Rp 30,000 (25% OFF) - Fruits

---

### 3. **orders** - Tabel Order/Pesanan
Menyimpan data order dari customer

| Kolom | Tipe | Deskripsi |
|-------|------|-----------|
| `id` | bigint (PK) | ID unik order |
| `user_id` | bigint (FK) | ID user yang order |
| `order_number` | varchar(50) | Nomor order unik (ORD-YYYYMMDD-XXXXX) |
| `total_amount` | decimal(10,2) | Total harga order |
| `status` | varchar(50) | Status: pending, processing, shipped, completed, cancelled |
| `payment_status` | varchar(50) | Status payment: pending, paid, failed, refunded |
| `payment_method` | varchar(50) | Metode: cod, transfer, ewallet |
| `shipping_address` | text | Alamat pengiriman |
| `notes` | text | Catatan customer (optional) |
| `created_at` | timestamp | Waktu order dibuat |
| `updated_at` | timestamp | Waktu update terakhir |

**Relasi:**
- `user_id` → `users.id` (User yang membuat order)

---

### 4. **order_items** - Tabel Item Order (Detail Pesanan)
Menyimpan detail produk dalam setiap order

| Kolom | Tipe | Deskripsi |
|-------|------|-----------|
| `id` | bigint (PK) | ID unik item |
| `order_id` | bigint (FK) | ID order |
| `product_id` | bigint (FK) | ID produk juice |
| `quantity` | int | Jumlah qty |
| `price` | decimal(10,2) | Harga per item (sudah termasuk diskon) |
| `subtotal` | decimal(10,2) | Total harga (price × quantity) |
| `created_at` | timestamp | Waktu dibuat |
| `updated_at` | timestamp | Waktu update terakhir |

**Relasi:**
- `order_id` → `orders.id` (Order mana)
- `product_id` → `products.id` (Produk apa)

---

## 🔄 RELASI ANTAR TABEL

```
users (1) ────── (N) orders
                       │
                       │ (1)
                       │
                       ├─── (N) order_items
                       │
products (1) ──────────┘ (N)
```

### Penjelasan:
1. **User → Orders**: Satu user bisa punya banyak order
2. **Order → Order Items**: Satu order bisa punya banyak item
3. **Product → Order Items**: Satu produk bisa ada di banyak order

---

## 🎯 FLOW SISTEM

### 1. **Customer Checkout Juice:**
```
1. Customer pilih juice di homepage
2. Klik "Add to Cart" → Data disimpan di SESSION (bukan database dulu)
3. Customer ke halaman Cart → Lihat semua item
4. Customer klik "Checkout"
5. Isi form: alamat pengiriman, metode pembayaran, notes
6. Klik "Place Order"
7. Sistem:
   - Buat record baru di tabel `orders`
   - Buat record di tabel `order_items` untuk setiap produk
   - Hapus data cart dari session
   - Redirect ke halaman sukses
```

### 2. **Admin Lihat Order:**
```
1. Admin login (admin@groceria.com / 123)
2. Masuk ke Admin Dashboard
3. Klik menu "Orders"
4. Lihat semua order dari customer
5. Bisa update status order dan payment status
```

---

## 📝 CONTOH QUERY

### Cek Total Order:
```sql
SELECT COUNT(*) as total_orders FROM orders;
```

### Cek Revenue (Order yang sudah dibayar):
```sql
SELECT SUM(total_amount) as total_revenue 
FROM orders 
WHERE payment_status = 'paid';
```

### Lihat Order dengan Detail Customer:
```sql
SELECT 
    o.order_number,
    u.name as customer_name,
    u.email,
    o.total_amount,
    o.status,
    o.created_at
FROM orders o
JOIN users u ON o.user_id = u.id
ORDER BY o.created_at DESC;
```

### Lihat Detail Order dengan Item:
```sql
SELECT 
    o.order_number,
    p.name as product_name,
    oi.quantity,
    oi.price,
    oi.subtotal
FROM order_items oi
JOIN orders o ON oi.order_id = o.id
JOIN products p ON oi.product_id = p.id
WHERE o.id = 1;
```

---

## ⚙️ CARA SETUP DATABASE

### 1. **Buat Database:**
```sql
CREATE DATABASE sertifikasi;
```

### 2. **Config Database di .env:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sertifikasi
DB_USERNAME=root
DB_PASSWORD=
```

### 3. **Jalankan Migration:**
```bash
php artisan migrate
```

### 4. **Seed Data (Admin + Produk):**
```bash
php artisan db:seed --class=AdminSeeder
```

### 5. **Buat Storage Link (untuk gambar):**
```bash
php artisan storage:link
```

---

## ✅ TESTING FLOW LENGKAP

### Test sebagai Customer:
1. Register akun baru
2. Login
3. Browse produk juice
4. Add to Cart beberapa produk
5. Lihat Cart
6. Checkout dengan isi alamat
7. Cek halaman "My Orders"

### Test sebagai Admin:
1. Login: `admin@groceria.com` / `123`
2. Lihat Dashboard (statistik)
3. Lihat semua Orders
4. Update status order
5. Manage Products (CRUD)

---

## 📊 STATUS YANG TERSEDIA

### Order Status:
- `pending` - Order baru masuk
- `processing` - Sedang diproses
- `shipped` - Sudah dikirim
- `completed` - Selesai
- `cancelled` - Dibatalkan

### Payment Status:
- `pending` - Belum dibayar
- `paid` - Sudah dibayar
- `failed` - Pembayaran gagal
- `refunded` - Sudah di-refund

### Payment Method:
- `cod` - Cash on Delivery
- `transfer` - Bank Transfer
- `ewallet` - E-Wallet (GoPay, OVO, DANA)

---

## 🎉 KESIMPULAN

Database sudah **LENGKAP dan SIAP DIGUNAKAN** dengan:
- ✅ 4 Tabel utama (users, products, orders, order_items)
- ✅ Relasi yang benar antar tabel
- ✅ Data default (1 admin, 10 produk juice)
- ✅ Session-based cart untuk performa
- ✅ Order management system
- ✅ Admin panel untuk monitoring

**Sistem sudah berfungsi penuh dari customer checkout sampai admin monitoring!** 🚀
