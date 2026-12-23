# Status

## Now

The app runs from a fresh clone, all documented API routes work, every page
shares one responsive layout, and `ops/gate.sh` checks style, types and tests.

## Done

- `chore/license-and-ci`: MIT `LICENSE`, and a CI workflow that runs `ops/gate.sh`
  on every pull request and weekly on `master`.
- `fix/login-hardening`: a login gets a new session ID, and the login and sign-up
  forms require a CSRF token.
- `docs/readme-refresh`: new README with a quick start, an architecture diagram
  and current screenshots.
- `refactor/backend-tidy`: commented-out code is gone and every setting is read
  through `Classes/Config.php`.
- `fix/login-register`: any password that registers can also log in, bad sign-up
  fields are refused with a message, and messages show once from the session.
- `fix/token-trust`: a new access token comes only from the refresh token in the
  user's own session, access and refresh tokens are no longer interchangeable,
  the CSRF token is required, and no token sits in the request form.
- `chore/quality-gate`: `ops/gate.sh`, the pre-push hook and the deny rules.

## Next

Every step of [docs/plans/portfolio-refresh.md](plans/portfolio-refresh.md) is
done. New work starts with a new plan.

## Parked

- No `AGENTS.md`.
- `login.email` has no unique index, so two sign-ups at the same moment could
  share an email. Needs a schema change.

## Git

GitHub is the main repo; GitLab is a push-only backup. `git push` goes to both,
but a PR merged on GitHub reaches GitLab only after `git pull --ff-only` and
`git push origin master`. The pre-push hook allows that push because `master`
then equals what GitHub has.
