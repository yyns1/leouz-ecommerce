# Le Ouz · Laravel storefront

A Laravel 12 e-commerce project with a Blade storefront and an administration area. The catalog groups product photographs by color. Customers can browse categories, manage a wishlist, apply a coupon and submit an order for bank transfer.

| Area | Entry point |
| --- | --- |
| Catalog and filters | [HomeController](app/Http/Controllers/HomeController.php) |
| Order validation and checkout | [CheckoutController](app/Http/Controllers/CheckoutController.php) |
| Storefront templates | [Blade views](resources/views) |
| Administration and account routes | [Web routes](routes/web.php) |
| Database structure | [Migrations](database/migrations) |

## Local development

Use PHP 8.2 or later, Composer, MySQL, Node.js and npm. Start with an empty local database. Copy `.env.example` to `.env` and supply local database credentials. Use test data only.

```sh
composer install
php artisan key:generate
php artisan migrate
npm ci
npm run build
php artisan serve
```

Populate the catalog, store settings, countries and shipping information locally before exercising checkout. Mail uses the log driver by default. Google sign-in needs a separate development OAuth configuration.

## Release scope

This source snapshot includes application logic, views and schema migrations. It omits production settings, order records, user uploads, saved third-party pages and original catalog media. Sample contact details and policy text are placeholders. Review routes, permissions and the privacy notice before any deployment.
