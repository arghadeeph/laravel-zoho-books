# Larastore (Zoho-Books)

Larastore is a Laravel 12 application for managing budgets and reviewing Zoho Books data from a single dashboard. It includes:

- Budget CRUD
- Zoho Books OAuth connection
- Invoice and bill views
- Profit and loss variance reporting against stored budgets
- Attachment downloads for Zoho transactions

## Requirements

- PHP 8.2+
- Composer
- Node.js and npm
- SQLite, MySQL, or another Laravel-supported database

## Getting Started

1. Install PHP dependencies.

```bash
composer install
```

2. Copy the environment file and generate an application key.

```bash
cp .env.example .env
php artisan key:generate
```

3. Configure your database and run migrations.

```bash
php artisan migrate
```

4. Install frontend dependencies and build assets.

```bash
npm install
npm run build
```

5. Start the application.

```bash
php artisan serve
```

## Useful Scripts

The project defines a few Composer scripts:

- `composer setup` installs dependencies, prepares `.env`, generates the app key, runs migrations, installs npm packages, and builds assets
- `composer dev` starts the Laravel server, queue listener, log tailing, and Vite in parallel
- `composer test` clears config and runs the test suite

## Environment Variables

In addition to standard Laravel settings, Zoho Books integration requires:

- `ZOHO_CLIENT_ID`
- `ZOHO_CLIENT_SECRET`
- `ZOHO_REDIRECT_URI`
- `ZOHO_ORGANIZATION_ID`

These values are used to build the OAuth connect URL and to request Zoho Books API access.

## Main Routes

- `/` dashboard
- `/budgets` budget management
- `/reports/profit-loss` profit and loss variance report
- `/transactions/{type}` transaction list for invoices or bills
- `/transactions/{type}/{recordId}/attachment` download a transaction attachment
- `/zoho/connect` start Zoho OAuth
- `/zoho/callback` handle Zoho OAuth callback
- `/zoho/invoices` view invoices
- `/zoho/bills` view bills

## Notes

- The dashboard currently shows budget count, Zoho connection status, and a SQLite readiness indicator.
- Profit and loss reporting compares Zoho actuals with monthly budget records stored in the `budgets` table.
- Zoho access tokens are stored locally in the database through the `zoho_tokens` record.

## Testing

Run the test suite with:

```bash
composer test
```

