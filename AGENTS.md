# Repository Guidelines

## Project Structure

This is a Laravel 13 CRM with a Filament 4 administration panel. Domain models live in `app/Models`, workflow state enums in `app/Enums`, and Filament resources and pages in `app/Filament`. Application routes are split between `routes/web.php` and `routes/api.php`. Database migrations and factories live under `database/`. Frontend entry points are in `resources/js` and `resources/css`; Vite writes production assets to `public/build`.

The workflow feature is provided by `xentixar/workflow-manager`. Its panel registration is in `app/Providers/Filament/AdminPanelProvider.php`, package options are in `config/workflow-manager.php`, and `App\Models\Task` exposes its states through `App\Enums\TaskStatus`.

## Setup and Development Commands

Every shell command in this repository must be prefixed with `rtk`.

- `rtk composer install` installs the locked PHP dependencies.
- `rtk npm install` installs the locked frontend dependencies.
- `rtk php artisan migrate` applies CRM, permission, and workflow schemas.
- `rtk php artisan serve` starts the local application.
- `rtk npm run dev` starts Vite in development mode.
- `rtk npm run build` creates production frontend assets.
- `rtk vendor/bin/pint` formats PHP files.

Do not delete `composer.lock` or `package-lock.json`; both are required for reproducible builds.

## Tests

Tests use PHPUnit with an in-memory SQLite database configured in `phpunit.xml` and `.env.testing`. Put HTTP, database, authentication, Filament, and workflow integration coverage in `tests/Feature`. Keep enum and isolated model-contract coverage in `tests/Unit`.

Run the complete suite with:

`rtk php artisan test`

Name tests after observable behavior, use `RefreshDatabase` for persisted state, and assert authorization failures as well as successful paths. When adding a Filament resource, extend `tests/Feature/Filament/ResourcePagesTest.php` so both its index and create page are smoke-tested.

## Change Discipline

Keep migrations reversible and preserve existing production data during schema transitions. Prefer package APIs over copying vendor code. Before handoff, run Pint, the complete test suite, the Vite production build, `rtk composer validate --strict`, and dependency audits.
