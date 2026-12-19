# HULU MART — All You Need

A modern, mobile-first Ethiopian supermarket catalogue website built with **Laravel 13**, **PHP 8.4**, **Blade**, **Tailwind CSS**, **Alpine.js**, and **Eloquent ORM**.

## Features
- **Storefront Catalogue (`/`)**: Hero section, 7 active supermarket categories, featured products, fresh arrivals, search by product name or description, category filtering, About HULU MART summary, Why Choose HULU MART cards, and grocery gallery.
- **Product Detail Pages (`/products/{slug}`)**: Product image (or category placeholder), price in Ethiopian Birr (ETB), stock availability badge, description, related products, **Order on Telegram** button (pre-filled with the product name when `HULU_TELEGRAM_URL` is configured), and **Call to order** (`tel:`) button.
- **About Us (`/about`)**: Store story, Mission, Vision, Core Values, 4-step ordering overview, and the Debre Birhan store location card (Haile Hotels and Resorts) with embedded Google Map.
- **Contact Us (`/contact`)**: Store phones, address, optional opening hours/email, and a CSRF-protected Contact form with honeypot and rate limiting (`throttle:5,1`) that saves inquiries to `contact_messages` and queues email notifications when `HULU_CONTACT_EMAIL` is set.
- **Bilingual Support (English & Amharic)**: Instant **EN | አማርኛ** switcher (`/locale/{locale}`) backed by `lang/am.json` and `Noto Sans Ethiopic`.

## Not Built Yet
- Admin dashboard (product, category, and inquiry management)
- Online shopping basket and online checkout

---

## Requirements
- **PHP**: `8.3+` (tested on `8.4.28`)
- **Required PHP Extensions**: `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `gd`, `hash`, `intl`, `mbstring`, `openssl`, `pcre`, `pdo`, `pdo_pgsql` (production), `pdo_sqlite` (local dev), `pgsql`, `session`, `tokenizer`, `xml`, `zip`
- **Composer**: `2.x`
- **Node.js & npm**: `20+` / `10+`

---

## Local Development Setup (Windows PowerShell)

```powershell
# 1. Install PHP and JavaScript dependencies
composer install
npm install

# 2. Create .env and generate application key
Copy-Item .env.example .env
php artisan key:generate

# 3. Edit .env for local SQLite development:
#    APP_ENV=local
#    APP_DEBUG=true
#    DB_CONNECTION=sqlite
#    (comment out DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD, DB_SSLMODE)

# 4. Create the SQLite database file, migrate, seed, and link storage
New-Item -ItemType File -Path database\database.sqlite -Force
php artisan migrate
php artisan db:seed
php artisan storage:link

# 5. Build frontend assets and start the local server
npm run build
php artisan serve
```

Visit `http://127.0.0.1:8000`.

---

## Production Setup (Supabase PostgreSQL)

Set these values in your production `.env`:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=pgsql
DB_HOST=db.your-project-ref.supabase.co
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD=your-database-password
DB_SSLMODE=require

FILESYSTEM_DISK=s3
# Configure AWS_* credentials for Supabase S3-compatible storage

HULU_CONTACT_PHONE="+251 951 379815"
HULU_CONTACT_PHONE_SECONDARY="+251 911 777499"
HULU_CONTACT_EMAIL=info@your-domain.com
HULU_LOCATION_NAME="Haile Hotels and Resorts"
HULU_CONTACT_ADDRESS="Haile Hotel, Debre Birhan, ground floor"
HULU_CONTACT_HOURS="Daily, 8:00 AM - 9:00 PM"
HULU_TELEGRAM_URL=https://t.me/your_hulumart_username
HULU_MAP_URL=https://maps.app.goo.gl/ECSvSoxfKzJ21vG6A?g_st=atm
```

Then run on the production server:

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
chmod -R 775 storage bootstrap/cache
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## Testing & Code Style

```powershell
php artisan test
.\vendor\bin\pint --test
```
