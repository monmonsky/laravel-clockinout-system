# Laravel ART Absent - Sistem Absensi & Penggajian ART

Aplikasi Laravel untuk mengelola absensi dan penggajian Asisten Rumah Tangga (ART) dengan sistem PIN login dan perhitungan gaji otomatis.

## Fitur

### 1. Sistem Absensi PIN
- Login menggunakan PIN 6 digit tanpa autentikasi
- Clock In/Out dengan interface minimalis dan responsif
- Validasi minimal 4 jam kerja sebelum clock out
- Tampilan real-time pendapatan bulan berjalan
- Dukungan dark mode
- Responsive untuk mobile dan desktop

### 2. Manajemen Absensi
- CRUD absensi lengkap untuk admin
- Perhitungan otomatis upah harian
- Perhitungan lembur otomatis
- Bonus hari Minggu
- Export data absensi

### 3. Penggajian
- Perhitungan gaji otomatis per periode
- Detail breakdown gaji per hari
- Modal detail dengan informasi lengkap:
  - Hari kerja
  - Total jam kerja
  - Upah regular
  - Upah lembur
  - Bonus Minggu
- Status pembayaran (belum/sudah dibayar)
- Hapus data gaji yang belum dibayar
- Export laporan gaji

### 4. Manajemen ART
- Data lengkap helper/ART
- PIN unik untuk setiap helper
- Upah harian per helper
- Status aktif/nonaktif

### 5. Pengaturan
- Jam kerja standar (default: 9 jam)
- Tarif lembur per jam (default: Rp 15.000)
- Multiplier bonus Minggu (default: 2x)
- Threshold setengah hari (default: 4 jam)

## Logika Perhitungan Upah

### Upah Regular
- **< 4 jam**: Rp 60.000 (setengah upah harian)
- **4-8.99 jam**: Dihitung per jam (jam × tarif per jam)
- **9 jam**: Upah harian penuh (Rp 120.000)
- **> 9 jam**: Upah harian penuh + upah lembur

### Lembur
- Jam lembur = Total jam - Jam standar (9 jam)
- Upah lembur = Jam lembur × Tarif lembur (Rp 15.000/jam)

### Bonus Minggu
- Berlaku jika bekerja di hari Minggu
- Total upah (regular + lembur) × 2
- Bonus Minggu = Total upah setelah multiplier - Total upah sebelum multiplier

## Teknologi

- **Framework**: Laravel 12
- **Frontend**: Livewire 3.6.4 + Tailwind CSS 3
- **Database**: PostgreSQL
- **PHP**: 8.3+
- **Web Server**: Nginx (rekomendasi) / Apache

## Requirement

- PHP >= 8.3
- Composer
- PostgreSQL >= 13
- Node.js & NPM (untuk build assets)
- Nginx atau Apache

## Instalasi

### 1. Clone Repository

```bash
git clone <repository-url>
cd laravel-art-absent
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### 3. Environment Configuration

```bash
# Copy .env file
cp .env.example .env

# Generate application key
php artisan key:generate
```

Edit file `.env`:

```env
APP_NAME="Laravel ART Absent"
APP_URL=http://clock-in-out.k3monspace.com

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=laravel_art_absent
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password
```

### 4. Setup Database

```bash
# Create database
createdb laravel_art_absent

# Run migrations
php artisan migrate

# Seed default data (optional)
php artisan db:seed
```

### 5. Build Assets

```bash
# Development
npm run dev

# Production
npm run build
```

### 6. Publish Livewire Assets

```bash
php artisan livewire:publish --assets
```

### 7. Set Permissions

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

## Konfigurasi Web Server

### Nginx

Lihat file [nginx-config.conf](nginx-config.conf) untuk konfigurasi lengkap.

```bash
# Copy config
sudo cp nginx-config.conf /etc/nginx/sites-available/clock-in-out.k3monspace.com

# Enable site
sudo ln -s /etc/nginx/sites-available/clock-in-out.k3monspace.com /etc/nginx/sites-enabled/

# Test config
sudo nginx -t

# Reload Nginx
sudo systemctl reload nginx
```

### Apache

Pastikan `mod_rewrite` aktif dan document root mengarah ke `public/`.

## Deployment

Untuk panduan deployment lengkap termasuk SSL setup, lihat [DEPLOYMENT.md](DEPLOYMENT.md).

### Quick Deployment Steps

```bash
# 1. Pull latest code
git pull origin main

# 2. Install/update dependencies
composer install --optimize-autoloader --no-dev
npm install && npm run build

# 3. Run migrations
php artisan migrate --force

# 4. Clear & cache
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 5. Set permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# 6. Restart services
sudo systemctl restart php8.3-fpm
sudo systemctl reload nginx
```

## Penggunaan

### Admin Dashboard

1. Login sebagai admin di `/login`
2. Kelola helper, absensi, dan gaji
3. Atur pengaturan sistem di menu Settings

### Absensi ART (PIN Login)

1. Akses `/attendance` atau root URL
2. Masukkan PIN 6 digit
3. Klik "Clock In" saat mulai bekerja
4. Klik "Clock Out" saat selesai (minimal 4 jam kerja)
5. Lihat pendapatan bulan berjalan di kartu bawah

## Struktur Database

### Tabel Utama

- **users**: Admin users
- **helpers**: Data ART dengan PIN
- **attendances**: Record absensi harian
- **salary_periods**: Periode gaji per helper
- **settings**: Konfigurasi sistem

## Artisan Commands

### Fix Negative Attendances

Membersihkan data absensi yang rusak (jam negatif atau upah 0):

```bash
php artisan attendance:fix-negative
```

## Troubleshooting

### Livewire Assets 404

```bash
php artisan livewire:publish --assets
```

### Permission Issues

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Nginx 502 Bad Gateway

Periksa PHP-FPM:

```bash
sudo systemctl status php8.3-fpm
sudo systemctl restart php8.3-fpm
```

### Database Connection Failed

Pastikan PostgreSQL berjalan:

```bash
sudo systemctl status postgresql
```

Periksa credentials di `.env`.

## Development

### Run Local Server

```bash
php artisan serve
```

Akses di: http://localhost:8000

### Watch Assets

```bash
npm run dev
```

### Clear Cache

```bash
php artisan optimize:clear
```

## Testing

```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter=AttendanceTest
```

## Security

- PIN disimpan ter-hash di database
- CSRF protection aktif
- XSS protection dengan Content Security Policy
- SQL injection protection via Eloquent ORM
- Session timeout konfigurasi

## Kontribusi

1. Fork repository
2. Buat branch fitur (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## License

[MIT License](LICENSE)

## Kontak & Support

Untuk bug report atau feature request, silakan buat issue di GitHub repository.

## Screenshots

### PIN Login
Interface minimalis untuk clock in/out dengan tampilan pendapatan real-time.

### Admin Dashboard
Kelola helper, absensi, dan gaji dengan mudah.

### Detail Gaji
Breakdown lengkap gaji per hari dengan informasi lembur dan bonus.

---

**Dibuat dengan** Laravel 12 + Livewire 3 + Tailwind CSS 3
