# Repository Guidelines

## Project Structure & Module Organization
This repository is split into Symfony (backend) and Vue (frontend), with PostgreSQL as the primary database.
- `backend/` – Symfony app root.
- `backend/src/` – controllers, services, entities.
- `backend/config/` – routes, packages, and DI config.
- `backend/templates/` – Twig views (if used).
- `backend/public/` – web root entrypoint.
- `backend/tests/` – PHPUnit tests mirroring `backend/src/`.
- `backend/var/` – cache and logs (do not commit).
- `frontend/` – Vue app root.
- `frontend/src/` – Vue components, pages, and client logic.
- `frontend/public/` – static assets.
- `.docker/` – nginx/php-fpm configs.
- `docker-compose.yml` – dev stack.

Add new backend modules under `backend/src/` (e.g., `backend/src/Domain/`, `backend/src/Infrastructure/`).

## Build, Test, and Development Commands
Typical commands (adjust to your tooling):
- `docker compose up -d --build` – start nginx/php-fpm/PostgreSQL.
- `docker compose run --rm php composer install` – install backend dependencies.
- `docker compose run --rm php php bin/console` – run Symfony CLI.
- `docker compose run --rm php php bin/console doctrine:migrations:migrate` – run migrations.
- `cd frontend && npm install` – install frontend dependencies.
- `cd frontend && npm run dev` – run the Vue dev server.

If you use Docker or Make, document those aliases here.

## Coding Style & Naming Conventions
Follow Symfony/PHP community standards for backend, and Vue conventions for frontend:
- Indentation: 4 spaces, no tabs.
- Class names: `PascalCase` (e.g., `UserProfile`).
- Methods/variables: `camelCase` (e.g., `findActiveUsers`).
- File names match class names (PSR-4 autoloading).

When added, document formatters/linters (e.g., `php-cs-fixer`, `phpstan`, `psalm`) and their commands.

## Testing Guidelines
No test framework is configured yet. Typical choices:
- Backend: PHPUnit (`backend/tests/*Test.php`, run via `php bin/phpunit`).
- Frontend: Vitest or Jest once added.

Document any coverage thresholds and CI test steps once available.

## Commit & Pull Request Guidelines
No commit conventions are established. If you adopt a standard (e.g., Conventional Commits), document it here with examples.

Pull requests should include:
- A short summary of the change and its impact.
- Linked issues or tickets when applicable.
- Screenshots or logs for UI or behavior changes.

## Database & Configuration Tips
Use PostgreSQL for development and production. Add a `backend/.env.example` with defaults like:
- `DATABASE_URL=postgresql://symfony:password@db:5432/app?serverVersion=15&charset=utf8`

Do not commit secrets; use local overrides (`.env.local`) and CI secrets.
