# HULU MART — All You Need

A modern, mobile-first Ethiopian supermarket e-commerce storefront built with **Laravel 13**, **PHP 8.4**, **Blade**, **Tailwind CSS**, **Alpine.js**, and **Eloquent ORM**.

## Features
- **Customer-Facing Storefront**: Homepage with hero, 7 active supermarket categories, featured products, fresh arrivals, About HULU MART, Why Choose Us, and grocery gallery.
- **Product Catalogue (`/shop`)**: Search by name/description, filter by active category and ETB price range, sort (`default`, `price_asc`, `price_desc`, `name_asc`, `newest`), and paginate with query preservation.
- **Product Details (`/products/{slug}`)**: Product image (or category placeholder), ETB price, stock status, quantity selector clamped to available stock, and related products.
- **Session-Based Shopping Basket (`/basket`)**: Add, update quantity, remove, and clear items with server-side stock validation and live header item count.
- **Guest Checkout (`/checkout`)**: No login/registration required; validates Ethiopian mobile numbers (`09XXXXXXXX` or `+2519XXXXXXXX`), calculates all totals server-side inside a database transaction (`lockForUpdate()`), decrements stock, creates `Order` + snapshot `OrderItem` records, and renders a session-scoped Cash-on-Delivery confirmation page.
- **About (`/about`) & Contact (`/contact`)**: Dedicated informational pages with CSRF-protected Contact form.

---

## Requirements
- **PHP**: `8.3+` (developed on `8.4.28`)
- **Required PHP Extensions**: `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `gd`, `hash`, `intl`, `mbstring`, `openssl`, `pcre`, `pdo`, `pdo_pgsql` (production), `pdo_sqlite` (local dev), `pgsql`, `session`, `tokenizer`, `xml`, `zip`
- **Composer**: `2.x`
- **Node.js & npm**: `20+` / `10+`
- **Database**: SQLite for local development; PostgreSQL (`sslmode=require`, e.g. Supabase) for production.

---

## Local Development Setup

```powershell
# 1. Install PHP and JS dependencies
composer install
npm install

# 2. Configure environment
copy .env.example .env
# Edit .env: set DB_CONNECTION=sqlite for local development (or configure Supabase pgsql)
php artisan key:generate

# 3. Create SQLite file (if using SQLite), migrate, seed, and link storage
New-Item -ItemType File -Path database/database.sqlite -Force
php artisan migrate
php artisan db:seed
php artisan storage:link

# 4. Build frontend assets & start local server
npm run build
php artisan serve
```

Visit `http://127.0.0.1:8000`.

---

## Environment Variables

Key variables in `.env` (see `.env.example` for the full template):
- `APP_NAME="Hulu Mart"`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://your-domain.com`
- `APP_KEY=` (generated via `php artisan key:generate`)
- **Database (Supabase PostgreSQL)**:
  - `DB_CONNECTION=pgsql`
  - `DB_HOST=db.<your-project-ref>.supabase.co`
  - `DB_PORT=5432`
  - `DB_DATABASE=postgres`
  - `DB_USERNAME=postgres`
  - `DB_PASSWORD=<your-password>`
  - `DB_SSLMODE=require`
- **Storage**:
  - Local: `FILESYSTEM_DISK=public`
  - Production (Supabase Storage S3-compatible): `FILESYSTEM_DISK=s3` with `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, `AWS_ENDPOINT`, `AWS_USE_PATH_STYLE_ENDPOINT=true`.
- **Store Contact Info** (optional; displays editable placeholders until supplied):
  - `HULU_CONTACT_PHONE`
  - `HULU_CONTACT_EMAIL`
  - `HULU_CONTACT_ADDRESS`
  - `HULU_CONTACT_HOURS`

---

## Production Deployment Commands

```bash
# Install production PHP dependencies & build assets
composer install --no-dev --optimize-autoloader
npm ci && npm run build

# Ensure writable permissions on storage and cache directories
chmod -R 775 storage bootstrap/cache

# Run migrations and link public storage
php artisan migrate --force
php artisan storage:link

# Cache configuration, routes, and views
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Notes & Known Limitations
- **Contact Form**: `PageController@submitContact` validates and logs submitted inquiries to Laravel's application log (`storage/logs/laravel.log`); outbound email (SMTP/Mailgun) or database persistence is not yet configured.
- **Product Images**: Local development uses `storage/app/public/products/`; products without an uploaded image render a clean category-labeled placeholder.

## Testing

```powershell
php artisan test
```
