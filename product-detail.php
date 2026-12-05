<?php
/*
  Assignment: Final Project Part II
  Project: IKEA Hong Kong Website
  Scope: Render an individual product detail page dynamically from data/items.xml by exact item id.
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
  Parse a semicolon- or newline-delimited measurements string into key-value pairs when formatted as "Label: Value".
  Returns null if any part does not follow "Label: Value", allowing plain-text fallback.
*/
function parse_measurement_pairs(string $rawMeasurements): ?array
{
    $segments = preg_split('/\s*(?:;|\R)\s*/u', trim($rawMeasurements), -1, PREG_SPLIT_NO_EMPTY);
    if (!$segments) {
        return null;
    }

    $pairs = [];
    foreach ($segments as $segment) {
        $parts = explode(':', $segment, 2);
        if (count($parts) !== 2 || trim($parts[0]) === '' || trim($parts[1]) === '') {
            return null;
        }
        $pairs[] = [
            'label' => trim($parts[0]),
            'value' => trim($parts[1]),
        ];
    }
    return $pairs;
}

// Step 1: Read the requested product id from the query string.
$requestedId = isset($_GET['id']) && is_string($_GET['id']) ? trim($_GET['id']) : '';

// Step 2: Match <item id="..."> exactly in data/items.xml without falling back to the first item.
$dom = load_xml_file(xml_data_path('items.xml'));
$product = null;

if ($requestedId !== '' && $dom !== null && $dom->documentElement !== null) {
    foreach ($dom->documentElement->childNodes as $node) {
        if (!($node instanceof DOMElement) || $node->tagName !== 'item') {
            continue;
        }

        if ($node->getAttribute('id') === $requestedId) {
            $product = [
                'id' => $requestedId,
                'name' => catalogue_child_text($node, 'name'),
                'summary' => catalogue_child_text($node, 'summary'),
                'price' => catalogue_child_text($node, 'price'),
                'image' => catalogue_child_text($node, 'image'),
                'description' => catalogue_child_text($node, 'description'),
                'articleNumber' => catalogue_child_text($node, 'articleNumber'),
                'availability' => catalogue_child_text($node, 'availability'),
                'material' => catalogue_child_text($node, 'material'),
                'care' => catalogue_child_text($node, 'care'),
                'measurements' => catalogue_child_text($node, 'measurements'),
            ];
            break;
        }
    }
}

$pageTitle = $product !== null
    ? $product['name'] . ' | IKEA Hong Kong'
    : 'Product Not Found | IKEA Hong Kong';

require __DIR__ . '/includes/header.php';
?>

    <!-- Present the product detail page following IKEA Hong Kong's two-column gallery and buy-box layout. -->
    <main class="shell flex-grow-1 pdp-page">
      <!-- Display breadcrumb navigation back to the homepage and product listing. -->
      <nav aria-label="Breadcrumb">
        <ol class="breadcrumb site-breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item"><a href="products.php">Products</a></li>
          <li class="breadcrumb-item active" aria-current="page">
            <?= $product !== null ? htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') : 'Product not found' ?>
          </li>
        </ol>
      </nav>
      <!-- End of breadcrumb navigation. -->

      <?php if ($dom === null): ?>
      <div class="alert alert-warning" role="alert">Product data could not be loaded. <a href="products.php">Back to all products</a></div>
      <?php elseif ($product === null): ?>
      <!-- Step 3b: Show a clear not-found message and a link back to products.php when id is missing or unknown. -->
      <div class="border rounded-3 p-4 p-md-5 my-4 bg-light">
        <h1 class="h3 fw-bold mb-2">Product not found</h1>
        <p class="text-secondary mb-4">
          Sorry, we could not find the product you requested. Please check the link or return to the product catalogue.
        </p>
        <a href="products.php" class="btn btn-dark rounded-pill px-4">
          &larr; Back to all products
        </a>
      </div>
      <?php else: ?>
      <?php
      $imageAlt = trim($product['name'] . ($product['summary'] !== '' ? ' ' . $product['summary'] : ''));

      // Split description paragraphs so optional multi-paragraph copy matches the static layout cleanly.
      $descriptionParagraphs = [];
      if ($product['description'] !== '') {
          $descriptionParagraphs = preg_split('/\R{2,}/u', $product['description'], -1, PREG_SPLIT_NO_EMPTY) ?: [];
      }
      $introParagraph = '';
      $detailParagraphs = [];
      if (count($descriptionParagraphs) > 1) {
          $introParagraph = trim($descriptionParagraphs[0]);
          $detailParagraphs = array_slice($descriptionParagraphs, 1);
      } elseif (count($descriptionParagraphs) === 1) {
          $detailParagraphs = $descriptionParagraphs;
      }

      $hasMaterialsOrCare = ($product['material'] !== '' || $product['care'] !== '');
      $hasMeasurements = ($product['measurements'] !== '');
      $hasAccordion = (!empty($detailParagraphs) || $hasMaterialsOrCare || $hasMeasurements);
      $measurementPairs = $hasMeasurements ? parse_measurement_pairs($product['measurements']) : null;
      ?>
      <!-- Step 3a: Render the matched product's media, optional specifications, and purchase summary. -->
      <div class="row g-4 g-lg-5 align-items-start">
        <!-- Left column: borderless square product photograph, optional overview/article number, and expandable specifications. -->
        <div class="col-12 col-lg-7">
          <div class="pdp-gallery">
            <img
              src="<?= htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8') ?>"
              alt="<?= htmlspecialchars($imageAlt, ENT_QUOTES, 'UTF-8') ?>"
              width="800"
              height="800"
            />
          </div>

          <?php if ($introParagraph !== ''): ?>
          <p class="pdp-intro">
            <?= nl2br(htmlspecialchars($introParagraph, ENT_QUOTES, 'UTF-8')) ?>
          </p>
          <?php endif; ?>

          <?php if ($product['articleNumber'] !== ''): ?>
          <div class="pdp-article-meta<?= $introParagraph === '' ? ' mt-3' : '' ?>">
            <span class="pdp-article-label">Article number</span>
            <span class="pdp-article-tag"><?= htmlspecialchars($product['articleNumber'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>
          <?php endif; ?>

          <?php if ($hasAccordion): ?>
          <!-- Group available product specifications, materials, and dimensions into IKEA-style expandable rows. -->
          <div class="pdp-accordion<?= ($introParagraph === '' && $product['articleNumber'] === '') ? ' mt-3' : '' ?>">
            <?php if (!empty($detailParagraphs)): ?>
            <details open>
              <summary>Product details</summary>
              <div class="pdp-accordion__body">
                <?php foreach ($detailParagraphs as $idx => $paragraph): ?>
                <p class="<?= $idx === count($detailParagraphs) - 1 ? 'mb-0' : 'mb-2' ?>">
                  <?= nl2br(htmlspecialchars(trim($paragraph), ENT_QUOTES, 'UTF-8')) ?>
                </p>
                <?php endforeach; ?>
              </div>
            </details>
            <?php endif; ?>

            <?php if ($hasMaterialsOrCare): ?>
            <details>
              <summary>Materials &amp; care</summary>
              <div class="pdp-accordion__body">
                <dl>
                  <?php if ($product['material'] !== ''): ?>
                  <dt>Material</dt>
                  <dd><?= nl2br(htmlspecialchars($product['material'], ENT_QUOTES, 'UTF-8')) ?></dd>
                  <?php endif; ?>
                  <?php if ($product['care'] !== ''): ?>
                  <dt>Care</dt>
                  <dd><?= nl2br(htmlspecialchars($product['care'], ENT_QUOTES, 'UTF-8')) ?></dd>
                  <?php endif; ?>
                </dl>
              </div>
            </details>
            <?php endif; ?>

            <?php if ($hasMeasurements): ?>
            <details<?= (empty($detailParagraphs) && !$hasMaterialsOrCare) ? ' open' : '' ?>>
              <summary>Measurements</summary>
              <div class="pdp-accordion__body">
                <?php if ($measurementPairs !== null): ?>
                <dl>
                  <?php foreach ($measurementPairs as $pair): ?>
                  <dt><?= htmlspecialchars($pair['label'], ENT_QUOTES, 'UTF-8') ?></dt>
                  <dd><?= htmlspecialchars($pair['value'], ENT_QUOTES, 'UTF-8') ?></dd>
                  <?php endforeach; ?>
                </dl>
                <?php else: ?>
                <p class="mb-0"><?= nl2br(htmlspecialchars($product['measurements'], ENT_QUOTES, 'UTF-8')) ?></p>
                <?php endif; ?>
              </div>
            </details>
            <?php endif; ?>
          </div>
          <!-- End of expandable product specification rows. -->
          <?php endif; ?>
        </div>
        <!-- End of left product media and details column. -->

        <!-- Right column: sticky product title, IKEA superscript price, stock availability, and primary action buttons. -->
        <div class="col-12 col-lg-5">
          <div class="pdp-summary">
            <h1 class="pdp-name"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="pdp-facts"><?= htmlspecialchars($product['summary'], ENT_QUOTES, 'UTF-8') ?></p>
            <p class="item-price pdp-price"><?= format_ikea_price($product['price']) ?></p>

            <!-- Only display availability recorded for this item in data/items.xml. -->
            <?php if ($product['availability'] !== ''): ?>
            <div class="pdp-stock-card" aria-label="Availability">
              <p class="pdp-stock-note mb-0"><?= nl2br(htmlspecialchars($product['availability'], ENT_QUOTES, 'UTF-8')) ?></p>
            </div>
            <?php endif; ?>
            <!-- End of availability card. -->

            <!-- Provide IKEA primary add-to-bag button and wishlist shortcut. -->
            <div class="pdp-cta-row">
              <button type="button" class="btn-ikea-primary">
                Add to shopping bag
              </button>
              <a
                href="https://www.ikea.com.hk/en/shoppinglist"
                class="pdp-wishlist-btn"
                aria-label="<?= htmlspecialchars('Save ' . $product['name'] . ' to wishlist', ENT_QUOTES, 'UTF-8') ?>"
              >
                <img src="img/header-wishlist.svg" width="22" height="22" alt="" />
              </a>
            </div>
            <!-- End of primary action row. -->

            <div class="mt-4">
              <a href="products.php" class="text-dark fw-bold small">
                &larr; Back to all products
              </a>
            </div>
          </div>
        </div>
        <!-- End of right purchase summary column. -->
      </div>
      <?php endif; ?>
    </main>
    <!-- End of product detail main content. -->

<?php require __DIR__ . '/includes/footer.php'; ?>
