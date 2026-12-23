<?php

/**
 * @var \Classes\View $this
 * @var string $title
 * @var string $view
 * @var string $template
 * @var list<string> $scripts
 * @var array<string, mixed>|null $user
 * @var string $csrfToken
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->escape($title) ?> | MVC RESTful API</title>
    <link rel="icon" type="image/svg+xml" href="../public/images/icon.svg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="../public/css/app.css" rel="stylesheet">
</head>
<body>
    <header class="site-header">
        <a class="site-name" href="index.php">MVC RESTful API</a>
        <?php if ($user !== null) : ?>
            <span class="site-user"><?= $this->escape($user['email']) ?></span>
        <?php endif; ?>
        <nav aria-label="Main">
            <a href="index.php"<?= $view === 'home' ? ' aria-current="page"' : '' ?>>Request</a>
            <?php if ($user !== null) : ?>
                <a href="login.php"<?= $view === 'token' ? ' aria-current="page"' : '' ?>>Token</a>
                <form id="logout_form" action="logout.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= $this->escape($csrfToken) ?>">
                    <button class="btn btn-link" type="submit">Log out</button>
                </form>
            <?php else : ?>
                <a href="register.php"<?= $view === 'account' ? ' aria-current="page"' : '' ?>>Log in</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>
        <?php require($template); ?>
    </main>

    <footer class="site-footer">
        Hand-built in plain PHP: no framework, and its own JWT code.
        <a href="https://github.com/dombodev/mvc-restful-api">Source on GitHub</a>
    </footer>

    <?php if ($scripts !== []) : ?>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
    <?php endif; ?>
    <?php foreach ($scripts as $script) : ?>
        <script src="../public/js/<?= $this->escape($script) ?>"></script>
    <?php endforeach; ?>
</body>
</html>
