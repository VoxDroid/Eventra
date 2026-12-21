# Installation Guide

This guide covers setting up **Eventra** for local development and testing on Linux, macOS, or Windows (WSL2).

## Prerequisites

- **PHP 8.3+ (8.4 recommended)** with extensions: `pdo_sqlite` (or `pdo_mysql` / `pdo_pgsql`), `mbstring`, `xml`, `bcmath`, `intl`, `gd`, `curl`, `zip`, `fileinfo`
- **Composer 2.8+**
- **Node.js 24+** and **npm 10+**
- Optional for 100% coverage verification: **PCOV** (fast line coverage) and **Xdebug 3.4+** (`xdebug.mode=coverage` for branch/region/function path coverage)

## 1. Clone & Install Dependencies

```bash
git clone https://github.com/VoxDroid/Eventra.git
cd Eventra

composer install
npm install
```

## 2. Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

### SQLite (Fastest Local Setup)
Set the following in `.env`:
```env
DB_CONNECTION=sqlite
CACHE_STORE=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
```

### MySQL / MariaDB or PostgreSQL
Configure `DB_CONNECTION=mysql` (or `pgsql`), `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`. When you run `php artisan migrate`, `App\Services\DatabaseProvisioner` automatically creates the target database if it does not exist yet.

## 3. Migrate & Seed Database

```bash
php artisan migrate --seed
php artisan storage:link
```

Seeded default Super Admin credentials:
- **Email**: `admin@eventra.local`
- **Password**: `password`

Change these credentials immediately before exposing the application to a shared network.

## 4. Build Frontend Assets & Run

```bash
# Development server with HMR
npm run dev

# Or production asset build
npm run build

# Start Laravel development server
php artisan serve
```

Visit:
- Public application: `http://127.0.0.1:8000`
- Filament 5 Admin Panel: `http://127.0.0.1:8000/admin`

## 5. Verify Local Quality Gates

```bash
# Run Pest test suite
./vendor/bin/pest

# Run PHPStan Level 5 & Laravel Pint
./vendor/bin/phpstan analyze --memory-limit=1G
./vendor/bin/pint --test

# Run ESLint & Vite build
npm run lint
npm run build
```
