<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Greenfield Local Hub</title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body>

<script>
    (function() {
        var mode = localStorage.getItem('colorMode');
        if (mode === 'inverted') {
            document.body.classList.add('inverted-colors');
        } else if (mode === 'high-contrast') {
            document.body.classList.add('high-contrast');
        }
    })();
</script>

<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="header-bar header-style">
    <div></div>
    <div>
        <a href="/index.php">
            <img src="/static-images/logo.png" alt="index1">
        </a>
    </div>
    <div></div>
    <div>
        <a class="header-links" href="/message.php">Our Message</a>
    </div>
    <div></div>
    <div>
        <a class="header-links" href="/producers.php">Producers</a>
    </div>
    <div></div>
    <div>
        <a class="header-links" href="/products.php">Products</a>
    </div>
    <div></div>
    <div>
        <?php if (isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'producer'): ?>
            <a class="header-links" href="/adminDash.php">Account</a>
        <?php elseif (isset($_SESSION['user_id'])): ?>
            <a class="header-links" href="/accountDash.php">Account</a>
        <?php else: ?>
            <a class="header-links" href="/account.php">Account</a>
        <?php endif; ?>
    </div>
    <div></div>
</div>

<div class="page-wrapper">
