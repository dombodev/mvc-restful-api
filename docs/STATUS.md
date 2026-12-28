# Status

## Now

The app runs from a fresh clone, all documented API routes work, every page
shares one responsive layout, and `ops/gate.sh` checks style, types and tests.

## Done

- `fix/login-limit-unique-email`: five wrong passwords block an email for 15 minutes,
  in the login and the sign-up form, and `login.email` is unique. Databases from before
  2026-12-28 need `_mysql/migrations/2026-12-28_login_limits.sql`.
- `fix/container-names`: containers and the image are named after the Compose
  project, so this app runs next to others that used the same fixed names.
- `chore/upgrade-php`: PHP 8.6 instead of 8.2, and every Composer package updated,
  which closes the security advisories against `phpdotenv` 5.6.
- `fix/session-and-key-change`: a changed `SECRET_KEY` no longer locks anyone out,
  the session cookie is `HttpOnly` and `SameSite=Lax`, and logout ends the session
  and needs its own form.
- `chore/rename-default-branch`: the default branch is `main`, in the hook, the deny
  rules and the docs too.
- `chore/license-and-ci`: MIT `LICENSE`, and a CI workflow that runs `ops/gate.sh`
  on every pull request and weekly on `main`.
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
done. What is left, in the suggested order:

1. **Feature:** POST and PUT save made-up data. Let them take real, validated input.
2. **Feature:** lists return every row. Add pagination.
3. **Docs:** no `AGENTS.md`.

## Git

GitHub is the main repo; GitLab is a push-only backup. `git push` goes to both,
but a PR merged on GitHub reaches GitLab only after `git pull --ff-only` and
`git push origin main`. The pre-push hook allows that push because `main`
then equals what GitHub has.
