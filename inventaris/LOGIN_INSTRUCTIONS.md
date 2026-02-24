# GA Inventaris - PT. Cipta Kridatama Site BIB

## 🚀 Akses Aplikasi

**URL:** http://inventaris.test atau http://localhost/inventaris/public

## 🔐 Login Credentials

| Username | Password | Role |
|----------|----------|------|
| admin@admin.com | password | Admin |

## 📋 Fitur Utama

### 1. Dashboard
- Statistik real-time (Kendaraan, Mess, ATK)
- Total nilai aset
- Alert stok rendah ATK
- Quick actions

### 2. Aset Kendaraan
- CRUD lengkap dengan foto
- Filter: kondisi, kategori
- Search: no polisi, merk, model
- Tracking: KM terakhir, jadwal servis

### 3. Pengelolaan Mess
- Manajemen kamar mess
- Tracking penghuni (check-in/check-out)
- Status: kosong, terisi, maintenance
- Occupancy rate

### 4. Stok ATK
- CRUD item ATK
- Transaksi masuk/keluar/pinjam/kembali
- Alert stok rendah otomatis
- Tracking supplier

### 5. Laporan
- Laporan Kendaraan
- Laporan Mess & Occupancy
- Laporan Stok ATK
- Laporan Nilai Aset Total
- Laporan Mutasi/History
- Export Excel

### 6. Settings
- Nama perusahaan & site
- Upload logo
- Theme color
- Notifikasi stok rendah

## 🛠️ Setup Database

```bash
# Jalankan migration
php artisan migrate

# Seed data awal (kategori, settings)
php artisan db:seed --class=InitialDataSeeder

# Buat user admin (jika belum ada)
php artisan tinker
>>> \App\Models\User::create(['name'=>'Admin GA','email'=>'admin@admin.com','password'=>bcrypt('password'),'role'=>'admin']);
```

## 📁 Struktur Modul

```
/dashboard          - Dashboard utama
/kendaraan          - CRUD Kendaraan
/mess               - CRUD Kamar Mess
/mess-occupants     - Penghuni Mess
/atk                - CRUD Item ATK
/atk-transactions   - Transaksi ATK
/laporan            - Semua Laporan
/settings           - Pengaturan
```

## ✅ Status: PRODUCTION READY

- [x] Authentication (Login/Logout)
- [x] CRUD Kendaraan + Upload Foto
- [x] CRUD Mess + Occupants
- [x] CRUD ATK + Transaksi
- [x] Low Stock Alert
- [x] 5 Jenis Laporan + Export
- [x] Settings Dinamis
- [x] Responsive UI (Tailwind CSS)
- [x] SweetAlert Notifications
