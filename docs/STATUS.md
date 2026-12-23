# Status

## Now

The app runs from a fresh clone, all documented API routes work, every page
shares one responsive layout, and `ops/gate.sh` checks style, types and tests.

## Done

- `refactor/backend-tidy`: commented-out code is gone and every setting is read
  through `Classes/Config.php`.
- `fix/login-register`: any password that registers can also log in, bad sign-up
  fields are refused with a message, and messages show once from the session.
- `fix/token-trust`: a new access token comes only from the refresh token in the
  user's own session, access and refresh tokens are no longer interchangeable,
  the CSRF token is required, and no token sits in the request form.
- `chore/quality-gate`: PHPStan, PHPCS and all tests pass; the gate, the
  pre-push hook and the deny rules exist, so a session can ship this repo.
- `feature/ui-refresh`: one layout and stylesheet, a response console, a decoded
  token page. Design: [docs/plans/ui-refresh.md](plans/ui-refresh.md).

## Next

Step 5, the README, on `docs/readme-refresh`. Read
[docs/plans/portfolio-refresh.md](plans/portfolio-refresh.md). Model: Sonnet.

Opening line: "Start step 5 of docs/plans/portfolio-refresh.md, the README."

## Parked

- The README screenshots still show the old design (step 5).
- No CI workflow: the gate is the only check.
- No `AGENTS.md`.

## Git

GitHub is the main repo; GitLab is a push-only backup. `git push` goes to both,
but a PR merged on GitHub reaches GitLab only after `git pull --ff-only` and
`git push origin master`. The pre-push hook allows that push because `master`
then equals what GitHub has.
