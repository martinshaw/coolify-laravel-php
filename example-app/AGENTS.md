# Laravel PHP Application

This is a full-stack Laravel PHP application with an Inertia + React + TypeScript + Tailwind frontend.

Framework reference: https://laravel.com/php

## Project Layout

- `bootstrap/app.php` — Application configuration (routing, middleware, trusted proxies, health).
- `routes/` — Route definitions (`web.php`, `api.php`, `channels.php`, `console.php`).
- `app/Http/Controllers/` — Controllers organized by resource / demo.
- `app/Http/Requests/` — Form request validation.
- `app/Models/` — Eloquent models.
- `app/Console/Commands/` — Artisan commands.
- `app/Jobs/` — Queued jobs.
- `app/Events/` & `app/Listeners/` — Application events and listeners.
- `database/` — Migrations, seeders, and factories.
- `resources/js/pages/` — Inertia React page components.
- `tests/Feature/` — Pest feature tests.

## Commands

- Run tests: `php artisan test` (build assets first with `npm run build` when asserting Inertia pages)
- Artisan: `php artisan <command>` (e.g. `route:list`, `migrate`, `posts:stats`)
- Format PHP: `vendor/bin/pint`
- Typecheck frontend: `npm run types:check`
- Build frontend assets: `npm run build` (or `npm run build:ssr` for SSR)

## Conventions

- Prefer Laravel PHP conventions: controllers, form requests, Eloquent, jobs, events, listeners, Pest tests.
- Keep controllers lean and resource-oriented (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`).
- Do not commit `.env` or secrets; use `.env.example` placeholders only.
- Coolify proxy trust belongs in `bootstrap/app.php` (`trustProxies`).
