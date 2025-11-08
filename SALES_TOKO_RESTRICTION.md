# Sales Toko Restriction - Panduan Setup

## Perubahan yang Dilakukan

Sales sekarang hanya dapat melihat dan mengelola toko yang mereka input sendiri, bukan semua toko.

## Database Changes Required

Jalankan script SQL berikut untuk menambahkan kolom `user_id` ke tabel `toko`:

```sql
-- Tambahkan kolom user_id ke tabel toko
ALTER TABLE `toko` 
ADD COLUMN `user_id` int DEFAULT NULL AFTER `alamat_toko`;

-- Tambahkan foreign key constraint
ALTER TABLE `toko` 
ADD CONSTRAINT `toko_ibfk_1` 
FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) 
ON DELETE SET NULL ON UPDATE CASCADE;

-- Tambahkan index untuk performa
ALTER TABLE `toko` 
ADD INDEX `idx_toko_user_id` (`user_id`);
```

## Fitur yang Ditambahkan

### 1. **Pembatasan Data Toko**
- Sales hanya melihat toko yang mereka input sendiri
- Method `get_by_user($user_id)` di M_toko model

### 2. **Validasi Kepemilikan**
- Saat edit/hapus toko, sistem cek apakah toko milik user yang login
- Error message jika mencoba akses toko milik user lain

### 3. **Auto User Assignment**
- Saat sales menambah toko baru, otomatis tersimpan `user_id` mereka
- Session validation untuk memastikan user sudah login

## Controller Changes

### Sales.php
- `toko()` - Hanya tampilkan toko milik user login
- `create_toko_sales()` - Simpan user_id saat create
- `update_toko_sales()` - Validasi kepemilikan sebelum update
- `delete_toko_sales()` - Validasi kepemilikan sebelum delete
- `sales()` - Dropdown toko hanya milik user login

## Model Changes

### M_toko.php
- Method `get_by_user($user_id)` sudah tersedia
- Method `insert()` sudah support user_id
- Foreign key constraint ke tabel users

## Security Features

1. **Session Validation** - Cek user_id dari session
2. **Ownership Check** - Validasi kepemilikan data sebelum CRUD
3. **Access Control** - Error message untuk akses tidak sah
4. **Data Isolation** - Setiap sales hanya lihat data mereka

## Testing

1. Login sebagai sales user
2. Tambah toko baru - harus tersimpan dengan user_id
3. Coba edit/hapus toko sendiri - harus berhasil
4. Coba akses toko user lain via URL - harus error
5. Logout dan login sebagai sales lain - harus lihat data berbeda

## Notes

- Toko existing (tanpa user_id) tidak akan muncul di sales
- Admin masih bisa lihat semua toko via controller lain
- Foreign key constraint memastikan data integrity
