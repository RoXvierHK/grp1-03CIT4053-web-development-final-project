<?php
/*
  Assignment: Final Project Part II
  Project: IKEA Hong Kong Website
  Scope: Output the shared page head and site header for every dynamic page.
  Group: 1
  Members:
    ZHAO Yuheng    (Student ID: 24545131)
    CAI Peijia     (Student ID: 25522310)
    CHAN Pak Ching (Student ID: 25529697)
  Date: 2026-12-03
*/

/*
  Shared page shell (top part).
  Input (set by the page before including this file):
    $pageTitle - text for <title>; defaults to the site name.
    $extraCss  - optional array of extra stylesheet paths, e.g. ['css/faq.css'].
    $bodyClass - optional extra classes for <body>, e.g. 'home-page'.
  Session keys read: $_SESSION['user_email'] (set by login.php) and the optional $_SESSION['username'].
  Output: HTML from <!doctype html> to the end of the site header.
*/

// Start the session once so every page can read the login state.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = $pageTitle ?? 'IKEA Hong Kong | Group 1';
$extraCss = $extraCss ?? [];
$bodyClass = $bodyClass ?? '';

// Decide what the account link shows: the signed-in user or the login prompt.
$isLoggedIn = !empty($_SESSION['user_email']);
$accountName = $isLoggedIn ? ($_SESSION['username'] ?? $_SESSION['user_email']) : '';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
      crossorigin="anonymous"
    />
    <link rel="stylesheet" href="css/home-layout.css" />
    <link rel="stylesheet" href="css/site-header.css" />
    <?php foreach ($extraCss as $cssFile): ?>
    <link rel="stylesheet" href="<?= htmlspecialchars($cssFile, ENT_QUOTES, 'UTF-8') ?>" />
    <?php endforeach; ?>
  </head>

  <body class="d-flex flex-column min-vh-100 <?= htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8') ?>">
    <!-- TEMPORARY HEADER: replace this block with the final shared header from index.html once it is finished.
         When pasting, point internal links to .php pages and keep the account link logic below (login.php / logout.php). -->
    <nav class="home-nav" aria-label="Main navigation">
      <div class="shell nav-inner d-flex align-items-center flex-lg-column align-items-lg-start justify-content-lg-center">
        <a class="brand" href="index.php"><img src="img/ikea-hk-logo.svg" alt="IKEA" /></a>
        <a class="products-link" href="products.php">Products</a>
        <?php if ($isLoggedIn): ?>
          <a class="products-link" href="logout.php">Hej, <?= htmlspecialchars($accountName, ENT_QUOTES, 'UTF-8') ?>! Log out</a>
        <?php else: ?>
          <a class="products-link" href="login.php">Hej! Log in or sign up</a>
        <?php endif; ?>
      </div>
    </nav>
    <!-- End of temporary header. -->
