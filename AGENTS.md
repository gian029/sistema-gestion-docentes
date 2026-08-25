# AGENTS.md

## Quick Start

```bash
composer setup    # Install deps, generate key, migrate, npm install & build
composer dev      # Run server, queue, logs, vite concurrently
```

## Commands

| Task | Command |
|------|---------|
| Setup | `composer setup` |
| Dev server | `composer dev` |
| Tests | `composer test` or `php artisan test` |
| Single test | `php artisan test --filter=TestName` |
| Lint (PHP) | `./vendor/bin/pint` |
| Build frontend | `npm run build` |

## Stack

- **Backend:** Laravel 12.67.0, PHP 8.3.33
- **Auth:** Laravel Breeze (Blade + Alpine)
- **Frontend:** Bootstrap 5.3.8, jQuery, Select2, SweetAlert2, AlertifyJS, PaginationJS
- **Secondary CSS:** Tailwind CSS, Alpine.js (via Breeze, do not replace Bootstrap)
- **Testing:** Pest PHP (not PHPUnit)
- **Database:** MariaDB (mysql driver)

## Architecture

- `app/Http/Controllers/` - Controllers (Auth/, ProfileController)
- `app/Models/` - Eloquent models (User)
- `routes/web.php` - Web routes
- `resources/views/` - Blade templates (auth/, components/, layouts/, profile/)
- `database/migrations/` - Migrations (users, cache, jobs)

## Conventions

- **Code style:** Laravel Pint (`./vendor/bin/pint`)
- **Testing:** Pest PHP with `RefreshDatabase` trait
- **Frontend:** Vite entry points: `resources/css/app.css`, `resources/js/app.js`
- **Database:** MariaDB via mysql driver, migrations use `database/migrations/`

## Gotchas

- Tests use SQLite in-memory (`phpunit.xml` config)
- `composer test` clears config cache before running tests
- Frontend currently includes Tailwind CSS and Bootstrap 5. Bootstrap is the primary styling framework for the training project.
- Follow the 6 phases of the training guide for development

## Constraints

- Do not change versions, dependencies, .env, or important configuration
- Do not make commits or git push automatically
- Do not include passwords, API keys, tokens, or other secrets in AGENTS.md
