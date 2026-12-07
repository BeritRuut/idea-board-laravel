# Idea Board — Laravel 12

A Laravel 12 project source package for a personal idea-management application built with Blade, Tailwind CSS, vanilla JavaScript, SQLite, and Pest.

## Features

- Registration, login, logout, and profile editing
- Create, read, update, and delete ideas
- Per-user data isolation and policy-based authorization
- Draft, in-progress, and completed statuses
- Status filtering and pagination
- Links, featured image uploads, and actionable steps
- Database and email notifications
- Queue-ready notification delivery
- Feature tests for authentication, ownership, and idea creation

## Requirements

- PHP 8.2+
- Composer 2
- Node.js 20+
- npm

## Install on Windows

1. Extract this folder.
2. Open it in VS Code.
3. Open Terminal → New Terminal.
4. Run:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Force database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
```

5. Start the app:

```powershell
php artisan serve
```

6. Open http://127.0.0.1:8000

Demo account after seeding:

- Email: `demo@example.com`
- Password: `password`

Change or delete this demo account before deploying publicly.

## Development mode

Open a second terminal and run:

```powershell
npm run dev
```

For queued notifications, use another terminal:

```powershell
php artisan queue:work
```

The example `.env` uses the `log` mail driver. This records email output in `storage/logs/laravel.log`; configure a real mail provider before production use.

## Run tests

```powershell
php artisan test
```

## Important notes

- This is a Laravel application source package, not a pre-installed runtime. Composer and npm dependencies must be installed on your computer.
- Run the commands above before opening the app.
- Review `.env` and set `APP_DEBUG=false` in production.
- Configure a production database, mail transport, queue worker, HTTPS, and backups before deployment.
- The profile form updates the email address but does not yet implement email verification or notify the previous address.
- Image upload validation is included; configure file size limits on your PHP/web server for production.
- This starter has not been executed in your local Windows environment. Run the setup and tests, then share any error output so it can be corrected.
