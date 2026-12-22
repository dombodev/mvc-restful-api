# Status

## Now

The app runs from a fresh clone, and all documented API routes work.

## Done

- `fix/write-routes`: POST, PUT, and DELETE work again, with integration tests.
- `chore/run-anywhere`: `docker compose up --build` works from a fresh clone.

## Next

Step 3, the UI refresh, on `feature/ui-refresh`. Read
[docs/plans/portfolio-refresh.md](plans/portfolio-refresh.md). Model: Opus,
high effort.

Opening line: "Start step 3 of docs/plans/portfolio-refresh.md, the UI refresh.
Show me the proposed layout before building it."

## Known failures (fixed in step 4)

- `DatabaseTest` always fails: hardcoded credentials.
- PHPStan and PHPCS need their paths passed by hand: both configs point at
  paths that don't exist.

## Git

GitHub is the main repo; GitLab is a push-only backup. `git push` goes to both,
but a PR merged on GitHub reaches GitLab only after `git pull --ff-only` and
`git push origin master`.
