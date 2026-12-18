# My Hackathon KL 2020 - QR Identity

A Laravel demo from MyHackathon 2020 that reads QR identity data and automatically fills a web form.

## Features

- QR code generation
- Browser-based QR scanning
- Automatic form population
- AES-256-CBC and MD5-based demo data handling

> This is a historical hackathon demo. The encryption and identity-handling approach should not be used for production identity or personal-data systems.

## Demo

The `demo` directory contains a Laravel 12 application.

## Run locally

### Requirements

- PHP 8.2 or newer
- Composer
- PHP GD extension (required for PNG QR generation)

### Setup

```bash
cd demo
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Open `http://127.0.0.1:8000` in a browser.

## Deploy to Vercel

The demo is stateless and does not require MySQL.

1. Import this repository in Vercel and leave the framework preset as **Other**.
2. In Vercel project settings, add these environment variables:
   - `APP_ENV=production`
   - `APP_KEY=<a Laravel application key>`
   - `APP_DEBUG=false`
   - `SESSION_DRIVER=cookie`
   - `CACHE_DRIVER=array`
3. Generate an application key with `php artisan key:generate --show` from the `demo` directory.
4. Deploy. The repository's `vercel.json` installs Composer dependencies and routes requests to the Laravel app.

Alternatively, use GitHub Actions:

1. In the Vercel project, link this GitHub repository.
2. Add `VERCEL_TOKEN` as a repository Actions secret.
3. Add `VERCEL_ORG_ID` and `VERCEL_PROJECT_ID` as repository Actions secrets.
4. Add `APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_DRIVER=cookie`, and `CACHE_STORE=array` as Vercel production environment variables.
5. Push to `main` or run **Deploy to Vercel** from the repository's Actions tab.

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
