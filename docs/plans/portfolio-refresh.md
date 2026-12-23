# Portfolio refresh

Agreed 2026-12-07. Goal: make this hand-built project presentable in a
portfolio, while the original handmade work stays as visible as possible.

## Ground rules

- **Stays as written:** `JWTCodec`, `Authentication`, the API front controller
  and its `switch` routing, the `User` and `Movie` models, `Database`, the cURL
  `Request` class.
- No framework, template engine, or build step. Bootstrap 5 and jQuery stay.
- Out of scope: rewriting the `switch` in `ApiController` into a router. It is
  the heart of what was built by hand, and it works.

## Steps

One branch and one GitHub PR per step, straight into `master`.

### 1. Runs anywhere — `chore/run-anywhere`

One `.env.example` with working defaults, Composer in the image, configurable
port, relative AJAX URLs, a single demo account in the seed.

### 2. Write routes — `fix/write-routes`

Restores the `id` checks for POST, PUT, and DELETE that commit `84dd467`
reversed, with integration tests. The response page shows the record's ID.

### 3. UI refresh — `feature/ui-refresh`

- One shared, mobile-first layout and one stylesheet; every page goes through
  the existing `View` class.
- Response page becomes a readable console: method, URL, status badge,
  formatted JSON.
- Token page shows the JWT decoded into header, payload, and expiry.
- "How it works" strip on the response page: form, `AppController`, cURL, API
  front controller, JWT check, model.
- Images and placeholders are local SVGs; nothing hotlinked.
- Empty states and error messages replace the blank "User:" and the silent
  redirects. The AJAX table gets real rows.

### 4. Backend tidy — `refactor/backend-tidy`

- Remove commented-out code and `var_dump` leftovers.
- Escape all output; flash messages for login and register errors.
- Close two trust gaps: `refresh_token.php` believes the posted user ID, and
  the JWT sits in hidden form inputs.
- `Validator::validateForm` checks the CSRF token only when the field is sent, so
  a form without it is accepted. Make it required.
- Small config class, so `$_ENV` isn't read all over the code.
- `DatabaseTest` uses hardcoded credentials and always fails: read them from
  the environment.
- `phpstan.neon.dist` and `.phpcs.xml.dist` point at paths that don't exist;
  fix them, then clear the errors they reveal.

### 5. README — `docs/readme-refresh`

Fresh screenshots at phone and desktop width, a quick start, an architecture
diagram, and the clone URL pointing at GitHub.
