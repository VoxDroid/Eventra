# Deployment Guide

## Production Requirements

-   **PHP 8.3+** with production extensions (e.g., `opcache`).
-   **MySQL 8.0+** with adequate index and connection limits.
-   **Redis 7.0+** for performant session, cache, and queue management.
-   **Nginx** or **Caddy** as a reverse proxy.
-   **SSL Certificate** (e.g., via Let's Encrypt).

## Production Build Steps

Run these commands in your production environment:

1.  **Clone the repository**:
    ```bash
    git clone https://github.com/your-repo/eventra.git /var/www/eventra
    cd /var/www/eventra
    ```
2.  **Install dependencies (no-dev)**:
    ```bash
    composer install --no-dev --optimize-autoloader
    ```
3.  **Build frontend assets**:
    ```bash
    npm ci
    npm run build
    ```
4.  **Set environment variables**:
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
5.  **Configure `.env`**:
    *   Set `APP_ENV=production`
    *   Set `APP_DEBUG=false`
    *   Configure `DB_`, `REDIS_`, and `MAIL_` settings.
    *   Set `SESSION_SECURE_COOKIE=true` if using HTTPS.
6.  **Run migrations**:
    ```bash
    php artisan migrate --force
    ```
7.  **Optimize the application**:
    ```bash
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    php artisan event:cache
    ```
8.  **Link storage**:
    ```bash
    php artisan storage:link
    ```

## Queue Worker (Supervisor)

To ensure background jobs (like notifications) are processed, set up **Supervisor** on your server.

Example configuration (`/etc/supervisor/conf.d/eventra.conf`):
```ini
[program:eventra-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/eventra/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
numprocs=4
redirect_stderr=true
stdout_logfile=/var/www/eventra/storage/logs/worker.log
```

## Security Best Practices

-   **Keep `APP_DEBUG` off**: Never enable debug mode in production.
-   **Restrict `.env` access**: Ensure your web server cannot serve the `.env` file.
-   **Use HTTPS**: Secure all traffic using SSL.
-   **Regular Backups**: Use **Spatie Laravel Backup** (pre-configured) to schedule database and file backups.
