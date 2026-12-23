# Status

## Now

The app runs from a fresh clone, all documented API routes work, and every page
shares one responsive layout.

## Done

- `feature/ui-refresh`: one layout and stylesheet, a response console with the
  "How it works" strip, a decoded token page, and visible error messages.
  Refreshing the access token works. Design:
  [docs/plans/ui-refresh.md](plans/ui-refresh.md).
- `fix/write-routes`: POST, PUT, and DELETE work again, with integration tests.
- `chore/run-anywhere`: `docker compose up --build` works from a fresh clone.

## Next

Step 4, the backend tidy, on `refactor/backend-tidy`. Read
[docs/plans/portfolio-refresh.md](plans/portfolio-refresh.md). Model: Opus,
high effort: it closes trust gaps in the login and token code.

Opening line: "Start step 4 of docs/plans/portfolio-refresh.md, the backend
tidy."

## Known failures (fixed in step 4)

- `DatabaseTest` always fails: hardcoded credentials.
- PHPStan and PHPCS need their paths passed by hand: both configs point at
  paths that don't exist.

## Parked

- The README screenshots still show the old design (step 5).
- No `ops/gate.sh` or `.githooks/pre-push` yet, so a session can't ship this
  repo itself.

## Git

GitHub is the main repo; GitLab is a push-only backup. `git push` goes to both,
but a PR merged on GitHub reaches GitLab only after `git pull --ff-only` and
`git push origin master`.
