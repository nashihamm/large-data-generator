# E-commerce Data Generator

Aplikasi Laravel untuk menghasilkan data simulasi e-commerce yang realistis dalam skala besar. Aplikasi ini dapat menghasilkan hingga 5 juta row data dengan struktur relational PostgreSQL yang kompleks.

## 🚀 Fitur Utama

- **Scalable Data Generation**: Mendukung generasi data dari skala kecil hingga massive (5M+ rows)
- **Realistic Data**: Menggunakan Faker untuk menghasilkan data yang realistis
- **Relational Structure**: Struktur database yang kompleks dengan foreign key constraints
- **Batch Processing**: Optimasi performa dengan batch insert
- **Progress Tracking**: Real-time progress bar untuk monitoring
- **Flexible Configuration**: Multiple scale options dan custom parameters

## 📊 Struktur Database

### Tabel yang Digenerate:
- **users** - Data pengguna
- **addresses** - Alamat pengguna (1:many dengan users)
- **categories** - Kategori produk
- **products** - Data produk
- **product_variants** - Varian produk (warna, ukuran, dll)
- **product_category** - Relasi many-to-many produk dan kategori
- **orders** - Data pesanan
- **order_items** - Item dalam pesanan
- **payments** - Data pembayaran
- **shippings** - Data pengiriman

### Relasi Database:
```
users (1) -> (many) addresses
users (1) -> (many) orders
orders (1) -> (many) order_items
orders (1) -> (1) payments
orders (1) -> (1) shippings
products (1) -> (many) product_variants
products (many) -> (many) categories
order_items (many) -> (1) product_variants
```

## 🛠️ Instalasi

1. **Clone dan Setup Project**
```bash
cd ecommerce-data-generator
composer install
cp .env.example .env
php artisan key:generate
```

2. **Konfigurasi Database PostgreSQL**
Edit file `.env`:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=ecommerce_data
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

3. **Buat Database**
```sql
CREATE DATABASE ecommerce_data;
```

4. **Jalankan Migration**
```bash
php artisan migrate
```

## 🎯 Cara Penggunaan

### 1. Menggunakan Artisan Command (Recommended)

#### Skala Predefined:
```bash
# Small scale (1K users, 500 products, 2K orders)
php artisan ecommerce:generate-data --scale=small

# Medium scale (10K users, 5K products, 50K orders)
php artisan ecommerce:generate-data --scale=medium

# Large scale (100K users, 50K products, 500K orders)
php artisan ecommerce:generate-data --scale=large

# Massive scale (1M users, 100K products, 5M orders)
php artisan ecommerce:generate-data --scale=massive
```

#### Custom Parameters:
```bash
# Custom jumlah data
php artisan ecommerce:generate-data --users=50000 --products=25000 --orders=250000

# Kombinasi scale dan custom
php artisan ecommerce:generate-data --scale=medium --orders=100000
```

### 2. Menggunakan Seeder

```bash
# Jalankan seeder default (medium scale)
php artisan db:seed

# Atau jalankan seeder spesifik
php artisan db:seed --class=EcommerceDataSeeder
```

## 📈 Scale Options

| Scale | Users | Products | Orders | Estimated Rows | Time* |
|-------|-------|----------|--------|----------------|-------|
| Small | 1,000 | 500 | 2,000 | ~15K | 1-2 min |
| Medium | 10,000 | 5,000 | 50,000 | ~200K | 5-10 min |
| Large | 100,000 | 50,000 | 500,000 | ~2M | 30-60 min |
| Massive | 1,000,000 | 100,000 | 5,000,000 | ~20M+ | 2-4 hours |

*Waktu estimasi tergantung spesifikasi hardware

## 🔧 Optimasi Performa

### Database Configuration
Untuk performa optimal, tambahkan konfigurasi PostgreSQL:

```sql
-- Increase work memory
SET work_mem = '256MB';

-- Disable synchronous commit for bulk operations
SET synchronous_commit = off;

-- Increase checkpoint segments
SET checkpoint_segments = 32;
```

### Hardware Requirements
- **RAM**: Minimum 8GB, recommended 16GB+ untuk massive scale
- **Storage**: SSD recommended, minimum 50GB free space
- **CPU**: Multi-core processor recommended

## 📝 Contoh Data yang Dihasilkan

### Users
```json
{
  "id": 1,
  "name": "John Doe",
  "email": "john@example.com",
  "created_at": "2024-01-15 10:30:00"
}
```

### Products
```json
{
  "id": 1,
  "name": "Smartphone Samsung Galaxy S24",
  "slug": "smartphone-samsung-galaxy-s24-1234",
  "description": "Latest flagship smartphone...",
  "base_price": 12000000.00,
  "brand": "Samsung",
  "is_active": true
}
```

### Orders
```json
{
  "id": 1,
  "user_id": 1,
  "address_id": 1,
  "status": "delivered",
  "subtotal": 500000.00,
  "tax_amount": 55000.00,
  "shipping_cost": 25000.00,
  "total": 580000.00
}
```

## 🚨 Troubleshooting

### Memory Issues
```bash
# Increase PHP memory limit
php -d memory_limit=2G artisan ecommerce:generate-data --scale=large
```

### Connection Timeout
```env
# Increase database timeout in .env
DB_TIMEOUT=300
```

### Foreign Key Constraints
Jika ada error foreign key, pastikan:
1. Database kosong sebelum generate
2. Migration sudah dijalankan dengan benar
3. Gunakan option `--clear` untuk membersihkan data lama

## 📊 Monitoring Progress

Command akan menampilkan:
- Progress bar real-time
- Estimasi waktu completion
- Memory usage
- Summary data yang dihasilkan

## 🔍 Validasi Data

Setelah generate, validasi dengan query:

```sql
-- Check data counts
SELECT 
  (SELECT COUNT(*) FROM users) as users,
  (SELECT COUNT(*) FROM products) as products,
  (SELECT COUNT(*) FROM orders) as orders,
  (SELECT COUNT(*) FROM order_items) as order_items;

-- Check relationships
SELECT COUNT(*) FROM orders o
JOIN users u ON o.user_id = u.id
JOIN addresses a ON o.address_id = a.id;

-- Check data integrity
SELECT COUNT(*) FROM order_items oi
JOIN orders o ON oi.order_id = o.id
JOIN product_variants pv ON oi.product_variant_id = pv.id;
```

## 🤝 Contributing

1. Fork repository
2. Create feature branch
3. Commit changes
4. Push to branch
5. Create Pull Request

## 📄 License

MIT License - lihat file LICENSE untuk detail.

## 🆘 Support

Jika mengalami masalah:
1. Check troubleshooting section
2. Pastikan requirements terpenuhi
3. Buat issue di GitHub dengan detail error

---

**Happy Data Generating! 🎉**