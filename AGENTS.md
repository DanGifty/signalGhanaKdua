# AGENTS.md

This repository is a standard Laravel 13 application. Use the existing layout and conventions in [README.md](README.md) as the default reference, and keep changes small and framework-native.

## Project Conventions

- Follow Laravel folder conventions: routes in [routes/web.php](routes/web.php), controllers in [app/Http/Controllers](app/Http/Controllers), models in [app/Models](app/Models), and tests in [tests](tests).
- Preserve the current `User` model style in [app/Models/User.php](app/Models/User.php): attribute-based mass-assignment/hidden fields and hashed password casting.
- Use the Vite entry points in [resources/css/app.css](resources/css/app.css) and [resources/js/app.js](resources/js/app.js); the frontend is wired through [vite.config.js](vite.config.js).
- Keep tests compatible with the SQLite in-memory setup defined in [phpunit.xml](phpunit.xml); use factories and migrations rather than persistent test data.
- Prefer concise route definitions for trivial pages, but move app logic into controllers and dedicated classes once behavior grows.

## Commands

- `composer setup` for first-time bootstrap.
- `composer test` for the canonical test run.
- `npm run dev` for local asset development.
- `npm run build` for production asset builds.

## Agent Guidance

- Link to existing docs instead of repeating them.
- If you introduce a new project-specific convention, add it here so future agents can find it quickly.