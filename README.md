# Tibet Studios — backend (Laravel 13 + PostgreSQL)

JSON API for the Vue site + an admin panel (Blade) where you manage categories, products and photos in three languages (Turkmen / Russian / English).

## Start

```sh
composer install
cp .env.example .env          # set DB_PASSWORD, ADMIN_USERNAME, ADMIN_PASSWORD
php artisan key:generate
createdb tibet_studios        # or create the database in pgAdmin
php artisan migrate --seed    # tables + demo catalog + admin account
php artisan storage:link      # for photos uploaded in the admin panel
php artisan serve             # http://127.0.0.1:8000
```

* Admin panel: http://127.0.0.1:8000/admin (login from `ADMIN_USERNAME` / `ADMIN_PASSWORD`). Sections: Categories, Products, Banners
* Tests: `php artisan test` (needs the `pdo_sqlite` PHP extension)

## API (public, read only)

Language: `?lang=tk|ru|en` (default `tk`). An empty translation falls back to another language.

| URL | What |
|---|---|
| `GET /api/categories` | active categories with `products_count` |
| `GET /api/categories/{slug}` | one category |
| `GET /api/products?category=&featured=1&q=&per_page=&page=` | paginated products |
| `GET /api/products/{slug}` | one product with `images` and `related` |
| `POST /api/products/{slug}/view` | counts a product page view (admin dashboard shows the most viewed) |
| `GET /api/banners` | home page banners |

## Photos

* Demo data points to photos inside the Vue project (`frontend/public/images/...`), saved as `/images/...`.
* Photos you upload in the admin panel go to `storage/app/public` and are converted to WebP.
* Set `FRONTEND_URL` in `.env` to the address of the Vue site so the admin panel can show the demo photos.
