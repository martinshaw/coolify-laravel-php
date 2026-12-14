# coolify-laravel-php

Monorepo for Coolify + Laravel PHP.

- App work lives under `example-app/` — prefer `example-app/AGENTS.md` and Laravel PHP conventions from https://laravel.com/php .
- Coolify packaging lives under `coolify/` (Dockerfile, Compose, nginx, php-fpm, supervisord, deploy docs). Treat it as a **copy-out template** for other GitHub repos; document the flow in `coolify/README.md` and the root `README.md`.
- Standalone app: copy `coolify/`, connect Coolify to that repo. Monorepo demo: set `APP_PATH` to `example-app`.
- Do not commit secrets (`.env`); keep placeholders in `.env.example` / `coolify/env.example` only.
