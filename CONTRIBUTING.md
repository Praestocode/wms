# Contributing

## Naming

- Database tables: plural, snake_case (`locations`)
- Columns: snake_case (`aisle`, `created_at`)
- Eloquent models: singular, PascalCase (`Location`)
- Routes and endpoints: plural, kebab-case where multi-word
- React components: PascalCase, one component per file

## Commits

Format: `<type>(<scope>): <description>`

Types:

- `feat` — new functionality
- `fix` — bug fix
- `refactor` — code changes, behaviour does not
- `test` — tests added or changed
- `docs` — documentation
- `chore` — dependencies, configuration, setup

Scope is optional and names the area touched: `backend`, `frontend`, `docker`, or a domain area such as `locations`, `picking`.

Description rules:

- imperative present tense: `add location model`, not `added` or `adds`
- lowercase initial, no trailing period, under ~50 characters
- states what the commit does, not which files it touches
- no manual numbering: git already orders the history

One commit is one complete logical unit. If the description needs an "and", it is probably two commits.

For non-trivial commits, a blank line after the title followed by a body explaining why the change was made — the what is readable from the diff.

## Workflow

1. Pull the current branch.
2. Write code.
3. Format the files touched by the current work.
4. Lint the client.
5. Verify in non-destructive mode.
6. Commit.

Before every push, run the non-destructive verification on both sides. A failing linter is never committed.

## Commands

All commands run inside the containers. Service names are the ones declared in `docker-compose.yml`: `backend`, `frontend`, `mysql`.

Backend (PHP, Laravel):

    docker compose exec --workdir /var/www/html backend composer lint
    docker compose exec --workdir /var/www/html backend composer lint:test

Frontend (TypeScript, React):

    docker compose exec frontend npm run format
    docker compose exec frontend npm run format:check
    docker compose exec frontend npm run lint

## Code style

- Style-only changes go in their own commit, never mixed with behaviour.
- `backend/pint.json`, `frontend/eslint.config.js` and `frontend/.prettierrc` are the single source of truth. Editor settings must not override them.
- PHP files declare strict types; Pint adds the declaration.

## Docker notes

- The frontend image is based on Alpine, which uses the musl C library, while the host uses glibc. Some packages under Vite, such as `esbuild` and `rollup`, ship a binary compiled for one or the other, so dependencies installed on the host do not run inside the container.
- The bind mount `./frontend:/app` hides the `node_modules` built into the image. The anonymous volume declared on `/app/node_modules` in `docker-compose.yml` restores it: being mounted deeper, it takes precedence, and Docker initialises it from the image the first time it is created.
- Frontend dependencies therefore exist in two independent copies: the volume, used by the dev server inside the container, and `frontend/node_modules` on the host, read by editors for type information. A new package has to be installed on both sides, or one of them falls behind.
- After rebuilding the frontend image, recreate the anonymous volume that holds `node_modules`, otherwise the container keeps the old one: `docker compose up -d --build --renew-anon-volumes`.
- The production Dockerfile, still to be written, uses `npm ci` instead of `npm install`, so builds install the versions locked in `package-lock.json`.
- A glibc base image, such as `node:22-bookworm-slim`, would in principle make the host copy usable inside the container and remove the need for the anonymous volume, at the cost of requiring Node on the host to start the project. Untested, not adopted; worth revisiting when the production Dockerfile is written.