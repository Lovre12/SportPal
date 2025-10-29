<?php
declare(strict_types=1);

// (Dev only) show errors while wiring things up
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Default title
$pageTitle = $pageTitle ?? 'SportPal';

// Compute project base like "/Zavrsni-Sport" (no trailing slash)
$BASE = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
if ($BASE === '/' || $BASE === '\\') { $BASE = ''; }

// Active link helper (safe if included once per request)
if (!function_exists('sp_is_active')) {
    function sp_is_active(string $relativePath, string $base): string {
        $uri    = strtok($_SERVER['REQUEST_URI'], '?');
        $target = rtrim($base . '/' . ltrim($relativePath, '/'), '/');
        return rtrim($uri, '/') === $target ? 'is-active' : '';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle) ?></title>

  <!-- Optional font -->
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Load Bootstrap FIRST, then our overrides so we win -->
  <link rel="stylesheet" href="<?= $BASE ?>/CSS/bootstrap.min.css">
  <link rel="stylesheet" href="<?= $BASE ?>/assets/styles.css?v=4">
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>

  <header class="site-header">
    <div class="container row between center">
      <a class="brand" href="<?= $BASE ?>/StartPage.html">SportPal</a>

      <nav class="nav">
        <!-- If you want Home to go to StartPage.html, keep this -->
        <a class="nav-link <?= sp_is_active('StartPage.html', $BASE) ?>" href="<?= $BASE ?>/StartPage.html">Home</a>
        <a class="nav-link <?= sp_is_active('about.php', $BASE) ?>" href="<?= $BASE ?>/about.php">About</a>
        <a class="nav-link <?= sp_is_active('contact.php', $BASE) ?>" href="<?= $BASE ?>/contact.php">Contact</a>
      </nav>

      <div class="actions row center">
        <?php if (!empty($_SESSION['user'])): ?>
          <span class="welcome">Hi, <?= htmlspecialchars($_SESSION['user']['FirstName'] ?? 'Player') ?></span>
          <a class="btn" href="<?= $BASE ?>/Profile.php">Profile</a>
          <a class="btn btn-secondary" href="<?= $BASE ?>/logout.php">Logout</a>
        <?php else: ?>
          <a class="btn" href="<?= $BASE ?>/Login.php">Login</a>
          <a class="btn btn-secondary" href="<?= $BASE ?>/Register1.php">Register</a>
        <?php endif; ?>
        <button id="dark-mode-toggle" class="icon-btn" title="Toggle dark mode">🌓</button>
      </div>
    </div>
  </header>

  <main id="main" class="container page">
