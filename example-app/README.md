# example-app

Laravel PHP demo app inside the `coolify-laravel-php` monorepo. Public Posts/Stack demos built on [Laravel PHP](https://laravel.com/php) to validate a Coolify template and explore the framework: queues, broadcasting/WebSockets, Inertia navigation, optional SSR, events, listeners, and console commands.

Docs used while building: https://laravel.com/php and the Laravel installation / framework docs.

This application was scaffolded with the Laravel installer (`laravel new example-app --php …`), then implemented from scratch using Laravel PHP conventions (controllers, form requests, Eloquent, jobs, events, Pest tests). Views/UX mirror the sibling Coolify Laravel for Go demo, but the backend is classic Laravel PHP.

## Quick start (local)

1. Copy env and set secrets locally (never commit `.env`):

   ```sh
   cp .env.example .env
   php artisan key:generate
   # set DB_* (Postgres recommended) and optional Reverb values
   ```

2. Install and migrate:

   ```sh
   composer install
   npm install
   php artisan migrate
   ```

3. Run the app (HTTP + queue worker + Vite):

   ```sh
   composer run dev
   ```

4. Open `http://localhost:8000`, then **Stack demos**.

### Dedicated stack demos

| Demo | URL | What it proves |
| --- | --- | --- |
| CRUD app | `/posts` | Inertia CRUD, validation, events/listeners, queued `ProcessPost` |
| SSR | `/demos/ssr` | `INERTIA_SSR` flag, SSR URL, unique marker for View Source checks |
| Reverb | `/demos/reverb` | Broadcast ping on public `demo` channel; Echo receives `.demo.ping` |
| Queue | `/demos/queue` | Dispatches `CompleteQueueRun`; status pending → running → completed (~2s) |

Hub page: `/demos`.

### Optional realtime (Reverb)

```ini
BROADCAST_CONNECTION=reverb
REVERB_APP_ID=...
REVERB_APP_KEY=...
REVERB_APP_SECRET=...
```

```sh
php artisan reverb:start
```

Keep `composer run dev` running so the **queue worker** can deliver broadcasts. Then open `/demos/reverb` (two tabs) and click **Broadcast ping**.

### Optional Inertia SSR

```ini
INERTIA_SSR=true
```

```sh
npm run build:ssr
php artisan inertia:start-ssr
```

Open `/demos/ssr`, hard-refresh, and View Source for the `ssr-marker-…` string in the HTML.

## What to exercise (Coolify / manual checklist)

| Capability | How to verify |
| --- | --- |
| Health | `GET /up` returns OK |
| Dedicated SSR demo | `/demos/ssr` — enable SSR process; marker present in View Source |
| Dedicated Reverb demo | `/demos/reverb` — `php artisan reverb:start` + broadcast ping appears live |
| Dedicated queue demo | `/demos/queue` — dispatch run; status completes while worker is up |
| Inertia navigation | Welcome → Stack demos → CRUD / SSR / Reverb / Queue without full page reloads |
| CRUD + validation | Stack demos → CRUD app; create/update/delete posts; empty create form shows field errors |
| Events + listeners | Creating a post logs `post created` (listener `LogPostCreated`) |
| Queues (Posts) | New posts start with `processed_at` empty; after worker runs, Show/Index show **Processed by queue** |
| Broadcasting (Posts) | With Reverb: two Posts tabs; create a post — live Echo notice + list refresh |
| Commands | `php artisan posts:stats` prints `total` / `processed` / `pending` |
| Schedule | `posts:stats` is scheduled hourly (`routes/console.php`); run `php artisan schedule:list` / `schedule:run` as needed |
| API smoke | `GET /api/version` returns JSON with the framework version |

## Coolify / production process contract

Packaging lives in [`../coolify`](../coolify). This `example-app` is the **validation target** for that template inside the monorepo.

**Own site:** copy `coolify/` into your repo → [Use with a separate GitHub repo](../coolify/README.md#use-with-a-separate-github-repo).

**This demo:** set `APP_PATH: example-app` → [Deploy this monorepo](../coolify/README.md#deploy-this-monorepo-example-app).

| Process | Command / notes |
| --- | --- |
| Web | nginx + php-fpm serving `public/` on port `8000` (health path `/up`) |
| Queue worker | `php artisan queue:work` (broadcasts are queued by default) |
| Scheduler | `php artisan schedule:work` |
| Reverb (optional) | `php artisan reverb:start` when `ENABLE_REVERB=true` / `BROADCAST_CONNECTION=reverb` |
| SSR (optional) | `php artisan inertia:start-ssr` after image build with `BUILD_SSR=true` |
| Release | `php artisan migrate --force` (and `npm run build` / `build:ssr` in the image) |

Required env names are listed in [`.env.example`](.env.example) and [`../coolify/env.example`](../coolify/env.example). Inject secrets in Coolify; do not bake them into the image or git.

## Tests

```sh
npm run build
php artisan test
```

Feature tests use sqlite `:memory:` (see `phpunit.xml`) with `RefreshDatabase`.

Coverage includes Posts CRUD, validation, queue dispatch + `ProcessPost` / `CompleteQueueRun` jobs, demo Reverb pings, `PostCreated` / `PostProcessed` events, the listener, `posts:stats`, and the `/demos/*` pages.

CI runs the same suite (plus frontend typecheck) via [`.github/workflows/test.yml`](../.github/workflows/test.yml).

## Agent / Cursor helpers

- [`AGENTS.md`](AGENTS.md) — project layout and conventions
- [`PROMPT.md`](PROMPT.md) — original request that produced this demo

## License

MIT — see [LICENSE.md](LICENSE.md).
