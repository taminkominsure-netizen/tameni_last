# Taminnn Motor Insurance Platform

Taminnn is a Laravel application for motor insurance quotes and purchases in Saudi Arabia. It includes a customer quote journey, payment and identity-provider integrations, and an administration dashboard.

## Requirements

- PHP 8.1 or later with the extensions required by Laravel
- Composer
- Node.js and npm
- MySQL (or another database supported by Laravel)

## Local setup

From the project directory, install dependencies and create your local environment file:

```powershell
composer install
npm ci
Copy-Item .env.example .env
```

Configure the database and integration settings in `.env`. Before running database seeders, set a strong, unique value for `SEED_USER_PASSWORD`. If you also seed the admin accounts, set `ADMIN_SUPER_PASSWORD`, `ADMIN_MANAGER_PASSWORD`, and `ADMIN_VIEWER_PASSWORD`.

```powershell
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

To create the admin dashboard accounts after setting their `ADMIN_*_PASSWORD` values, run `php artisan db:seed --class=AdminUserSeeder`.

The application is then available at `http://localhost:8000`.

## Development and tests

Run the Vite development server with `npm run dev`. Run the PHP test suite with:

```powershell
php artisan test
```

See [DOCUMENTATION.md](DOCUMENTATION.md) for the architecture, quote workflow, integrations, and additional configuration details.

## Secrets and local data

Do not commit `.env`, database dumps, local database files, credentials, or production data. The committed `.env.example` contains configuration names only; supply real credentials through your local environment or deployment secret manager.
# tameni_last
