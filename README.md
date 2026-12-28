# MVC RESTful API

A REST API and the web app that calls it, both hand-built in plain PHP. There is no framework: the
MVC structure, the API's front controller and routing, and the JWT encoding and checking are all
written from scratch, to show how those parts work.

![The request page: a form laid out as the HTTP request it sends](public/images/screenshots/request-desktop.png)

- **CRUD API** for two resources, `users` and `movies`, with real HTTP methods and status codes
- **JWT authorization** with short-lived access tokens and a refresh token kept in the session
- **Limited password guessing**: five tries per email, then a 15 minute wait
- **A web console** that sends real cURL requests to the API and shows how far each one got
- **Tests and static analysis** in one command, against a real MySQL

## Quick start

Needs only Docker with Compose. No local PHP, Composer or MySQL.

```bash
git clone https://github.com/dombodev/mvc-restful-api.git
cd mvc-restful-api
cp .env.example .env
docker compose up --build
```

1. Open http://localhost:8008/ (change `APP_PORT` in `.env` if the port is taken).
2. Log in with the demo account, `demo@example.test` / `demo-password`, or create your own.
3. Pick a method, a resource and an ID, and send the request.

Source edits show on refresh; rerun with `--build` after changing Composer dependencies. The
database is seeded on first start only, so changing `DB_*` later needs a fresh `api_mysql` volume.

A database from before 2026-12-28 needs one update, which first explains how to check for duplicate emails:

```bash
docker compose exec -T mysql sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"' < _mysql/migrations/2026-12-28_login_limits.sql
```

## How it works

The web app reaches the records the way any other client does: over HTTP, with a token.

```mermaid
flowchart TD
    form["Form<br>public/index.php"] --> app["AppController<br>checks form and CSRF token"]
    app --> curl["Request<br>cURL + Bearer token"]
    curl -->|HTTP| front["API front controller<br>ApiSimulatedURI/index.php"]
    client["Any HTTP client"] -->|HTTP| front
    front --> auth{"JWT check<br>Authentication, JWTCodec"}
    auth -->|valid| api["ApiController<br>routes by method and resource"]
    auth -->|"missing, expired or invalid"| refused["401"]
    api --> model["User / Movie model"]
    model --> db[("MySQL")]
```

| Folder | What's in it |
|---|---|
| `public/` | The web app's pages and assets |
| `Classes/` | The web app: controller, views, cURL client, login |
| `resources/views/` | One shared layout and a template per page |
| `ApiSimulatedURI/` | The API: front controller, token check, models |
| `_mysql/` | Database image, seed data, and `migrations/` for databases created earlier |

The response page draws the same route for the request you just sent, and marks where it stopped if
it was refused.

![The response page: status, route through the code, and formatted JSON](public/images/screenshots/response-desktop.png)

## Using the API

Every request needs an access token. Log in, open the **Token** page and copy it. It lasts 5 minutes,
and "Get a new token" replaces it for as long as the 30-minute refresh token is valid.

```bash
TOKEN="paste the token here"
curl -H "Authorization: Bearer $TOKEN" http://localhost:8008/ApiSimulatedURI/movies/1
```

| Method | Path | What it does | Success |
|---|---|---|---|
| GET | `/ApiSimulatedURI/{resource}/` | List all records | 200 |
| GET | `/ApiSimulatedURI/{resource}/{id}` | Get one record | 200 |
| POST | `/ApiSimulatedURI/{resource}/` | Create a record from sample data | 201 |
| PUT | `/ApiSimulatedURI/{resource}/{id}` | Overwrite a record with sample data | 201 |
| DELETE | `/ApiSimulatedURI/{resource}/{id}` | Delete a record | 200 |

`{resource}` is `users` or `movies`. POST and PUT ignore the request body and write sample data the
API supplies. Errors are JSON too: 400 for a missing or unexpected ID, 401 for the token, and 404 for
an ID that doesn't exist.

The table on the home page loads without a token, on purpose. It leaves out emails and IP addresses.

![The token page: the JWT split into its three parts and decoded](public/images/screenshots/token-desktop.png)

## On a phone

<p>
  <img src="public/images/screenshots/request-phone.png" width="260" alt="Request page on a phone">
  <img src="public/images/screenshots/response-phone.png" width="260" alt="Response page on a phone">
  <img src="public/images/screenshots/token-phone.png" width="260" alt="Token page on a phone">
</p>

## Checking the code

```bash
ops/gate.sh
```

Runs PHP_CodeSniffer (PSR-12), PHPStan (level 6) and PHPUnit in a throwaway Docker stack with its own
in-memory MySQL. It needs no `.env` and never touches your database. GitHub Actions runs the same
script on every pull request.

Once per clone, `git config core.hooksPath .githooks` turns on the hook that blocks direct pushes to
`main` and force-pushes.

## Running without Docker

Needs PHP 8.5 or newer with `pdo_mysql`, `curl` and `mbstring`, Composer, MySQL 8 and Apache with `mod_rewrite`.

1. Copy `.env.example` to `.env`, and set `DB_HOST` and `API_URI` to match your server. Every setting
   is explained in the file.
2. Import the `.sql` file directly in `_mysql/`, not the ones in `migrations/`, into your database.
3. Run `composer install`.
4. Point Apache at the project folder, with `AllowOverride All`.

## License

[MIT](LICENSE)
