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
  Date: 2026-12-05
*/

/*
  Shared page shell (top part).
  Input (set by the page before including this file):
    $pageTitle - text for <title>; defaults to the site name.
    $extraCss  - optional array of extra stylesheet paths, e.g. ['css/faq.css'].
    $bodyClass - optional extra classes for <body>, e.g. 'home-page'.
  Session keys read: $_SESSION['user_email'] (set by login.php) and the optional $_SESSION['username'].
  Output: HTML from <!doctype html> to the end of the shared site header and navigation drawer.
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

  <body class="d-flex flex-column min-vh-100<?= $bodyClass !== '' ? ' ' . htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8') : '' ?>">
    <!-- Begin shared site header: service bar, toolbar, desktop navigation, and IKEA HK 3-panel sidebar drawer. -->
    <header class="site-header" id="top">
      <div class="site-service d-none d-lg-block">
        <div class="shell d-flex align-items-center">
          <div class="site-languages" aria-label="Language">
            <span lang="en">EN</span>
            <a href="https://www.ikea.com.hk/zh" lang="zh-Hant" hreflang="zh-Hant">中文</a>
          </div>
          <a
            class="site-announcement"
            href="https://www.ikea.com.hk/en/customerservice/about-service/pick-up-service"
          >
            New at IKEA Causeway Bay! Free pick up in stores on orders over $150
            - earliest next-day pickup available
          </a>
        </div>
      </div>

      <div class="site-header-bar">
        <div class="shell">
          <div class="site-toolbar d-flex align-items-center flex-wrap flex-lg-nowrap">
            <button
              class="site-icon site-menu-button order-last"
              type="button"
              data-open-drawer="main"
              aria-controls="site-menu"
              aria-label="Open menu"
            >
              <img src="img/header-menu.svg" width="24" height="24" alt="" />
            </button>
            <a class="site-logo me-auto me-lg-0" href="index.php" aria-label="IKEA Hong Kong home">
              <img src="img/ikea-hk-logo.svg" width="75" alt="IKEA" />
            </a>

            <button
              class="site-icon d-lg-none"
              type="button"
              data-bs-toggle="collapse"
              data-bs-target="#site-search"
              aria-controls="site-search"
              aria-expanded="false"
              aria-label="Toggle search"
            >
              <img src="img/header-search.svg" width="24" height="24" alt="" />
            </button>
            <div class="site-search collapse d-lg-block" id="site-search">
              <form
                class="d-flex align-items-center rounded-pill"
                role="search"
                method="get"
                action="products.php"
              >
                <button class="site-icon" type="submit" aria-label="Submit search">
                  <img src="img/header-search.svg" width="24" height="24" alt="" />
                </button>
                <label class="visually-hidden" for="site-query">Search IKEA Hong Kong</label>
                <input id="site-query" type="search" name="q" placeholder="Search..." required />
              </form>
            </div>

            <?php if ($isLoggedIn): ?>
              <a class="site-icon site-account" href="logout.php" aria-label="Log out">
                <img src="img/header-account.svg" width="24" height="24" alt="" />
                <span class="d-none d-lg-inline">Hej, <?= htmlspecialchars($accountName, ENT_QUOTES, 'UTF-8') ?>! Log out</span>
              </a>
            <?php else: ?>
              <a class="site-icon site-account" href="login.php" aria-label="Hej! Log in or sign up">
                <img src="img/header-account.svg" width="24" height="24" alt="" />
                <span class="d-none d-lg-inline">Hej! Log in or sign up</span>
              </a>
            <?php endif; ?>
            <a class="site-icon" href="https://www.ikea.com.hk/en/shoppinglist" aria-label="Wishlist">
              <img src="img/header-wishlist.svg" width="24" height="24" alt="" />
            </a>
            <a class="site-icon" href="https://www.ikea.com.hk/en/shoppingcart" aria-label="Shopping bag">
              <img src="img/header-bag.svg" width="24" height="24" alt="" />
            </a>
          </div>

          <!-- Primary desktop navigation: Products and Rooms open the left sidebar drawer; the remaining 6 link directly. -->
          <nav class="site-categories d-none d-lg-flex flex-wrap" aria-label="Shop by category">
            <button type="button" class="category-trigger" data-open-drawer="products" aria-controls="site-menu">
              Products
            </button>
            <button type="button" class="category-trigger" data-open-drawer="rooms" aria-controls="site-menu">
              Rooms
            </button>
            <a href="https://www.ikea.com.hk/en/inspirations">Inspiration</a>
            <a href="https://www.ikea.com.hk/en/page/newitems">New</a>
            <a href="https://www.ikea.com.hk/en/campaign/new-lower-price">New lower price</a>
            <a href="https://www.ikea.com.hk/en/ikea-food">Swedish food</a>
            <a href="https://www.ikea.com.hk/en/offer/all-offers">All offer items</a>
            <a href="https://www.ikea.com.hk/en/customerservice/about-shopping/yuu-rewards-club">yuu exclusive offer</a>
          </nav>
        </div>
      </div>

      <!-- Pinned desktop left-gutter menu button revealed once scrolled past the header toolbar. -->
      <button
        type="button"
        class="site-floating-menu-btn"
        data-open-drawer="main"
        aria-controls="site-menu"
        aria-label="Open menu"
      >
        <img src="img/header-menu.svg" width="24" height="24" alt="" />
      </button>

      <!-- IKEA HK 3-panel left navigation drawer (Main, Products + 3rd-level flyout, Rooms 2-column grid). -->
      <aside
        class="offcanvas offcanvas-start ikea-drawer"
        tabindex="-1"
        id="site-menu"
        aria-label="Site navigation menu"
      >
        <div class="ikea-drawer__header">
          <button
            type="button"
            class="ikea-drawer__close"
            data-bs-dismiss="offcanvas"
            aria-label="Close menu"
          >
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
            </svg>
          </button>
          <a class="ikea-drawer__logo" href="index.php" aria-label="IKEA Hong Kong home">
            <img src="img/ikea-hk-logo.svg" width="90" alt="IKEA" />
          </a>
        </div>

        <div class="offcanvas-body ikea-drawer__body">
          <!-- Main hamburger drawer panel. -->
          <div class="ikea-drawer__panel" data-drawer-view="main">
            <ul class="ikea-drawer__main-primary">
              <li>
                <button type="button" class="ikea-drawer__main-trigger" data-switch-panel="products">
                  Products
                </button>
              </li>
              <li>
                <button type="button" class="ikea-drawer__main-trigger" data-switch-panel="rooms">
                  Rooms
                </button>
              </li>
            </ul>
            <ul class="ikea-drawer__main-links">
              <li><a href="https://www.ikea.com.hk/en/inspirations">Inspiration</a></li>
              <li><a href="https://www.ikea.com.hk/en/page/newitems">New</a></li>
              <li><a href="https://www.ikea.com.hk/en/campaign/new-lower-price">New lower price</a></li>
              <li><a href="https://www.ikea.com.hk/en/ikea-food">Swedish food</a></li>
              <li><a href="https://www.ikea.com.hk/en/offer/all-offers">All offer items</a></li>
              <li><a href="https://www.ikea.com.hk/en/customerservice/about-shopping/yuu-rewards-club">yuu exclusive offer</a></li>
              <li>
                <a
                  class="ikea-drawer__notice-link"
                  href="https://www.ikea.com.hk/en/customerservice/about-service/pick-up-service"
                >
                  New at IKEA Causeway Bay! Free pick up in stores on orders over $150 - earliest next-day pickup available
                </a>
              </li>
            </ul>
            <div class="ikea-drawer__utility">
              <?php if ($isLoggedIn): ?>
                <a class="ikea-drawer__login-btn" href="logout.php">Hej, <?= htmlspecialchars($accountName, ENT_QUOTES, 'UTF-8') ?>! Log out</a>
              <?php else: ?>
                <a class="ikea-drawer__login-btn" href="login.php">Login or Register</a>
              <?php endif; ?>
              <div class="dropdown">
                <button
                  type="button"
                  class="ikea-drawer__lang-btn dropdown-toggle"
                  data-bs-toggle="dropdown"
                  aria-expanded="false"
                >
                  <span>English</span>
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                </button>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item active" href="index.php" lang="en">English</a></li>
                  <li><a class="dropdown-item" href="https://www.ikea.com.hk/zh" lang="zh-Hant" hreflang="zh-Hant">中文</a></li>
                </ul>
              </div>
            </div>
          </div>

          <!-- Products drawer panel with All Products link (products.html), featured campaigns, and 3rd-level flyouts. -->
          <div class="ikea-drawer__panel ikea-drawer__panel--products" data-drawer-view="products" hidden>
            <div class="ikea-drawer__products-layout">
              <div class="ikea-drawer__products-primary">
                <button type="button" class="ikea-drawer__back" data-drawer-back="main" aria-label="Back to main menu">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M19 12H5M12 19l-7-7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                </button>
                <a class="ikea-drawer__panel-title" href="products.php">Products</a>
                <ul class="ikea-drawer__featured-list">
                  <li><a href="https://www.ikea.com.hk/en/online-shopping/store-organize-livingroom">Make space for what you love - Get your living room ready for every gathering</a></li>
                  <li><a href="https://www.ikea.com.hk/en/collections/ikea-xbox-yxstaby">IKEA x XBOX YXSTABY collection</a></li>
                  <li><a href="https://www.ikea.com.hk/en/rooms/bedroom#cozy">Cozy seasonal bedding</a></li>
                  <li><a href="https://www.ikea.com.hk/en/collections/vinterfint">VINTERFINT &amp; STRÅLA Christmas collection</a></li>
                  <li><a href="https://forms.cloud.microsoft/pages/responsepage.aspx?id=xdbAniWKj0GzhBx3xVWEwmNf-fs61BZMkf0IHhIuefdUNlBROThGSlI4TDFPUUxaUjJQS1BBTTkzNiQlQCN0PWcu&amp;route=shorturl">Real Nordmann Fir Christmas Tree Online Order Form</a></li>
                  <li><a href="https://www.ikea.com.hk/en/zh/collections/alptall">ALPTALL Himalayas children&#x27;s collection</a></li>
                  <li><a href="https://www.ikea.com.hk/en/online-shopping/valued-items">Under $50 Picks</a></li>
                  <li><a href="https://www.ikea.com.hk/en/collections">All collections</a></li>
                </ul>
                <ul class="ikea-drawer__cat-list">
                  <li><a href="https://www.ikea.com.hk/en/online-shopping/bestseller">Bestseller</a></li>
                  <li>
                    <button type="button" class="ikea-drawer__cat-btn" data-subpanel-target="subcat-1" aria-expanded="false">
                      <span>Sofas &amp; sofa-beds</span>
                      <svg class="ikea-drawer__cat-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </button>
                  </li>
                  <li>
                    <button type="button" class="ikea-drawer__cat-btn" data-subpanel-target="subcat-2" aria-expanded="false">
                      <span>Storage</span>
                      <svg class="ikea-drawer__cat-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </button>
                  </li>
                  <li>
                    <button type="button" class="ikea-drawer__cat-btn" data-subpanel-target="subcat-3" aria-expanded="false">
                      <span>Beds &amp; mattresses</span>
                      <svg class="ikea-drawer__cat-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </button>
                  </li>
                  <li>
                    <button type="button" class="ikea-drawer__cat-btn" data-subpanel-target="subcat-4" aria-expanded="false">
                      <span>Office furniture &amp; accessories</span>
                      <svg class="ikea-drawer__cat-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </button>
                  </li>
                  <li>
                    <button type="button" class="ikea-drawer__cat-btn" data-subpanel-target="subcat-5" aria-expanded="false">
                      <span>Dining</span>
                      <svg class="ikea-drawer__cat-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </button>
                  </li>
                  <li>
                    <button type="button" class="ikea-drawer__cat-btn" data-subpanel-target="subcat-6" aria-expanded="false">
                      <span>Kitchen furniture &amp; accessories</span>
                      <svg class="ikea-drawer__cat-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </button>
                  </li>
                  <li>
                    <button type="button" class="ikea-drawer__cat-btn" data-subpanel-target="subcat-7" aria-expanded="false">
                      <span>Bathroom furniture &amp; accessories</span>
                      <svg class="ikea-drawer__cat-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </button>
                  </li>
                  <li>
                    <button type="button" class="ikea-drawer__cat-btn" data-subpanel-target="subcat-8" aria-expanded="false">
                      <span>Children&#39;s IKEA</span>
                      <svg class="ikea-drawer__cat-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </button>
                  </li>
                  <li>
                    <button type="button" class="ikea-drawer__cat-btn" data-subpanel-target="subcat-9" aria-expanded="false">
                      <span>Outdoor furniture &amp; accessories</span>
                      <svg class="ikea-drawer__cat-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </button>
                  </li>
                  <li>
                    <button type="button" class="ikea-drawer__cat-btn" data-subpanel-target="subcat-10" aria-expanded="false">
                      <span>Laundry &amp; cleaning</span>
                      <svg class="ikea-drawer__cat-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </button>
                  </li>
                  <li>
                    <button type="button" class="ikea-drawer__cat-btn" data-subpanel-target="subcat-11" aria-expanded="false">
                      <span>Lighting &amp; Home electronics</span>
                      <svg class="ikea-drawer__cat-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </button>
                  </li>
                  <li>
                    <button type="button" class="ikea-drawer__cat-btn" data-subpanel-target="subcat-12" aria-expanded="false">
                      <span>Home textiles</span>
                      <svg class="ikea-drawer__cat-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </button>
                  </li>
                  <li>
                    <button type="button" class="ikea-drawer__cat-btn" data-subpanel-target="subcat-13" aria-expanded="false">
                      <span>Decoration</span>
                      <svg class="ikea-drawer__cat-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </button>
                  </li>
                  <li><a href="https://www.ikea.com.hk/en/rooms/ikea-swedish-food-market">IKEA Swedish Food Market</a></li>
                </ul>
              </div>
              <div class="ikea-drawer__subpanel-wrap">
                <div class="ikea-drawer__subpanel" data-subpanel="subcat-1" hidden>
                  <button type="button" class="ikea-drawer__sub-back" data-drawer-back="products">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span>Back to Products</span>
                  </button>
                  <a class="ikea-drawer__panel-title" href="https://www.ikea.com.hk/en/products/sofas-and-armchairs">Sofas &amp; sofa-beds</a>
                  <ul class="ikea-drawer__sub-list">
                      <li><a href="https://www.ikea.com.hk/en/products/sofas-and-armchairs/sofas">Sofas</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/sofas-and-armchairs/sofa-beds">Sofa beds</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/sofas-and-armchairs/footstools">Footstools</a></li>
                      <li><a href="https://www.ikea.com.hk/en/page/chaise-longues">Chaise longues</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/beds/day-beds">Day beds</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/sofas-and-armchairs/sofa-covers-and-accessories">Covers and accessories</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/coffee-and-side-table/coffee-and-side-tables">Coffee table</a></li>
                  </ul>
                </div>
                <div class="ikea-drawer__subpanel" data-subpanel="subcat-2" hidden>
                  <button type="button" class="ikea-drawer__sub-back" data-drawer-back="products">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span>Back to Products</span>
                  </button>
                  <a class="ikea-drawer__panel-title" href="https://www.ikea.com.hk/en/rooms/storage">Storage</a>
                  <ul class="ikea-drawer__sub-list">
                      <li><a href="https://www.ikea.com.hk/en/rooms/storage">Cabinets</a></li>
                      <li><a href="https://www.ikea.com.hk/en/rooms/storage">Open shelving units</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/bookcase/bookcases">Bookcases</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/tv-and-media-furniture/tv-and-media-furniture">TV benches</a></li>
                      <li><a href="https://www.ikea.com.hk/en/rooms/storage">Wardrobes &amp; accessories</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/kitchen-cabinets-and-worktops/kitchen-small-furniture-and-trolley">Trolley</a></li>
                      <li><a href="https://www.ikea.com.hk/en/rooms/storage">Workspace storage &amp; accessories</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/outdoor-furniture/outdoor-approved-storage">Outdoor storage</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/shoe-cabinets-shoe-racks-and-organisers/shoe-cabinets-and-shoe-racks">Shoe cabinets &amp; shoe racks</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/office-storage-furniture/storage-boxes-and-baskets">Storage boxes &amp; baskets</a></li>
                      <li><a href="https://www.ikea.com.hk/en/rooms/storage">Small storage</a></li>
                      <li><a href="https://www.ikea.com.hk/en/rooms/storage">Wall organisation</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/bags-and-travel-accessories">Bags</a></li>
                  </ul>
                </div>
                <div class="ikea-drawer__subpanel" data-subpanel="subcat-3" hidden>
                  <button type="button" class="ikea-drawer__sub-back" data-drawer-back="products">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span>Back to Products</span>
                  </button>
                  <a class="ikea-drawer__panel-title" href="https://www.ikea.com.hk/en/product/beds-mattresses">Beds &amp; mattresses</a>
                  <ul class="ikea-drawer__sub-list">
                      <li><a href="https://planner.ikea.com.hk/addon-app/guida/comfort-guide/web/latest/hk/en/">IKEA comfort guide</a></li>
                      <li><a href="https://www.ikea.com.hk/en/online-shopping/how-to-choose-mattress">How to choose mattress</a></li>
                      <li><a href="https://www.ikea.com.hk/en/rooms/bedroom/how-to/how-to-choose-a-duvet">How to choose a duvet</a></li>
                      <li><a href="https://www.ikea.com.hk/en/rooms/bedroom/how-to/how-to-choose-a-pillow">How to choose the right pillow for you</a></li>
                      <li><a href="https://www.ikea.com.hk/en/rooms/bedroom/how-to/how-to-get-better-sleep-6-keys-to-quality-slumber">How to get better sleep – 6 keys to quality slumber</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/mattresses-and-accessories">Mattresses &amp; accessories</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/beds">Beds</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/duvets-and-pillows">Pillows &amp; duvets</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/bed-linen">Bed linen</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/mattresses-and-accessories/mattress-and-pillow-protectors">Mattress &amp; pillow protectors</a></li>
                  </ul>
                </div>
                <div class="ikea-drawer__subpanel" data-subpanel="subcat-4" hidden>
                  <button type="button" class="ikea-drawer__sub-back" data-drawer-back="products">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span>Back to Products</span>
                  </button>
                  <a class="ikea-drawer__panel-title" href="https://www.ikea.com.hk/en/rooms/workspace">Office furniture &amp; accessories</a>
                  <ul class="ikea-drawer__sub-list">
                      <li><a href="https://www.ikea.com.hk/en/how-to-choose-ergonomic-office-furniture">How to choose ergonomic office furniture</a></li>
                      <li><a href="https://www.ikea.com.hk/en/online-shopping/ergonomic-chair">How to choose an ergonomic chair</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/work-desks">Work desks</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/work-chairs">Work chairs</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/gaming-collection">Gaming collection</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/office-storage-furniture">Office storage furniture</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/workspace-accessories">Workspace accessories</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/workspace-lighting">Workspace lighting</a></li>
                  </ul>
                </div>
                <div class="ikea-drawer__subpanel" data-subpanel="subcat-5" hidden>
                  <button type="button" class="ikea-drawer__sub-back" data-drawer-back="products">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span>Back to Products</span>
                  </button>
                  <a class="ikea-drawer__panel-title" href="https://www.ikea.com.hk/en/rooms/dining">Dining</a>
                  <ul class="ikea-drawer__sub-list">
                      <li><a href="https://www.ikea.com.hk/en/products/dining-tables-and-sets">Dining tables</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/dining-chairs">Dining chairs</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/dining-tables-and-sets/dining-sets">Dining sets</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/tableware">Tableware</a></li>
                  </ul>
                </div>
                <div class="ikea-drawer__subpanel" data-subpanel="subcat-6" hidden>
                  <button type="button" class="ikea-drawer__sub-back" data-drawer-back="products">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span>Back to Products</span>
                  </button>
                  <a class="ikea-drawer__panel-title" href="https://www.ikea.com.hk/en/rooms/kitchen">Kitchen furniture &amp; accessories</a>
                  <ul class="ikea-drawer__sub-list">
                      <li><a href="https://www.ikea.com.hk/en/products/kitchen-cabinets-and-worktops">Kitchen furniture</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/storing-and-washing/food-containers">Food containers &amp; resealable bags</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/cooking-tools">Cooking tools</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/storing-and-washing/washing-up">Washing up</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/tableware">Tableware</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/kitchen-cabinets-and-worktops/kitchen-small-furniture-and-trolley">Trolleys &amp; step stools</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/storing-and-washing/food-and-cooking-utensil-organisers">Food &amp; cooking utensil organisers</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/kitchen-taps-and-sinks">Kitchen taps &amp; sinks</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/kitchen-appliances">Kitchen appliances</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/waste-sorting-bins-and-bags/waste-sorting-bins-and-bags">Waste sorting bins &amp; bags</a></li>
                  </ul>
                </div>
                <div class="ikea-drawer__subpanel" data-subpanel="subcat-7" hidden>
                  <button type="button" class="ikea-drawer__sub-back" data-drawer-back="products">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span>Back to Products</span>
                  </button>
                  <a class="ikea-drawer__panel-title" href="https://www.ikea.com.hk/en/rooms/bathroom-and-water">Bathroom furniture &amp; accessories</a>
                  <ul class="ikea-drawer__sub-list">
                      <li><a href="https://www.ikea.com.hk/en/products/bathroom-furniture">Bathroom furniture</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/bathroom-organisers-and-accessories">Bathroom organisers &amp; accessories</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/sink-shower-and-bath-tap">Sink, shower and bath tap</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/bathroom-textiles">Bathroom mats &amp; towels</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/cleaning---cleaning-accessories/cleaning---cleaning-accessories">Cleaning &amp; cleaning accessories</a></li>
                  </ul>
                </div>
                <div class="ikea-drawer__subpanel" data-subpanel="subcat-8" hidden>
                  <button type="button" class="ikea-drawer__sub-back" data-drawer-back="products">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span>Back to Products</span>
                  </button>
                  <a class="ikea-drawer__panel-title" href="https://www.ikea.com.hk/en/rooms/childrens-ikea">Children&#39;s IKEA</a>
                  <ul class="ikea-drawer__sub-list">
                      <li><a href="https://www.ikea.com.hk/en/products/childrens-storage---organisation/trofast-storage-series">TROFAST storage series</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/childrens-storage---organisation/smastad-system">SM&#197;STAD system</a></li>
                      <li><a href="https://www.ikea.com.hk/en/safety-at-home">Keeping safety in mind at home</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/childrens-sleep-furniture-bath-and-care">Childrens sleep furniture, bath and care</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/kids-storage-and-study">Children&#39;s storage and study</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/kids-toys">Children&#39;s play</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/baby">Baby</a></li>
                  </ul>
                </div>
                <div class="ikea-drawer__subpanel" data-subpanel="subcat-9" hidden>
                  <button type="button" class="ikea-drawer__sub-back" data-drawer-back="products">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span>Back to Products</span>
                  </button>
                  <a class="ikea-drawer__panel-title" href="https://www.ikea.com.hk/en/rooms/outdoor">Outdoor furniture &amp; accessories</a>
                  <ul class="ikea-drawer__sub-list">
                      <li><a href="https://www.ikea.com.hk/en/rooms/outdoor/how-to/how-to-calculate-how-much-decking-you-need">How to calculate how much decking you need</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/outdoor-furniture">Outdoor furniture</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/parasols-gazebos-and-accessories/parasols-and-protections">Parasols &amp; protections</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/parasols-gazebos-and-accessories/outdoor-flooring">Outdoor flooring</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/outdoor-cooking/outdoor-cooking">Outdoor cooking</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/outdoor-decoration">Outdoor decoration</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/outdoor-furniture/outdoor-cushions">Outdoor cushions</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/outdoor-textiles/outdoor-rugs">Outdoor rugs</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/outdoor-lighting/outdoor-lighting">Outdoor lighting</a></li>
                  </ul>
                </div>
                <div class="ikea-drawer__subpanel" data-subpanel="subcat-10" hidden>
                  <button type="button" class="ikea-drawer__sub-back" data-drawer-back="products">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span>Back to Products</span>
                  </button>
                  <a class="ikea-drawer__panel-title" href="https://www.ikea.com.hk/en/all-products">Laundry &amp; cleaning</a>
                  <ul class="ikea-drawer__sub-list">
                      <li><a href="https://www.ikea.com.hk/en/products/waste-sorting-bins-and-bags/waste-sorting-bins-and-bags">Waste sorting bins and bags</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/storing-and-washing/washing-up">Organisers and washing-up</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/care-and-repair/cleaning---cleaning-accessories">Cleaning accessories</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/cleaning---laundry/laundry---laundry-accessories">Laundry accessories</a></li>
                  </ul>
                </div>
                <div class="ikea-drawer__subpanel" data-subpanel="subcat-11" hidden>
                  <button type="button" class="ikea-drawer__sub-back" data-drawer-back="products">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span>Back to Products</span>
                  </button>
                  <a class="ikea-drawer__panel-title" href="https://www.ikea.com.hk/en/all-products">Lighting &amp; Home electronics</a>
                  <ul class="ikea-drawer__sub-list">
                      <li><a href="https://www.ikea.com.hk/en/rooms/lighting-and-home-electronics">Lighting</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/led-light-bulbs/led-light-bulbs">LED Light bulbs</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/electronics-and-accessories">Electronics &amp; accessories</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/multi-purpose-lighting/multi-purpose-lighting">Multi purpose lighting</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/bedroom-lighting/children's-lighting">Childrens lighting</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/outdoor-lighting/outdoor-lighting">Outdoor lighting</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/seasonal-lighting/seasonal-lighting">Seasonal lighting</a></li>
                  </ul>
                </div>
                <div class="ikea-drawer__subpanel" data-subpanel="subcat-12" hidden>
                  <button type="button" class="ikea-drawer__sub-back" data-drawer-back="products">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span>Back to Products</span>
                  </button>
                  <a class="ikea-drawer__panel-title" href="https://www.ikea.com.hk/en/product/home-textiles">Home textiles</a>
                  <ul class="ikea-drawer__sub-list">
                      <li><a href="https://www.ikea.com.hk/en/products/curtains-and-blinds">Curtains, blinds &amp; accessories</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/rugs-door-mats-and-accessories">Rugs, door mats &amp; accessories</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/cushions-and-accessories/cushions-and-cushion-covers">Cushions and cushion covers</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/cushions-and-accessories/throws">Throws</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/dining-chairs/chairpads">Chair pads</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/curtains-and-blinds/fabrics">Fabrics</a></li>
                  </ul>
                </div>
                <div class="ikea-drawer__subpanel" data-subpanel="subcat-13" hidden>
                  <button type="button" class="ikea-drawer__sub-back" data-drawer-back="products">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span>Back to Products</span>
                  </button>
                  <a class="ikea-drawer__panel-title" href="https://www.ikea.com.hk/en/rooms/decoration">Decoration</a>
                  <ul class="ikea-drawer__sub-list">
                      <li><a href="https://www.ikea.com.hk/en/products/decoration/mirrors">Mirrors</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/frames-and-wall-decoration/frames-and-wall-decoration">Frames &amp; wall decoration</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/pictures/pictures">Pictures</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/decoration/candles-and-home-fragrance">Candles &amp; home fragrance</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/candleholders/candleholders">Candleholders</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/artificial-plants/artificial-plants">Artificial plants</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/artificial-flowers/artificial-flowers">Artificial flowers</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/plant-pots/plant-pots">Plant pots</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/plant-stands-and-accessories/plant-stands-and-accessories">Plant stands and accessories</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/vases-and-bowls/vases-and-bowls">Vases &amp; bowls</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/plants/plants">Plants</a></li>
                      <li><a href="https://www.ikea.com.hk/en/products/clocks/clocks">Clocks</a></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>

          <!-- Rooms drawer panel displaying IKEA HK's 15 room cards in a 2-column thumbnail grid. -->
          <div class="ikea-drawer__panel" data-drawer-view="rooms" hidden>
            <button type="button" class="ikea-drawer__back" data-drawer-back="main" aria-label="Back to main menu">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M19 12H5M12 19l-7-7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </button>
            <a class="ikea-drawer__panel-title" href="https://www.ikea.com.hk/en/rooms">Rooms</a>
            <ul class="ikea-drawer__rooms-grid">
            <li>
              <a class="ikea-drawer__room-card" href="https://www.ikea.com.hk/en/rooms/bedroom">
                <img src="img/header/rooms/bedroom.webp" width="132" height="74" alt="" />
                <span>Bedroom</span>
              </a>
            </li>
            <li>
              <a class="ikea-drawer__room-card" href="https://www.ikea.com.hk/en/rooms/living-room">
                <img src="img/header/rooms/living-room.webp" width="132" height="74" alt="" />
                <span>Living room</span>
              </a>
            </li>
            <li>
              <a class="ikea-drawer__room-card" href="https://www.ikea.com.hk/en/rooms/workspace">
                <img src="img/header/rooms/workspace.webp" width="132" height="74" alt="" />
                <span>Workspace</span>
              </a>
            </li>
            <li>
              <a class="ikea-drawer__room-card" href="https://www.ikea.com.hk/en/rooms/dining">
                <img src="img/header/rooms/dining.webp" width="132" height="74" alt="" />
                <span>Dining</span>
              </a>
            </li>
            <li>
              <a class="ikea-drawer__room-card" href="https://www.ikea.com.hk/en/rooms/childrens-ikea">
                <img src="img/header/rooms/childrens-ikea.webp" width="132" height="74" alt="" />
                <span>Childrens IKEA</span>
              </a>
            </li>
            <li>
              <a class="ikea-drawer__room-card" href="https://www.ikea.com.hk/en/rooms/storage">
                <img src="img/header/rooms/storage.webp" width="132" height="74" alt="" />
                <span>Storage</span>
              </a>
            </li>
            <li>
              <a class="ikea-drawer__room-card" href="https://www.ikea.com.hk/en/rooms/kitchen">
                <img src="img/header/rooms/kitchen.webp" width="132" height="74" alt="" />
                <span>Kitchen</span>
              </a>
            </li>
            <li>
              <a class="ikea-drawer__room-card" href="https://www.ikea.com.hk/en/rooms/bathroom-and-water">
                <img src="img/header/rooms/bathroom.webp" width="132" height="74" alt="" />
                <span>Bathroom and Water</span>
              </a>
            </li>
            <li>
              <a class="ikea-drawer__room-card" href="https://www.ikea.com.hk/en/rooms/lighting-and-home-electronics">
                <img src="img/header/rooms/lighting.webp" width="132" height="74" alt="" />
                <span>Lighting and Home electronics</span>
              </a>
            </li>
            <li>
              <a class="ikea-drawer__room-card" href="https://www.ikea.com.hk/en/rooms/decoration">
                <img src="img/header/rooms/decoration.webp" width="132" height="74" alt="" />
                <span>Decoration</span>
              </a>
            </li>
            <li>
              <a class="ikea-drawer__room-card" href="https://www.ikea.com.hk/en/rooms/outdoor">
                <img src="img/header/rooms/outdoor.webp" width="132" height="74" alt="" />
                <span>Outdoor</span>
              </a>
            </li>
            <li>
              <a class="ikea-drawer__room-card" href="https://www.ikea.com.hk/en/rooms/laundry">
                <img src="img/header/rooms/laundry.webp" width="132" height="74" alt="" />
                <span>Laundry</span>
              </a>
            </li>
            <li>
              <a class="ikea-drawer__room-card" href="https://www.ikea.com.hk/en/rooms/hallway">
                <img src="img/header/rooms/hallway.webp" width="132" height="74" alt="" />
                <span>Hallway</span>
              </a>
            </li>
            <li>
              <a class="ikea-drawer__room-card" href="https://www.ikea.com.hk/en/rooms/travel">
                <img src="img/header/rooms/travel.webp" width="132" height="74" alt="" />
                <span>Travel</span>
              </a>
            </li>
            <li>
              <a class="ikea-drawer__room-card" href="https://www.ikea.com.hk/en/rooms/ikea-swedish-food-market">
                <img src="img/header/rooms/swedish-food-market.webp" width="132" height="74" alt="" />
                <span>IKEA Swedish Food Market</span>
              </a>
            </li>
            </ul>
          </div>
        </div>
      </aside>
    </header>
    <!-- End of shared site header. -->
