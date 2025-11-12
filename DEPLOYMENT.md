# Deployment Guide - Laravel ART Attendance System

## Domain
- **URL**: http://clock-in-out.k3monspace.com

## Server Requirements
- PHP >= 8.2
- Composer
- Nginx
- PostgreSQL >= 14
- Node.js >= 18 (untuk build assets)

## Installation Steps

### 1. Clone/Upload Project
```bash
cd /home/teddybear/html/public/laravel-art-absent
```

### 2. Install PHP Dependencies
```bash
composer install --optimize-autoloader --no-dev
```

### 3. Install Node Dependencies & Build Assets
```bash
npm install
npm run build
```

### 4. Configure Environment
```bash
cp .env.example .env
nano .env
```

Update the following in `.env`:
```env
APP_NAME="Absensi ART"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://clock-in-out.k3monspace.com

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=laravel_art_absent
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password
```

### 5. Generate Application Key
```bash
php artisan key:generate
```

### 6. Run Migrations
```bash
php artisan migrate --force
```

### 7. Create Storage Link
```bash
php artisan storage:link
```

### 8. Set Permissions
```bash
sudo chown -R www-data:www-data /home/teddybear/html/public/laravel-art-absent
sudo chmod -R 755 /home/teddybear/html/public/laravel-art-absent
sudo chmod -R 775 /home/teddybear/html/public/laravel-art-absent/storage
sudo chmod -R 775 /home/teddybear/html/public/laravel-art-absent/bootstrap/cache
```

### 9. Configure Nginx

#### Copy configuration file:
```bash
sudo cp nginx-config.conf /etc/nginx/sites-available/clock-in-out.k3monspace.com
```

#### Create symbolic link:
```bash
sudo ln -s /etc/nginx/sites-available/clock-in-out.k3monspace.com /etc/nginx/sites-enabled/
```

#### Test Nginx configuration:
```bash
sudo nginx -t
```

#### Reload Nginx:
```bash
sudo systemctl reload nginx
```

### 10. Configure PHP-FPM (if needed)

Check your PHP version:
```bash
php -v
```

Update the `fastcgi_pass` line in nginx config if needed:
- For PHP 8.3: `fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;`
- For PHP 8.2: `fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;`

### 11. Optimize for Production
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 12. Setup Cron Job (Optional)
Add to crontab:
```bash
sudo crontab -e
```

Add this line:
```
* * * * * cd /home/teddybear/html/public/laravel-art-absent && php artisan schedule:run >> /dev/null 2>&1
```

## SSL Certificate (Recommended)

### Install Certbot:
```bash
sudo apt update
sudo apt install certbot python3-certbot-nginx
```

### Get SSL Certificate:
```bash
sudo certbot --nginx -d clock-in-out.k3monspace.com
```

### Auto-renewal:
Certbot will automatically set up a cron job for renewal. Test it:
```bash
sudo certbot renew --dry-run
```

## Troubleshooting

### Permission Issues
```bash
sudo chown -R www-data:www-data /home/teddybear/html/public/laravel-art-absent/storage
sudo chmod -R 775 /home/teddybear/html/public/laravel-art-absent/storage
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Check Logs
```bash
# Laravel logs
tail -f /home/teddybear/html/public/laravel-art-absent/storage/logs/laravel.log

# Nginx error logs
sudo tail -f /var/log/nginx/clock-in-out.k3monspace.com-error.log

# Nginx access logs
sudo tail -f /var/log/nginx/clock-in-out.k3monspace.com-access.log
```

### Check PHP-FPM Status
```bash
sudo systemctl status php8.3-fpm  # Adjust version as needed
```

### Restart Services
```bash
sudo systemctl restart nginx
sudo systemctl restart php8.3-fpm
```

## DNS Configuration

Make sure your domain DNS is pointing to your server IP:
```
Type: A
Name: clock-in-out
Value: YOUR_SERVER_IP
TTL: 3600
```

## Default Access

### ART (Helper) Access
- URL: http://clock-in-out.k3monspace.com/
- Login: PIN 6 digit (set by owner)

### Owner Access
- URL: http://clock-in-out.k3monspace.com/login
- First user needs to register via: http://clock-in-out.k3monspace.com/register

## Maintenance Mode

### Enable maintenance mode:
```bash
php artisan down
```

### Disable maintenance mode:
```bash
php artisan up
```

### Maintenance mode with secret bypass:
```bash
php artisan down --secret="bypass-token"
# Access via: http://clock-in-out.k3monspace.com/bypass-token
```

## Backup

### Database Backup:
```bash
pg_dump -U your_db_user laravel_art_absent > backup_$(date +%Y%m%d).sql
```

### Full Backup:
```bash
tar -czf backup_$(date +%Y%m%d).tar.gz /home/teddybear/html/public/laravel-art-absent
```

## Security Recommendations

1. ✅ Change default database credentials
2. ✅ Enable SSL/HTTPS with Let's Encrypt
3. ✅ Set `APP_DEBUG=false` in production
4. ✅ Use strong passwords for admin accounts
5. ✅ Regular backups (database + files)
6. ✅ Keep Laravel and dependencies updated
7. ✅ Configure firewall (ufw/iptables)
8. ✅ Monitor logs regularly

## Support

For issues or questions, check:
- Laravel logs: `storage/logs/laravel.log`
- Nginx logs: `/var/log/nginx/clock-in-out.k3monspace.com-error.log`
