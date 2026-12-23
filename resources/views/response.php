<?php

/**
 * @var \Classes\View $this
 * @var array<string, mixed> $data
 */

/** @var \Classes\ResponseConsole $console */
$console = $data['console'];
$nextStep = $console->nextStep();
$body = $console->bodyHtml();
?>
<h1 class="request-title">
    <span><?= $this->escape($console->method()) ?></span>
    <span class="request-title-path"><?= $this->escape($console->path()) ?></span>
    <span class="status <?= $console->isSuccess() ? 'status-ok' : 'status-bad' ?>">
        <?= $this->escape($console->status()) ?>
    </span>
</h1>

<?php if ($console->isSuccess()) : ?>
    <p class="muted"><?= $this->escape($console->message()) ?></p>
<?php else : ?>
    <div class="note note-bad">
        <p>
            <?= $this->escape($console->message()) ?>
            <?php if (($nextStep['href'] ?? '') === 'logout.php') : ?>
                <button class="btn btn-link" type="submit" form="logout_form"><?= $this->escape($nextStep['label']) ?></button>
            <?php elseif ($nextStep !== null) : ?>
                <a href="<?= $this->escape($nextStep['href']) ?>"><?= $this->escape($nextStep['label']) ?></a>
            <?php endif; ?>
        </p>
    </div>
<?php endif; ?>

<h2>How it works</h2>
<ol class="route">
    <?php foreach ($console->route() as $stop) : ?>
        <li class="route-<?= $this->escape($stop['state']) ?>">
            <strong><?= $this->escape($stop['name']) ?></strong>
            <span><?= $this->escape($stop['detail']) ?></span>
        </li>
    <?php endforeach; ?>
</ol>

<?php if ($body !== null) : ?>
    <h2 id="body-title">Response body</h2>
    <pre class="code code-tall" tabindex="0" role="region" aria-labelledby="body-title"><?= $body ?></pre>
<?php endif; ?>

<p class="actions"><a class="btn btn-primary" href="index.php">New request</a></p>
