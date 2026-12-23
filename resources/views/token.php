<?php

/**
 * @var \Classes\View $this
 * @var array<string, mixed> $user
 */

[$header, $payload, $signature] = explode('.', $user['jwt_token']);
$decode = static fn(string $part): array => json_decode(base64_decode(strtr($part, '-_', '+/')), true);
// The refresh token stays in the session
$shown = array_intersect_key($user, ['jwt_token' => true, 'jwt_token_expire' => true]);
$host = (($_SERVER['HTTPS'] ?? '') === 'on' ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'localhost');
?>
<h1>Your access token</h1>
<p>The API accepts this JWT in the <code>Authorization</code> header. It has three parts, separated by dots.</p>

<p class="countdown" id="counter">Valid until <?= gmdate('H:i:s', $user['jwt_token_expire']) ?> UTC</p>

<div class="token" id="jwt_token"><span class="token-header"><?= $this->escape($header) ?></span>.<span class="token-payload"><?= $this->escape($payload) ?></span>.<span class="token-signature"><?= $this->escape($signature) ?></span></div>

<p class="actions">
    <button class="btn btn-primary" type="button" id="jwt_token_copy">Copy token</button>
    <button class="btn btn-outline-primary" type="button" id="refresh_token_button">Get a new token</button>
</p>
<div id="token_message" role="status"></div>

<div class="columns">
    <section>
        <h2 class="token-header">Header</h2>
        <pre class="code" id="jwt_header"><?= \Classes\ResponseConsole::jsonToHtml($decode($header)) ?></pre>
    </section>
    <section>
        <h2 class="token-payload">Payload</h2>
        <pre class="code" id="jwt_payload"><?= \Classes\ResponseConsole::jsonToHtml($decode($payload)) ?></pre>
    </section>
</div>

<h2 class="token-signature">Signature</h2>
<p>HMAC SHA-256 of the header and payload, signed with the server's secret key. Changing either part breaks it.</p>

<h2 id="curl-title">Use it from a terminal</h2>
<pre class="code" tabindex="0" role="region" aria-labelledby="curl-title">curl -H "Authorization: Bearer $TOKEN" \
  <?= $this->escape($host) ?>/ApiSimulatedURI/movies/1</pre>

<script>
    var user = <?= json_encode($shown, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>
