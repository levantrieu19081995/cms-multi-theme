# Repository Guidelines

## Project Structure & Module Organization

This is a Laravel 12 / PHP 8.2+ CMS with a multi-theme public frontend. Core code is in `app/`; reusable modules are in `Modules/CmsBackend` and `Modules/CmsFrontend`. Routes, configuration, migrations/seeders, and shared Blade views live in `routes/`, `config/`, `database/`, and `resources/`. Theme views/assets are under the frontend module; `scripts/theme-profiles.mjs` is the build registry. Tests are in `tests/Unit` and `tests/Feature`; design notes are in `docs/` and `README.md`.

## Build, Test, and Development Commands

Install dependencies with `composer install` and `npm install`.

- `npm run dev:all` runs Laravel and Vite for all themes.
- `npm run dev:default`, `npm run dev:nbd`, or `npm run dev:bda` runs one theme.
- `npm run build` builds enabled assets; `npm run build:all-themes` or `npm run build:<theme>` creates profile builds.
- `node scripts/theme-build.mjs <all|theme> --check-only` validates registry and Blade `@vite()` references without building.
- `php artisan test` runs PHPUnit; target a file or filter for focused work.
- `vendor/bin/pint` formats PHP; `php artisan optimize:clear` refreshes cached application state.

## Coding Style & Naming Conventions

Use four spaces, LF line endings, and a final newline (`.editorconfig`). Follow Laravel conventions: StudlyCase classes, camelCase methods/variables, and lowercase kebab-case theme keys such as `ban-de-an`. Run Pint for PHP and the repository Prettier configuration for JS/CSS. Keep controllers theme-neutral; resolve public views through `ScreenTheme` and register assets in `scripts/theme-profiles.mjs`.

## Testing Guidelines

PHPUnit 11 provides Unit and Feature suites. Name tests by behavior, e.g. `BandeanV2ThemeTest.php` or `HomepageCoreTest.php`. The default PHPUnit configuration points at a blocked database; never run tests against valuable development data. Use a dedicated test database or SQLite in-memory settings for persistence tests.

## Commit & Pull Request Guidelines

Recent commits use concise, imperative descriptions, often scoped by feature (for example, `Menu manager: ...` or `Fix 403 page ...`). Keep commits focused. Pull requests should describe the change, list verification commands, mention migrations/configuration changes, and include screenshots for UI/theme work. Update `README.md` or `docs/` when changing architecture or deployment behavior.

## Security & Configuration

Never commit `.env`, database backups, deployment archives, tokens, or `storage/` contents. Theme builds change assets only, not data isolation; deploy each project with its intended database and profile. Read `CLAUDE.md` and relevant `docs/` guides before changing themes, layouts, permissions, or social integrations.
