# Status

## Now

The app runs from a fresh clone, all documented API routes work, every page
shares one responsive layout, and `ops/gate.sh` checks style, types and tests.

## Done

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

1. **Fix:** after `SECRET_KEY` changes, nobody with an older refresh token can log
   in. `Login::checkRefreshToken()` refuses it instead of replacing it.
2. **Fix:** the session cookie has no `HttpOnly` or `SameSite` flag, and logout
   keeps the session and works from a plain link.
3. **Fix:** wrong passwords are not limited or slowed down.
4. **Fix:** `login.email` has no unique index, so two sign-ups at the same moment
   could share an email. Needs a schema change.
5. **Upgrade:** PHP 8.2 gets no security fixes after 2026-12-31.
6. **Feature:** POST and PUT save made-up data. Let them take real, validated input.
7. **Feature:** lists return every row. Add pagination.
8. **Docs:** no `AGENTS.md`.

## Git

GitHub is the main repo; GitLab is a push-only backup. `git push` goes to both,
but a PR merged on GitHub reaches GitLab only after `git pull --ff-only` and
`git push origin main`. The pre-push hook allows that push because `main`
then equals what GitHub has.
