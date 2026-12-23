<?php

/**
 * @var \Classes\View $this
 * @var array<string, mixed>|null $user
 */
?>
<h1>Send a request to the API</h1>
<p>Pick the parts of the request. The next page shows the raw response and the route it took through the code.</p>

<?php if (($_GET['action'] ?? '') === 'logout') : ?>
    <div class="note" role="status"><p>You are logged out.</p></div>
<?php endif; ?>

<?php if ($user === null) : ?>
    <div class="note">
        <p>You are not logged in, so the API will answer 401. <a href="register.php">Log in</a> to get a token,
            or send it anyway to see the refusal.</p>
    </div>
<?php elseif ($user['jwt_token_expire'] < time()) : ?>
    <div class="note">
        <p>Your token has expired, so the API will answer 401. <a href="login.php">Get a new token</a>,
            or send it anyway to see the refusal.</p>
    </div>
<?php endif; ?>

<form class="request-line" id="rest_form" action="index.php" method="POST">
    <div>
        <label class="form-label" for="rest_form_method">Method</label>
        <select class="form-select" id="rest_form_method" name="rest_form_method">
            <option>GET</option>
            <option>POST</option>
            <option>PUT</option>
            <option>DELETE</option>
        </select>
    </div>
    <div class="request-path" aria-hidden="true">/ApiSimulatedURI/</div>
    <div>
        <label class="form-label" for="rest_form_resource">Resource</label>
        <select class="form-select" id="rest_form_resource" name="rest_form_resource">
            <option>movies</option>
            <option>users</option>
        </select>
    </div>
    <div class="request-path" aria-hidden="true">/</div>
    <div>
        <label class="form-label" for="rest_form_resource_id">ID</label>
        <input class="form-control" type="number" min="1" step="1" id="rest_form_resource_id"
            name="rest_form_resource_id" aria-describedby="request_help">
    </div>
    <input type="hidden" name="csrf_token" value="<?= $this->escape($_SESSION['csrf_token'] ?? '') ?>">
    <input type="hidden" name="api_key" value="<?= $this->escape($user['api_key'] ?? '') ?>">
    <input type="hidden" name="email" value="<?= $this->escape($user['email'] ?? '') ?>">
    <input type="hidden" name="jwt_token" value="<?= $this->escape($user['jwt_token'] ?? '') ?>">
    <button class="btn btn-primary" type="submit" name="submit" value="submit">Send request</button>
</form>
<p class="muted" id="request_help">Leave the ID empty to list everything. POST and PUT write sample data the API
    supplies.</p>

<section aria-labelledby="api-table-title">
    <h2 id="api-table-title">Data in the database</h2>
    <p id="api-table-message" role="status">Loading rows needs JavaScript. The form above works without it.</p>
    <div class="table-frame" id="api-table-frame" tabindex="0" role="region" aria-labelledby="api-table-title" hidden>
        <table class="table" id="api-table">
            <thead></thead>
            <tbody></tbody>
        </table>
    </div>
    <p class="muted" id="api-table-more" hidden>
        <span></span>
        <button class="btn btn-link" type="button">Show all</button>
    </p>
</section>
