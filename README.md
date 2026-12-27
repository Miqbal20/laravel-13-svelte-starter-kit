# Nova

A starter app built with Laravel 13, Inertia 3 and Svelte 5. It ships with a landing page, sign-in, a dashboard, project management and a settings area, so you can start on your own features instead of the plumbing.

![Landing page](docs/screenshots/landing.png)

## Features

- Sign in, sign out and password reset (public registration is off)
- Projects with create, view, edit and delete in dialogs, private to each user
- Site title, meta tags and logo editable from the settings
- Activity log and IP blocking per account
- English and Indonesian, light and dark theme
- Responsive layout with a sidebar that collapses to icons

## Stack

| Area     | Tools                                                   |
| -------- | ------------------------------------------------------- |
| Backend  | Laravel 13, Fortify, SQLite by default                  |
| Frontend | Svelte 5, Inertia 3, TypeScript, Tailwind CSS 4         |
| Quality  | Pest, Pint, PHPStan, svelte-check, Vite+ (lint, format) |

## Requirements

- PHP 8.4.1 or newer, with the `pdo_sqlite`, `sqlite3`, `fileinfo` and `zip` extensions
- Composer 2
- Node.js 22.18+, 24.11+ or 26+

## Getting Started

```bash
git clone git@github.com:Miqbal20/laravel-13-svelte-starter-kit.git
cd laravel-13-svelte-starter-kit
composer setup
php artisan db:seed   # optional: demo account and projects
composer run dev
```

Then open <http://localhost:8000>.

`composer setup` installs the dependencies, creates `.env`, generates the app key, runs the migrations, links the public storage (used by the logo) and builds the assets.

> On a slow disk, mostly on Windows, `composer install` can hit Composer's 300 second limit. Run `COMPOSER_PROCESS_TIMEOUT=0 composer setup` (PowerShell: `$env:COMPOSER_PROCESS_TIMEOUT=0; composer setup`).

## Accounts

### Demo account

`php artisan db:seed` creates a user with 24 sample projects. It is for local use only; **never seed it on a public server**.

| Email              | Password   |
| ------------------ | ---------- |
| `test@example.com` | `password` |

### Create your own user

Registration is disabled, so create users from the console:

```bash
php artisan tinker
```

```php
App\Models\User::create([
    'name' => 'Your Name',
    'email' => 'you@example.com',
    'password' => 'choose-a-strong-password',
])->markEmailAsVerified();
```

The password is hashed automatically. `markEmailAsVerified()` is required, because the app pages only open for verified users.

## Pages

| Page            | Path                   | Access                      |
| --------------- | ---------------------- | --------------------------- |
| Landing         | `/`                    | Public                      |
| Login           | `/login`               | Guest                       |
| Forgot password | `/forgot-password`     | Guest                       |
| Dashboard       | `/dashboard`           | Signed in                   |
| Projects        | `/projects`            | Signed in                   |
| General         | `/settings/general`    | Signed in                   |
| Profile         | `/settings/profile`    | Signed in                   |
| Security        | `/settings/security`   | Signed in, password confirm |
| Activity log    | `/settings/activity`   | Signed in, password confirm |
| Appearance      | `/settings/appearance` | Signed in                   |

### Landing

The public front page: navigation, hero with a dashboard preview, feature cards, a call to action and a footer. The language and theme can be switched before signing in. It is shown at the top of this file.

### Login

Email and password, with "remember me", a show/hide password button and a link to reset the password. Repeated failed attempts are rate limited.

![Login](docs/screenshots/login.png)

### Forgot password

Sends a password reset link. With the default `MAIL_MAILER=log`, the email is written to `storage/logs/laravel.log` instead of being sent.

![Forgot password](docs/screenshots/forgot-password.png)

### Dashboard

An overview with summary cards, a weekly activity chart, recent activity and the next three unfinished projects by due date.

The project total and the project table come from the database. **The other cards, the chart and the recent activity are sample data** (`resources/js/lib/sample-data.ts`).

![Dashboard](docs/screenshots/dashboard.png)

### Projects

All of your projects, newest first, with totals, search, a status filter and pagination. Each row has view, edit and delete buttons. A project you just created is shown on the first page and highlighted for a moment.

![Projects](docs/screenshots/projects.png)

Creating and editing happen in a dialog:

![Edit project dialog](docs/screenshots/project-edit.png)

### Settings: General

The site title, meta description, meta keywords and logo (PNG, JPG or WebP, at most 1 MB). The title and logo are used across the app.

There are no user roles, so **any signed-in user can change these settings**.

![General settings](docs/screenshots/settings-general.png)

### Settings: Profile

Change your name and email address, or delete your account.

![Profile settings](docs/screenshots/settings-profile.png)

### Settings: Security

Change your password.

![Security settings](docs/screenshots/settings-security.png)

Security and Activity log ask for your password again in a dialog:

![Confirm password dialog](docs/screenshots/confirm-password.png)

### Settings: Activity log

Recent sign-ins and account changes with browser and IP address. You can block an IP address from using your account.

![Activity log](docs/screenshots/settings-activity.png)

### Settings: Appearance

Choose a light, dark or system theme.

![Appearance settings](docs/screenshots/settings-appearance.png)

## Layout

| Dark theme                                         | Collapsed sidebar                                            |
| -------------------------------------------------- | ------------------------------------------------------------ |
| ![Dark theme](docs/screenshots/dashboard-dark.png) | ![Collapsed sidebar](docs/screenshots/sidebar-collapsed.png) |

| Mobile dashboard                                              | Mobile menu                                              |
| ------------------------------------------------------------- | -------------------------------------------------------- |
| <img src="docs/screenshots/mobile-dashboard.png" width="300"> | <img src="docs/screenshots/mobile-menu.png" width="300"> |

The search field and the notification button in the top bar are placeholders and do nothing yet.

## Scripts

| Command             | What it does                                              |
| ------------------- | --------------------------------------------------------- |
| `composer run dev`  | Starts the PHP server, queue, logs and Vite               |
| `composer ci:check` | Lint, format check, type checks, JavaScript and PHP tests |
| `composer test`     | PHP lint, static analysis and tests                       |
| `composer lint`     | Fixes PHP code style                                      |
| `npm run check:fix` | Fixes JavaScript and Svelte lint and formatting           |
| `npm run build`     | Builds the production assets                              |

## Project Layout

```text
app/                    Controllers, requests, models
resources/js/pages/     One Svelte file per page
resources/js/components/nova/   Shared UI (table, modal, sidebar, ...)
resources/js/lib/i18n/  English and Indonesian texts
database/               Migrations, factories, seeders
tests/Feature/          Pest tests
docs/planning/          PRD, ERD and phases
docs/design/            HTML mockups
```

## License

[MIT](LICENSE)
