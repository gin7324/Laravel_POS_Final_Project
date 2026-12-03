# AetherWorkz POS

A Laravel 12 point-of-sale application with a chrome-inspired staff workspace, product and customer management, user accounts, checkout, inventory tracking, and sales history.

## Requirements

- PHP 8.2+
- Composer
- Node.js and npm
- SQLite or MySQL

## Local setup

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

On a fresh SQLite setup, Laravel uses `database/database.sqlite`; for MySQL, set the `DB_*` values in `.env` before migrating. Use `php artisan migrate:fresh --seed` only when intentionally recreating the local database.

In the local environment, the seeder creates an initial user account if none exists:

- Username: `admin`
- Password: `ChangeMe123!`

Set `AETHERWORKZ_ADMIN_USERNAME`, `AETHERWORKZ_ADMIN_NAME`, and `AETHERWORKZ_ADMIN_PASSWORD` in `.env` before seeding to customize it. For non-local deployments, the seeder only creates this account when `AETHERWORKZ_CREATE_ADMIN=true` is explicitly set. Remove or change the bootstrap password after the first sign-in.

Uploaded product images and user avatars are stored on Laravel's public disk and served through the `public/storage` link.

## Features

- Laravel Breeze Blade authentication, adapted to the POS username/full-name schema, with hashed passwords, session regeneration, and registration.
- Auth-protected dashboard, inventory, customer directory, user accounts, sale entry, and sales history.
- Product and user image uploads with display-ready public storage URLs.
- Product/customer/user resource workflows. Records referenced by sales cannot be removed when doing so would erase transaction identity; customer deletion instead leaves historical sales as walk-in records.
- Customers and users use Laravel resource routes; their complete CRUD pages require an authenticated session.
- Transactional checkout locks the selected product, rejects quantities above available stock, updates inventory, and stores the computed sale total.
- Customer is optional at checkout.

## Validation

All registered accounts can access the POS management features. Disable or restrict public registration before deploying to an environment where account creation must be controlled.

Run the feature and unit test suites with:

```sh
php artisan test
```
