# BlogFlow

A modern, responsive blogging platform built with Laravel 12. BlogFlow provides a public publishing experience for readers and a role-protected dashboard for administrators to manage content and the community.

## Features

### Public site
- Browse, search, filter, and paginate published blogs.
- Explore active categories and related articles.
- Read articles, view engagement counts, like posts, and leave comments when signed in.
- Submit contact messages and subscribe to the newsletter.
- Responsive interface with light and dark themes.

### Accounts and administration
- Register and sign in as a standard user. Public registration cannot grant administrator access.
- Users can manage their profile, change their password, like blogs, and comment.
- Administrators can create, edit, publish, and delete blogs; manage categories; review comments and engagement; and receive activity notifications.
- Dashboard charts, metrics, and recent activity are populated from application data.

## Technology

- PHP 8.2+
- Laravel 12
- MySQL or SQLite (SQLite requires the PHP SQLite PDO extension)
- Spatie Laravel Permission for role-based access
- Bootstrap 5, custom CSS, Poppins, and Chart.js
- Vite, Node.js, and npm for frontend assets

## Requirements

- PHP 8.2 or newer with the extensions required by Laravel and your selected database driver
- Composer
- Node.js and npm
- MySQL, MariaDB, or SQLite

## Installation

1. Clone the repository and enter the project directory.
2. Install PHP and JavaScript dependencies:

   ```bash
   composer install
   npm install
   ```

3. Create the local environment file and application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Configure the database connection in `.env`. For MySQL, create the database and set `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`. For SQLite, set `DB_CONNECTION=sqlite` and configure `DB_DATABASE` to an existing writable database file.
5. Run migrations and load the development demo data:

   ```bash
   php artisan migrate --seed
   ```

6. Link public uploads and build frontend assets:

   ```bash
   php artisan storage:link
   npm run build
   ```

7. Start the Laravel development server:

   ```bash
   php artisan serve
   ```

Open the local URL printed by Artisan. For frontend development with Vite hot reload, use `npm run dev` in a separate terminal.

## Demo accounts

The seeders create demo accounts for local development:

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@blogflow.com` | `admin123` |
| User | `user@blogflow.com` | `user123` |

Do not use these seeded credentials in a production deployment. Public registrations always receive the `user` role. Grant the `admin` role only to trusted accounts through a controlled administrative process.

## Main routes

| Path | Access | Purpose |
| --- | --- | --- |
| `/` | Public | Home page and platform overview |
| `/blog` | Public | Searchable and paginated published blogs |
| `/blog/{slug}` | Public | Article details and comments |
| `/category/{slug}` | Public | Published articles in a category |
| `/register`, `/login` | Guest | Account registration and sign-in |
| `/profile` | Signed in | Profile, avatar, and password settings |
| `/admin/dashboard` | Admin | Admin dashboard |
| `/admin/blogs` | Admin | Blog management |
| `/admin/categories` | Admin | Category management |
| `/admin/notifications` | Admin | Admin activity notifications |

## Testing

Run the test suite with:

```bash
php artisan test
```

The test configuration uses an in-memory SQLite database. Install/enable `pdo_sqlite` for the PHP CLI if the tests report `could not find driver`.

## Notes

- `php artisan migrate --seed` is intended for local/demo data. Review seeders and replace demo credentials before deployment.
- Configure a real mail transport in `.env` to send password-reset emails.
- Contact and newsletter submissions are saved in the database; a mail delivery or newsletter provider integration is not configured by default.

## License

This project uses the MIT license declared in `composer.json`.
