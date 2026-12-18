# My Hackathon KL 2020 - QR Identity

A Laravel demo from MyHackathon 2020 that reads QR identity data and automatically fills a web form.

## Features

- QR code generation
- Browser-based QR scanning
- Automatic form population
- AES-256-CBC and MD5-based demo data handling

> This is a historical hackathon demo. The encryption and identity-handling approach should not be used for production identity or personal-data systems.

## Demo

The original `demo` directory contains a Laravel 8 application.

## Run locally

### Requirements

- PHP 7.3 or newer within Laravel 8 compatibility
- Composer
- PHP extensions required by Laravel
- MySQL (optional; no migrations are currently included)

### Setup

```bash
cd demo
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Open `http://127.0.0.1:8000` in a browser.

## Example demo data

```json
{
  "nama": "adis nabawi",
  "ic": "910112111234",
  "alamat": "Kampung Siput, Dimana mana, 06000 Jitra, Kedah",
  "status": "warganegara",
  "agama": "islam",
  "jantina": "lelaki"
}
```

## Repository files

- `demo/` - Laravel QR scanner and form demo
- `qr-image.png` - sample QR image
- `qr_identity.pdf` - presentation slides

## Future work

A secure production implementation would use a dedicated mobile identity application, established encryption standards, explicit consent, and verified identity-provider APIs rather than local demo encryption.

## License

See [LICENSE](LICENSE).
