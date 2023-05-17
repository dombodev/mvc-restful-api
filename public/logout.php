<?php
session_start();

if (isset($_SESSION['user'])) {
    unset($_SESSION['user']);
    header('Location: index.php?action=logout');
    exit();
}

header('Location: index.php?action=no_session');
exit();


