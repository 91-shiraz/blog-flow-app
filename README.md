# BlogFlow

BlogFlow is a Laravel-based blogging platform with a public reading experience and an administrator dashboard for content and community management.

## Features

- Public blog listing with search, filtering, pagination, and category views
- Article pages with likes and authenticated comments
- Contact form and newsletter subscription capture
- Authenticated user profiles with avatar and password management
- Role-protected administration for blogs, categories, comments, and notifications
- Responsive UI with light and dark themes

## Tech Stack

- PHP 8.2+
- Laravel 12
- MySQL / MariaDB (or SQLite for local development)
- Spatie Laravel Permission
- Vite, Bootstrap 5, and Chart.js

## Architecture

```mermaid
flowchart LR
    U[User / Browser] -->|HTTP| W[Nginx Frontend]
    W -->|reverse proxy| L[Laravel Application]
    L --> DB[(MySQL / RDS)]
    L --> FS[(Storage / Uploads)]
```

## Local Development

### Prerequisites

- PHP 8.2+ with required Laravel extensions
- Composer
- Node.js and npm
- MySQL/MariaDB or SQLite

### Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Configure your database settings in `.env`, then run:

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

For frontend hot reload, run `npm run dev` in a separate terminal.

## Testing

```bash
php artisan test
```

The test suite uses an in-memory SQLite database. Ensure the PHP SQLite PDO extension is available when running tests.

## Deployment Notes

- Configure environment values from `.env.example` / deployment environment variables; do not commit secrets.
- Use a production-ready database and mail transport.
- Run migrations with `php artisan migrate --force` during deployment.
- Build frontend assets with `npm run build` before release.

## License

MIT (see `composer.json`).
