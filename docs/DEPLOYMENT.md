# Production Deployment Guide

This guide describes deploying **Eventra v2** to a hardened Linux production server running Nginx, PHP-FPM 8.4, and MySQL 8.4, PostgreSQL 16, or SQLite.

## 1. Server Requirements

- PHP 8.4-FPM with `opcache` enabled (`opcache.enable=1`, `opcache.validate_timestamps=0` in immutable deployments)
- Nginx (or Caddy/Apache) with TLS 1.2/1.3 certificates
- MySQL 8.4+, MariaDB 11+, PostgreSQL 16+, or SQLite 3.40+
- Redis (recommended for `CACHE_STORE=redis`, `SESSION_DRIVER=redis`, and `QUEUE_CONNECTION=redis`)
- Supervisor or `systemd` for background queue workers

## 2. Application Build

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build

php artisan storage:link
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

## 3. Production `.env` Checklist

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://events.example.org

LOG_CHANNEL=stack
LOG_LEVEL=warning

SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax

TELESCOPE_ENABLED=false
```

Immediately rotate or disable the default seeded `admin@eventra.local` password after initial bootstrap.

## 4. Queue Worker & Scheduler

Run Laravel's scheduler every minute via cron:
```cron
* * * * * cd /var/www/eventra && php artisan schedule:run >> /dev/null 2>&1
```

This executes `events:send-reminders` (24-hour attendee reminders) and `events:cleanup-expired` (soft-deletes expired events older than 30 days).

Run a persistent queue worker via Supervisor:
```ini
[program:eventra-worker]
command=php /var/www/eventra/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/eventra/storage/logs/worker.log
```

## 5. Nginx Configuration Example

```nginx
server {
    listen 443 ssl http2;
    server_name events.example.org;
    root /var/www/eventra/public;
    index index.php;

    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```
