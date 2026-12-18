# Laravel QR Demo

This directory contains the Laravel application used for the QR identity demonstration.

## Requirements

- PHP 8.2+
- Composer
- Laravel-compatible PHP extensions
- GD extension

## Local setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Open `http://127.0.0.1:8000`.
