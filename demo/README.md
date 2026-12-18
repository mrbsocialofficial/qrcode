# Laravel QR Demo

This directory contains the Laravel 8 application used for the hackathon QR identity demonstration.

## Requirements

- PHP 7.3+
- Composer
- Laravel-compatible PHP extensions

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Open `http://127.0.0.1:8000`.

Configure database variables in `.env` only if a database-backed feature is added. The current demo does not include migrations.
