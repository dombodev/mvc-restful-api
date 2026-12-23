<?php

/**
 * @var \Classes\View $this
 * @var array<string, mixed> $data
 */

$notice = $data['notice'] ?? null;
$noticeFor = function (string $form) use ($notice): void {
    if ($notice === null || $notice['form'] !== $form) {
        return;
    }

    echo '<div class="note' . ($notice['isError'] ? ' note-bad' : '') . '" role="alert"><p>'
        . $this->escape($notice['text']) . '</p></div>';
};
?>
<div class="columns">
    <section>
        <h1>Log in</h1>
        <?php $noticeFor('login'); ?>
        <form class="stack" action="login.php" method="POST" name="login">
            <input type="hidden" name="csrf_token" value="<?= $this->escape($_SESSION['csrf_token'] ?? '') ?>">
            <div>
                <label class="form-label" for="login_email">Email</label>
                <input class="form-control" type="email" id="login_email" name="email" autocomplete="username" required>
            </div>
            <div>
                <label class="form-label" for="login_password">Password</label>
                <input class="form-control" type="password" id="login_password" name="password"
                    autocomplete="current-password" required>
            </div>
            <div><button class="btn btn-primary" type="submit">Log in</button></div>
        </form>
        <p class="muted demo-account">Just looking?
            <button class="btn btn-link" type="button" id="fill_demo">Fill in the demo account</button></p>
    </section>
    <section>
        <h2 class="as-h1">Create an account</h2>
        <?php $noticeFor('signup'); ?>
        <form class="stack" action="register.php" method="POST" name="signup">
            <input type="hidden" name="csrf_token" value="<?= $this->escape($_SESSION['csrf_token'] ?? '') ?>">
            <div>
                <label class="form-label" for="signup_username">User name</label>
                <input class="form-control" type="text" id="signup_username" name="username"
                    autocomplete="nickname" required>
            </div>
            <div>
                <label class="form-label" for="signup_email">Email</label>
                <input class="form-control" type="email" id="signup_email" name="email" autocomplete="email" required>
            </div>
            <div>
                <label class="form-label" for="signup_password">Password</label>
                <input class="form-control" type="password" id="signup_password" name="password"
                    autocomplete="new-password" required>
            </div>
            <div><button class="btn btn-outline-primary" type="submit">Create account</button></div>
        </form>
    </section>
</div>
