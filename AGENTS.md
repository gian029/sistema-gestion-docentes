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
- **Frontend:** Bootstrap 5.3.8 (primary, via CDN), JavaScript nativo con `fetch`, AlertifyJS, Font Awesome 6, FullCalendar 6
- **Secondary CSS:** Tailwind CSS + Alpine.js (only in the auth/Breeze views; do not replace Bootstrap)
- **Testing:** Pest PHP (not PHPUnit)
- **Database:** MariaDB (mysql driver)

> jQuery, Select2, SweetAlert2 and PaginationJS **no se usan** (estuvieron en `package.json`: jQuery/Select2 se retiraron en `caa7a1d` y SweetAlert2/PaginationJS en `d26c0e0`). Los datos dinámicos se cargan con `fetch` nativo; Bootstrap por CDN; Tailwind solo en las vistas de auth/guest.

## Architecture

- `app/Http/Controllers/` - Controllers (Auth/, ProfileController)
- `app/Models/` - Eloquent models (19; the auth model is `Acceso`, table `acceso`, PK `codAcceso`)
- `routes/web.php` - Web routes
- `resources/views/` - Blade templates (auth/, components/, layouts/, profile/)
- `database/migrations/` - Migrations (users, cache, jobs)

## Conventions

- **Code style:** Laravel Pint (`./vendor/bin/pint`)
- **Testing:** Pest PHP with `RefreshDatabase` trait
- **Frontend:** Vite entry points: `resources/css/app.css`, `resources/css/custom.css`, `resources/js/app.js`
- **Database:** MariaDB via mysql driver, migrations use `database/migrations/`

## Comunicación con el usuario

- Toda respuesta se escribe **en español** y se revisa antes de enviarse: sin errores de ortografía ni de escritura.
- Cuando se use un **término técnico** (palabra en inglés, sigla o jerga), se explica su significado entre paréntesis (en lenguaje simple) la primera vez que aparezca en la conversación.

## Gotchas

- Tests run against a dedicated MariaDB database `db_entrenamiento_test` (see `phpunit.xml`); create it before running the suite. `RefreshDatabase` does `migrate:fresh`, so never point tests at `db_entrenamiento`.
- `composer test` clears config cache before running tests
- Frontend currently includes Tailwind CSS and Bootstrap 5. Bootstrap is the primary styling framework for the training project.
- Follow the 6 phases of the training guide for development

## Constraints

- Do not change versions, dependencies, .env, or important configuration
- Do not make commits or git push automatically
- Do not include passwords, API keys, tokens, or other secrets in AGENTS.md

## Definición de terminado

Todo cambio de código se da por terminado **solo** cuando cumple los cuatro puntos:

- **a) Test:** incluye al menos un test Pest que lo cubra. Para bugs y fallos de seguridad, un **test de regresión** que falle sin el arreglo.
- **b) Suite completa:** pasa `php artisan test` en su totalidad y se reporta el resultado (passed / failed).
- **c) CHANGELOG.md:** se anota la entrada con **fecha**, **qué cambió** y **qué hallazgo de AUDITORIA_PROYECTO.md cierra** (por título del hallazgo, no por número).
- **d) CONTEXTO_PROYECTO.md:** se actualiza **solo** si el cambio es estructural.

En AUDITORIA_PROYECTO.md no se reescribe lo original; solo se agregan notas fechadas al final como "Actualización".
