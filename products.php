<?php
/*
  Assignment: Final Project Part II
  Project: IKEA Hong Kong Website
  Scope: Generate the product catalogue dynamically from data/items.xml and support keyword search (?q=).
  Group: 1
  Members:
    ZHAO Yuheng   (Student ID: 24545131)
    CAI Peijia    (Student ID: 25522310)
    CHAN Pak Ching (Student ID: 25529697)
  Date: 2026-12-05
*/

require_once __DIR__ . '/includes/xml-helper.php';

require_once __DIR__ . '/includes/catalogue-helper.php';

/*
  Perform a case-insensitive partial match across UTF-8 or ASCII strings.
*/
function matches_keyword(string $text, string $keyword): bool
{
    if ($keyword === '') {
        return true;
    }
    if (function_exists('mb_stripos')) {
        return mb_stripos($text, $keyword, 0, 'UTF-8') !== false;
    }
    return stripos($text, $keyword) !== false;
}

// Read and trim the GET search query; empty or missing ?q= displays all products.
$rawQuery = isset($_GET['q']) && is_string($_GET['q']) ? $_GET['q'] : '';
$searchQuery = trim($rawQuery);

// Load data/items.xml once and filter matching <item> records.
$dom = load_xml_file(xml_data_path('items.xml'));
$xmlLoadError = ($dom === null);
$items = [];

if (!$xmlLoadError && $dom->documentElement !== null) {
    foreach ($dom->documentElement->childNodes as $node) {
        if (!($node instanceof DOMElement) || $node->tagName !== 'item') {
            continue;
        }

        $id = trim($node->getAttribute('id'));
        $name = catalogue_child_text($node, 'name');
        $summary = catalogue_child_text($node, 'summary');
        $price = catalogue_child_text($node, 'price');
        $image = catalogue_child_text($node, 'image');

        if ($id === '' || $name === '') {
            continue;
        }

        if (
            $searchQuery === ''
            || matches_keyword($name, $searchQuery)
            || matches_keyword($summary, $searchQuery)
        ) {
            $items[] = [
                'id' => $id,
                'name' => $name,
                'summary' => $summary,
                'price' => $price,
                'image' => $image,
            ];
        }
    }
}

$pageTitle = $searchQuery !== ''
    ? 'Search: ' . $searchQuery . ' | Products | IKEA Hong Kong'
    : 'Products | IKEA Hong Kong';

require __DIR__ . '/includes/header.php';
?>

    <!-- Present the product listing grid with breadcrumb navigation, keyword search, and IKEA price formatting. -->
    <main class="shell flex-grow-1">
      <div class="catalogue catalogue--with-breadcrumb">
        <!-- Display breadcrumb navigation back to the homepage. -->
        <nav aria-label="Breadcrumb">
          <ol class="breadcrumb site-breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Products</li>
          </ol>
        </nav>
        <!-- End of breadcrumb navigation. -->

        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
          <h1 class="catalogue-title mb-0">Products</h1>

          <!-- Keyword search form using GET parameter q on name and summary. -->
          <form class="d-flex align-items-center gap-2" method="get" action="products.php" role="search">
            <label class="visually-hidden" for="product-search-input">Search products</label>
            <input
              id="product-search-input"
              type="search"
              name="q"
              class="form-control rounded-pill"
              placeholder="Search products..."
              value="<?= htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8') ?>"
            />
            <button type="submit" class="btn btn-dark rounded-pill px-4">Search</button>
            <?php if ($searchQuery !== ''): ?>
            <a href="products.php" class="btn btn-outline-secondary rounded-pill px-3 text-nowrap">Clear</a>
            <?php endif; ?>
          </form>
        </div>

        <?php if ($searchQuery !== '' && !$xmlLoadError && count($items) > 0): ?>
        <p class="text-secondary small mb-3">
          Showing <?= count($items) ?> <?= count($items) === 1 ? 'result' : 'results' ?> for
          <strong>&ldquo;<?= htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8') ?>&rdquo;</strong>.
          <a href="products.php" class="ms-2 text-dark fw-semibold">Show all products</a>
        </p>
        <?php endif; ?>

        <?php if ($xmlLoadError): ?>
        <div class="alert alert-warning my-4" role="alert">
          Product catalogue data could not be loaded right now. Please try again later.
        </div>
        <?php elseif (count($items) === 0): ?>
        <div class="border rounded-3 p-4 p-md-5 my-4 bg-light">
          <h2 class="h5 fw-bold mb-2">No matching products found</h2>
          <?php if ($searchQuery !== ''): ?>
          <p class="text-secondary mb-3">
            No products matched <strong>&ldquo;<?= htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8') ?>&rdquo;</strong>
            in the product name or summary.
          </p>
          <a href="products.php" class="btn btn-dark btn-sm rounded-pill px-4">
            Clear search &amp; view all products
          </a>
          <?php else: ?>
          <p class="text-secondary mb-0">There are currently no products in the catalogue.</p>
          <?php endif; ?>
        </div>
        <?php else: ?>
        <!-- Follow the reference category grid across phone, tablet and desktop widths. -->
        <div class="row g-0 catalogue-row">
          <?php foreach ($items as $item): ?>
          <?php
          $detailUrl = 'product-detail.php?id=' . rawurlencode($item['id']);
          $imageAlt = trim($item['name'] . ($item['summary'] !== '' ? ' ' . $item['summary'] : ''));
          ?>
          <article class="col-6 col-md-4 col-lg-3 item-block">
            <!-- The reference reserves a square for each product photograph. -->
            <div class="photo-header">
              <a href="<?= htmlspecialchars($detailUrl, ENT_QUOTES, 'UTF-8') ?>">
                <img
                  class="img-fluid w-100"
                  src="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>"
                  alt="<?= htmlspecialchars($imageAlt, ENT_QUOTES, 'UTF-8') ?>"
                  width="500"
                  height="500"
                />
              </a>
            </div>
            <!-- End of product photograph. -->
            <h2 class="item-name">
              <a
                href="<?= htmlspecialchars($detailUrl, ENT_QUOTES, 'UTF-8') ?>"
                class="text-decoration-none text-dark"
              ><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></a>
            </h2>
            <p class="item-facts"><?= htmlspecialchars($item['summary'], ENT_QUOTES, 'UTF-8') ?></p>
            <p class="item-price"><?= format_ikea_price($item['price']) ?></p>
          </article>
          <?php endforeach; ?>
        </div>
        <!-- End of the product listing. -->
        <?php endif; ?>
      </div>
    </main>
    <!-- End of product catalogue main content. -->

<?php require __DIR__ . '/includes/footer.php'; ?>
