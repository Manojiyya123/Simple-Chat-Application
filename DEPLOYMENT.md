# Deployment Guide

## Pre-Deployment Checklist

- [ ] All tests passing
- [ ] Database migrations tested locally
- [ ] Environment variables configured
- [ ] Security keys generated
- [ ] HTTPS certificate obtained
- [ ] Backup of production database ready
- [ ] Rollback plan documented

---

## Deployment Steps

### 1. Prepare Hosting Server

**Requirements:**
- PHP 8.0+
- MySQL 5.7+ or PostgreSQL
- Composer
- Git
- Web server (Apache/Nginx)

### 2. Clone Repository

```bash
cd /var/www
git clone https://github.com/yourusername/chat-application.git
cd chat-application
```

### 3. Install Dependencies

```bash
composer install --optimize-autoloader --no-dev
```

### 4. Environment Configuration

```bash
cp .env.example .env
```

Edit `.env` with production values:
```env
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:...

DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_PORT=3306
DB_DATABASE=production_db
DB_USERNAME=prod_user
DB_PASSWORD=strong_password

CACHE_DRIVER=memcached
SESSION_DRIVER=cookie
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Run Migrations

```bash
php artisan migrate --force
```

### 7. Seed Data (Optional)

```bash
php artisan db:seed --force
```

### 8. Set File Permissions

```bash
sudo chown -R www-data:www-data /var/www/chat-application
sudo chmod -R 755 /var/www/chat-application
sudo chmod -R 777 /var/www/chat-application/storage
sudo chmod -R 777 /var/www/chat-application/bootstrap/cache
```

### 9. Cache Configuration & Routes

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 10. Configure Web Server

#### Apache (.htaccess)
File is already included in `public/.htaccess`. Enable `mod_rewrite`:
```bash
sudo a2enmod rewrite
sudo service apache2 restart
```

VirtualHost configuration:
```apache
<VirtualHost *:80>
    ServerName chat-app.com
    DocumentRoot /var/www/chat-application/public
    
    <Directory /var/www/chat-application>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/chat-app-error.log
    CustomLog ${APACHE_LOG_DIR}/chat-app-access.log combined
</VirtualHost>
```

#### Nginx
```nginx
server {
    listen 80;
    server_name chat-app.com;
    root /var/www/chat-application/public;

    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 11. SSH Configuration

Set up SSH for secure access:
```bash
ssh-keygen -t rsa -b 4096 -f ~/.ssh/chat-app-key
# Add public key to GitHub account
```

### 12. Set Up HTTPS

Using Let's Encrypt with Certbot:
```bash
sudo apt-get install certbot python3-certbot-apache
sudo certbot certonly --apache -d chat-app.com
```

Update Apache/Nginx to use SSL certificates.

### 13. Database Backups

Create backup script `/var/www/chat-application/scripts/backup.sh`:
```bash
#!/bin/bash
BACKUP_DIR=/var/backups/chat-app
DATE=$(date +%Y%m%d_%H%M%S)

mysqldump -u $DB_USER -p$DB_PASSWORD $DB_NAME > $BACKUP_DIR/backup_$DATE.sql
gzip $BACKUP_DIR/backup_$DATE.sql

# Keep only last 7 days of backups
find $BACKUP_DIR -name "*.sql.gz" -mtime +7 -delete
```

Schedule with cron:
```bash
0 2 * * * /var/www/chat-application/scripts/backup.sh
```

### 14. Configure Queue (Optional)

For background jobs, set up supervisor:
```bash
sudo apt-get install supervisor
```

Create `/etc/supervisor/conf.d/chat-app.conf`:
```ini
[program:chat-app-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/chat-application/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
numprocs=8
redirect_stderr=true
stdout_logfile=/var/log/chat-app/queue.log
```

---

## Post-Deployment

### 1. Verify Deployment
- [ ] Visit website in browser
- [ ] Test login/registration
- [ ] Send test message
- [ ] Verify HTTPS working
- [ ] Check error logs

### 2. Set Up Monitoring
```bash
php artisan log:monitor
```

### 3. Enable Debug in Production (Only if needed)
```env
APP_DEBUG=false
```

### 4. Set Up Email (Optional)
Configure `.env`:
```env
MAIL_DRIVER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=587
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
```

### 5. Configure CDN (Optional)
For static assets:
```env
ASSET_URL=https://cdn.example.com
```

---

## Troubleshooting

### Issue: "Class not found" errors
**Solution**: 
```bash
composer dump-autoload
php artisan cache:clear
```

### Issue: "Permission denied" errors
**Solution**:
```bash
sudo chmod -R 777 storage bootstrap/cache
```

### Issue: Database connection failing
**Solution**:
- Verify credentials in `.env`
- Check database server is running
- Verify firewall rules

### Issue: 500 Internal Server Error
**Solution**:
- Check logs: `tail -f storage/logs/laravel.log`
- Set `APP_DEBUG=true` temporarily to see errors
- Verify file permissions

### Issue: Sessions not working
**Solution**:
- Ensure `storage/framework/sessions` is writable
- Check session driver in `.env`

---

## Performance Optimization

### Database Optimization
```bash
# Create indexes
php artisan migrate --seed

# Optimize tables
OPTIMIZE TABLE users, messages;
```

### Enable Caching
```bash
php artisan config:cache
php artisan route:cache
```

### Enable gzip compression in Nginx
```nginx
gzip on;
gzip_types text/plain text/css application/json;
gzip_vary on;
gzip_min_length 1000;
```

### Optimize Images
Use lazy loading in templates (future enhancement).

---

## Monitoring & Logs

### Check Application Logs
```bash
tail -f storage/logs/laravel.log
```

### Monitor Database Performance
```bash
SHOW PROCESSLIST;
SHOW VARIABLES LIKE 'slow_query_log';
```

### Set Up New Relic (Optional)
1. Install New Relic agent
2. Configure in `.env`
3. Monitor application performance

---

## Disaster Recovery

### Restore from Backup
```bash
gunzip /var/backups/chat-app/backup_20240325_020000.sql.gz
mysql -u $DB_USER -p$DB_PASSWORD $DB_NAME < /var/backups/chat-app/backup_20240325_020000.sql
```

### Rollback Code
```bash
git revert <commit-hash>
php artisan migrate:rollback
```

---

## Security Hardening

### 1. SSH Hardening
```bash
sudo nano /etc/ssh/sshd_config
# Disable password auth, use keys only
# Change default SSH port
```

### 2. Firewall Configuration
```bash
sudo ufw default deny incoming
sudo ufw default allow outgoing
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw enable
```

### 3. Update System Regularly
```bash
sudo apt update && sudo apt upgrade
```

### 4. Enable Two-Factor Authentication (Optional)
Implement 2FA for user accounts.

---

## Scaling Considerations

### Database
- Use read replicas for scaling reads
- Implement connection pooling
- Archive old messages

### Application
- Load balance across multiple servers
- Use Redis for caching
- Implement message broadcasting with Laravel Echo

### File Storage
- Use S3 or other CDN for assets
- Compress and optimize images

---

## Health Check Endpoint (Optional)

Add to `routes/web.php`:
```php
Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
});
```

Use for monitoring uptime.

---

## Maintenance Mode

When deploying:
```bash
php artisan down
# Deploy code
php artisan migrate
php artisan up
```

---

**Deployment Version**: 1.0  
**Last Updated**: March 25, 2026
