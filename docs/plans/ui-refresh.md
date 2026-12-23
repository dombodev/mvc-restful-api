# UI refresh: design and build plan

Step 3 of [portfolio-refresh.md](portfolio-refresh.md). Layout approved
2026-12-22 from a clickable mockup.

## Design

One layout, one stylesheet, four pages plus an error page. Every page goes
through `View`. The palette is ink on white with one blue; URLs, JSON, and
tokens are monospace. System fonts, so nothing is fetched for type.

| Page | What it shows |
|---|---|
| Request (`index.php`) | The form laid out as the request it sends: method, `/ApiSimulatedURI/`, resource, ID. Below it, the rows in the database: 10 first, then "Show all" |
| Response (`index.php`, POST) | The request and a status badge as the heading, the "How it works" strip, the formatted JSON |
| Token (`login.php`) | The JWT coloured by its three parts, a live countdown, the decoded header and payload, a cURL example |
| Log in (`register.php`) | Log in and create account side by side, with the error next to the form it belongs to |

**The strip shows how far this request got.** Form, `AppController`, cURL, API
front controller, JWT check, model. A 401 stops in red at the JWT check and the
model reads "Not reached".

**Widths.** Phone first. Two columns from 640px; the form becomes one row and
the strip turns horizontal from 920px (at 720px, names broke mid-word).

## Decisions

- **Refresh token lifetime: 4 minutes → 30.** It was shorter than the access
  token's 5 minutes, and the refresh button appeared only after those 5, so
  refreshing could never succeed. The button is now always visible.
- **`Request` stays as written.** It returns only the body, so `AppController`
  passes the method, resource, and ID on to the page.
- **New views escape their output** from the start. The rest of step 4 is not
  touched here: flash messages, the posted user ID in `refresh_token.php`, and
  the JWT in hidden inputs.

## Build

1. `Classes/ResponseConsole.php`: turns a sent request and the API's answer
   into what the response page shows. Pure, unit-tested.
2. `Classes/AccountNotice.php`: turns the redirect codes into messages.
   Unit-tested.
3. `View` renders `resources/views/layout.php` around one template per page.
4. `public/css/app.css` replaces the five stylesheets.
5. `functions.js` builds real table rows; `login.js` follows the new expiry
   after a refresh.
6. Check in the running app at 390, 820, and 1440px.
