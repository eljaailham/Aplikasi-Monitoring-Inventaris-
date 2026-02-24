# GA Inventaris - PT. Cipta Kridatama Site BIB

Sistem Inventaris General Affair untuk pengelolaan aset kendaraan, mess, dan ATK.

## Instalasi

### 1. Setup Database
Import file SQL ke MySQL:
```sql
mysql -u root -p < database/schema.sql
```

Atau buka phpMyAdmin dan import file `database/schema.sql`

### 2. Konfigurasi Database
Edit file `config/database.php` sesuai kredensial MySQL Anda:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'ga_inventaris');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 3. Akses Aplikasi
Buka browser: `http://localhost/ga-inventaris/`

## Login Default

| Username | Password | Role |
|----------|----------|------|
| admin | password | Admin |
| staff | password | Staff |

## Fitur

- **Dashboard**: Statistik aset, chart, aktivitas terbaru
- **Kendaraan**: CRUD data kendaraan, jadwal servis
- **Mess**: Kelola kamar dan penghuni
- **ATK**: Stok barang, transaksi masuk/keluar
- **Laporan**: 5 jenis laporan dengan export PDF/Excel
- **Pengaturan**: Logo, tema, notifikasi dinamis

## Teknologi

- PHP 7.4+
- MySQL 5.7+
- Tailwind CSS (CDN)
- Chart.js
- SweetAlert2
- Font Awesome

---
&copy; 2024 PT. Cipta Kridatama - Site BIB
