<?php
/*
  Assignment: Final Project Part II
  Project: IKEA Hong Kong Website
  Scope: Display the existing homepage with XML-backed product recommendations.
  Group: 1
  Members:
    ZHAO Yuheng    (Student ID: 24545131)
    CAI Peijia     (Student ID: 25522310)
    CHAN Pak Ching (Student ID: 25529697)
  Date: 2026-12-05
*/

require_once __DIR__ . '/includes/xml-helper.php';
require_once __DIR__ . '/includes/catalogue-helper.php';

/*
  Purpose: Load an XML file from data/ and return matching DOMElement nodes in document order.
  Input:   $file - XML file name inside data/ (e.g. "home-categories.xml", "items.xml").
           $path - XPath expression selecting nodes (e.g. "/items/item").
  Output:  array of DOMElement nodes, or an empty array if the XML file is missing or invalid.
*/
function home_nodes(string $file, string $path): array {
    $doc = load_xml_file(xml_data_path($file));
    return $doc ? iterator_to_array((new DOMXPath($doc))->query($path), false) : [];
}

// Load category strip entries from data/home-categories.xml (/categories/category).
$categories = home_nodes('home-categories.xml', '/categories/category');

// Load up to three featured catalogue items from data/items.xml (/items/item), skipping items marked featured="0".
$featured = [];
foreach (home_nodes('items.xml', '/items/item') as $itemNode) {
    $featuredAttr = strtolower(trim($itemNode->getAttribute('featured')));
    $featuredChild = strtolower(catalogue_child_text($itemNode, 'featured'));
    if ($featuredAttr === '0' || $featuredAttr === 'false' || $featuredChild === '0' || $featuredChild === 'false') {
        continue;
    }
    $featured[] = $itemNode;
    if (count($featured) >= 3) {
        break;
    }
}

// Read each curated under-$200 card from data/home-under200.xml (/picks/pick) in display order.
$catalogue = load_xml_file(xml_data_path('home-under200.xml'));
$picks = [];
if ($catalogue !== null) {
    foreach ((new DOMXPath($catalogue))->query('/picks/pick') as $node) {
        $card = [];
        foreach (['url','image','alt','name','summary','price','previous','tag','tagClass','badge','badgeClass'] as $field) {
            $card[$field] = catalogue_child_text($node, $field);
        }
        if (is_numeric($card['price']) && (float)$card['price'] >= 0 && (float)$card['price'] < 200) {
            $picks[] = $card;
        }
    }
}

/*
  Purpose: Escape XML text and HTML attribute values to prevent malformed HTML or XSS output.
  Input:   $value - raw text read from an XML node.
  Output:  string - HTML-safe UTF-8 string.
*/
function home_pick_escape(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Use the shared session-aware navigation and keep the original homepage carousel behaviour.
$pageTitle = 'IKEA Hong Kong | Group 1';
$bodyClass = 'home-page';
$extraJs = ['js/home-category-strip.js'];
require __DIR__ . '/includes/header.php';
?>
    <!-- Begin homepage main content: XML-driven categories, promotions, under-$200 picks, and featured items. -->
    <main class="shell flex-grow-1">
      <div class="home-content">
        <h1 class="visually-hidden">IKEA Hong Kong</h1>
        <!-- Browse featured product categories before the homepage promotions. -->
        <div class="home-category-carousel">
          <div class="home-category-stage position-relative">
            <button
              type="button"
              class="home-category-arrow home-category-arrow--prev"
              aria-label="Previous categories"
              aria-controls="home-category-strip"
              hidden
            >
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </button>
            <nav
              class="home-category-strip d-flex flex-nowrap overflow-x-auto"
              id="home-category-strip"
              aria-label="Featured product categories"
            >
            <?php foreach ($categories as $c): ?>
              <a href="<?= home_pick_escape(catalogue_child_text($c,'href')) ?>">
                <img src="<?= home_pick_escape(catalogue_child_text($c,'image')) ?>" width="80" height="80" alt="" />
                <span><?= home_pick_escape(catalogue_child_text($c,'title')) ?></span>
              </a>
            <?php endforeach; ?>
            <?php if (!$categories): ?><span>Categories are temporarily unavailable.</span><?php endif; ?>
            </nav>
            <button
              type="button"
              class="home-category-arrow home-category-arrow--next"
              aria-label="Next categories"
              aria-controls="home-category-strip"
              hidden
            >
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </button>
          </div>
          <!-- Synchronize horizontal category scrolling with a custom IKEA-style trackbar on overflow. -->
          <div class="home-category-scrollbar" hidden>
            <div
              class="home-category-scrollbar-track"
              role="scrollbar"
              tabindex="0"
              aria-label="Scroll featured product categories"
              aria-controls="home-category-strip"
              aria-orientation="horizontal"
              aria-valuemin="0"
              aria-valuemax="100"
              aria-valuenow="0"
            >
              <div class="home-category-scrollbar-thumb"></div>
            </div>
          </div>
        </div>
        <!-- End of featured product categories. -->
        <div class="row g-3 mb-3">
          <div class="col-12 col-md-6">
            <div class="home-promo position-relative">
              <a class="d-block" href="https://www.ikea.com.hk/en/online-shopping/store-organize-livingroom">
                <img class="d-block img-fluid w-100" src="img/home/living-room-storage.jpeg" width="900" height="1045" alt="Explore living room storage" />
              </a>
              <div class="home-hotspot-wrap" style="--x: 76.6%; --y: 19.2%">
                <button type="button" class="home-hotspot" aria-expanded="false" aria-label="Show product details: BILLY/OXBERG"></button>
                <a class="home-hotspot-card" href="https://www.ikea.com.hk/en/search?q=BILLY%2FOXBERG">
                  <img class="home-hotspot-card__thumb" src="img/home/hotspots/1097015_PE864665_S4.webp" width="64" height="64" alt="" />
                  <span class="home-hotspot-card__info">
                    <span class="home-hotspot-card__badge home-hotspot-card__badge--nlp">New lower price</span>
                    <span class="home-hotspot-card__name">BILLY/OXBERG</span>
                    <span class="home-hotspot-card__facts">bookcase with doors, brown walnut effect, 80x30x202 cm</span>
                    <span class="home-hotspot-card__price"><span class="currency">$</span>1,069</span>
                    <span class="home-hotspot-card__prev">Previous price: $1,199</span>
                  </span>
                  <span class="home-hotspot-card__chevron" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                      <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
              </div>
            </div>
          </div>
          <div class="col-6 col-md-3 d-flex flex-column gap-3">
            <div class="home-promo position-relative">
              <a class="d-block" href="https://www.ikea.com.hk/en/page/newitems">
                <img class="d-block img-fluid w-100" src="img/home/new-products.jpeg" width="500" height="500" alt="Shop new products" />
              </a>
              <div class="home-hotspot-wrap" style="--x: 42.9%; --y: 18.6%">
                <button type="button" class="home-hotspot" aria-expanded="false" aria-label="Show product details: ANKARUDDEN"></button>
                <a class="home-hotspot-card" href="https://www.ikea.com.hk/en/search?q=ANKARUDDEN">
                  <img class="home-hotspot-card__thumb" src="img/home/hotspots/1486730_PE1002550_S4.webp" width="64" height="64" alt="" />
                  <span class="home-hotspot-card__info">
                    <span class="home-hotspot-card__badge home-hotspot-card__badge--new">New</span>
                    <span class="home-hotspot-card__name">ANKARUDDEN</span>
                    <span class="home-hotspot-card__facts">wardrobe with sliding doors, oak effect, 98x60x190 cm</span>
                    <span class="home-hotspot-card__price"><span class="currency">$</span>1,999</span>
                  </span>
                  <span class="home-hotspot-card__chevron" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                      <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
              </div>
            </div>
            <div class="home-promo position-relative">
              <a class="d-block" href="https://www.ikea.com.hk/en/campaign/new-lower-price">
                <img class="d-block img-fluid w-100" src="img/home/new-lower-price.jpeg" width="500" height="667" alt="Shop products at new lower prices" />
              </a>
              <div class="home-hotspot-wrap" style="--x: 55.8%; --y: 17.9%">
                <button type="button" class="home-hotspot" aria-expanded="false" aria-label="Show product details: MACKAP&#196;R"></button>
                <a class="home-hotspot-card" href="https://www.ikea.com.hk/en/search?q=MACKAP%C3%84R">
                  <img class="home-hotspot-card__thumb" src="img/home/hotspots/1094141_PE863318_S4.webp" width="64" height="64" alt="" />
                  <span class="home-hotspot-card__info">
                    <span class="home-hotspot-card__badge home-hotspot-card__badge--nlp">New lower price</span>
                    <span class="home-hotspot-card__name">MACKAP&#196;R</span>
                    <span class="home-hotspot-card__facts">coat rack with shoe storage unit, white, 78x32x200 cm</span>
                    <span class="home-hotspot-card__price"><span class="currency">$</span>399<span class="decimal">.9</span></span>
                    <span class="home-hotspot-card__prev">Previous price: $499.9</span>
                  </span>
                  <span class="home-hotspot-card__chevron" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                      <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
              </div>
            </div>
          </div>
          <div class="col-6 col-md-3 d-flex flex-column gap-3">
            <a class="d-block" href="https://www.ikea.com.hk/en/customerservice/about-shopping/yuu-rewards-club">
              <img class="d-block img-fluid w-100" src="img/home/yuu-rewards.jpeg" width="500" height="667" alt="Explore yuu Rewards Club offers" />
            </a>
            <a class="d-block" href="https://www.ikea.com.hk/en/rooms/bedroom#cozy">
              <img class="d-block img-fluid w-100" src="img/home/cozy-bedroom.webp" width="500" height="500" alt="Explore cozy bedroom ideas" />
            </a>
          </div>
        </div>

        <section class="home-card-section home-products-section" id="home-deals" aria-labelledby="home-deals-title">
          <h2 class="home-card-section__title" id="home-deals-title">Best deal in IKEA</h2>
          <div class="home-section-tabs" role="tablist" aria-label="Offer groups"><button type="button" class="home-section-tab is-active" aria-controls="home-deals-1" aria-pressed="true">yuu extra warm duvet offer</button>
            <button type="button" class="home-section-tab" aria-controls="home-deals-2" aria-pressed="false">The week&#x27;s special offer</button>
            <button type="button" class="home-section-tab" aria-controls="home-deals-3" aria-pressed="false">Appliance clearance</button></div>
          <div id="home-deals-1"><div class="home-card-carousel">
            <div class="home-category-viewport position-relative">
              <button
                type="button"
                class="home-category-arrow home-category-arrow--prev"
                aria-label="Previous yuu extra warm duvet offer"
                aria-controls="home-deals-1-track"
                hidden
              >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
              <div class="home-card-track home-product-track" id="home-deals-1-track">
                <a class="home-product-card" href="https://www.ikea.com.hk/en/products/duvets-and-pillows/duvets/skogsfraken-art-00607225">
                    <div class="home-product-card__media-wrap"><img class="home-product-card__media" src="img/home/deals/1439506_PE985346_S4.webp" width="269" height="269" alt="" /></div>
                    <h3 class="home-product-card__name">SKOGSFRÄKEN</h3>
                    <p class="home-product-card__facts">duvet, extra warm, 150x200 cm</p>
                    <p class="home-product-card__price">&#36;449.9</p><p class="home-product-card__price">yuu member &#36;382.4</p>
                  </a>
                  <a class="home-product-card" href="https://www.ikea.com.hk/en/products/duvets-and-pillows/duvets/skogsfraken-art-00607230">
                    <div class="home-product-card__media-wrap"><img class="home-product-card__media" src="img/home/deals/1390530_PE965436_S4.webp" width="269" height="269" alt="" /></div>
                    <h3 class="home-product-card__name">SKOGSFRÄKEN</h3>
                    <p class="home-product-card__facts">duvet, extra warm, 200x200 cm</p>
                    <p class="home-product-card__price">&#36;549.9</p><p class="home-product-card__price">yuu member &#36;467.4</p>
                  </a>
                  <a class="home-product-card" href="https://www.ikea.com.hk/en/products/duvets-and-pillows/duvets/skogsfraken-art-90607235">
                    <div class="home-product-card__media-wrap"><img class="home-product-card__media" src="img/home/deals/1390530_PE965436_S4.webp" width="269" height="269" alt="" /></div>
                    <h3 class="home-product-card__name">SKOGSFRÄKEN</h3>
                    <p class="home-product-card__facts">duvet, extra warm, 240x220 cm</p>
                    <p class="home-product-card__price">&#36;749.9</p><p class="home-product-card__price">yuu member &#36;637.4</p>
                  </a>
              </div>
              <button
                type="button"
                class="home-category-arrow home-category-arrow--next"
                aria-label="Next yuu extra warm duvet offer"
                aria-controls="home-deals-1-track"
                hidden
              >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
            </div>
            <div class="home-category-scrollbar" hidden>
              <div
                class="home-category-scrollbar-track"
                role="scrollbar"
                tabindex="0"
                aria-label="Scroll yuu extra warm duvet offer"
                aria-controls="home-deals-1-track"
                aria-orientation="horizontal"
                aria-valuemin="0"
                aria-valuemax="100"
                aria-valuenow="0"
              >
                <div class="home-category-scrollbar-thumb"></div>
              </div>
            </div>
          </div></div>
          <div id="home-deals-2" hidden><div class="home-card-carousel">
            <div class="home-category-viewport position-relative">
              <button
                type="button"
                class="home-category-arrow home-category-arrow--prev"
                aria-label="Previous The week&#x27;s special offer"
                aria-controls="home-deals-2-track"
                hidden
              >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
              <div class="home-card-track home-product-track" id="home-deals-2-track">
                <a class="home-product-card" href="https://www.ikea.com.hk/en/products/coffee-and-tea/mugs-and-cups/ikea-365+-art-60279725">
                    <div class="home-product-card__media-wrap"><img class="home-product-card__media" src="img/home/deals/0713394_PE729487_S4.webp" width="269" height="269" alt="" /></div>
                    <h3 class="home-product-card__name">IKEA 365+</h3>
                    <p class="home-product-card__facts">mug, clear glass, 24 cl</p>
                    <p class="home-product-card__price">&#36;6.9</p>
                  </a>
              </div>
              <button
                type="button"
                class="home-category-arrow home-category-arrow--next"
                aria-label="Next The week&#x27;s special offer"
                aria-controls="home-deals-2-track"
                hidden
              >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
            </div>
            <div class="home-category-scrollbar" hidden>
              <div
                class="home-category-scrollbar-track"
                role="scrollbar"
                tabindex="0"
                aria-label="Scroll The week&#x27;s special offer"
                aria-controls="home-deals-2-track"
                aria-orientation="horizontal"
                aria-valuemin="0"
                aria-valuemax="100"
                aria-valuenow="0"
              >
                <div class="home-category-scrollbar-thumb"></div>
              </div>
            </div>
          </div></div>
          <div id="home-deals-3" hidden><div class="home-card-carousel">
            <div class="home-category-viewport position-relative">
              <button
                type="button"
                class="home-category-arrow home-category-arrow--prev"
                aria-label="Previous Appliance clearance"
                aria-controls="home-deals-3-track"
                hidden
              >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
              <div class="home-card-track home-product-track" id="home-deals-3-track">
                <a class="home-product-card" href="https://www.ikea.com.hk/en/products/kitchen-appliances/extractor-hood/utdrag-art-60508982">
                    <div class="home-product-card__media-wrap"><img class="home-product-card__media" src="img/home/deals/0755572_PE748471_S4.webp" width="269" height="269" alt="" /></div>
                    <h3 class="home-product-card__name">UTDRAG</h3>
                    <p class="home-product-card__facts">built-in extractor hood, stainless steel, 60 cm</p>
                    <p class="home-product-card__price">&#36;890</p>
                  </a>
                  <a class="home-product-card" href="https://www.ikea.com.hk/en/products/kitchen-appliances/extractor-hood/underverk-art-80508962">
                    <div class="home-product-card__media-wrap"><img class="home-product-card__media" src="img/home/deals/1200484_PE904981_S4.webp" width="269" height="269" alt="" /></div>
                    <h3 class="home-product-card__name">UNDERVERK</h3>
                    <p class="home-product-card__facts">built-in extractor hood, stainless steel, 60 cm</p>
                    <p class="home-product-card__price">&#36;1490</p>
                  </a>
                  <a class="home-product-card" href="https://www.ikea.com.hk/en/products/kitchen-appliances/extractor-hood/rytmisk-art-70508953">
                    <div class="home-product-card__media-wrap"><img class="home-product-card__media" src="img/home/deals/0606587_PE687404_S4.webp" width="269" height="269" alt="" /></div>
                    <h3 class="home-product-card__name">RYTMISK</h3>
                    <p class="home-product-card__facts">wall mounted extractor hood, stainless steel, 60 cm</p>
                    <p class="home-product-card__price">&#36;990</p>
                  </a>
                  <a class="home-product-card" href="https://www.ikea.com.hk/en/products/kitchen-appliances/microwave-and-steam-oven/matalskare-art-80508269">
                    <div class="home-product-card__media-wrap"><img class="home-product-card__media" src="img/home/deals/0754942_PE748188_S4.webp" width="269" height="269" alt="" /></div>
                    <h3 class="home-product-card__name">MATÄLSKARE</h3>
                    <p class="home-product-card__facts">microwave oven, IKEA 300 stainless steel</p>
                    <p class="home-product-card__price">&#36;1990</p>
                  </a>
                  <a class="home-product-card" href="https://www.ikea.com.hk/en/products/kitchen-appliances/microwave-and-steam-oven/varmd-art-80517891">
                    <div class="home-product-card__media-wrap"><img class="home-product-card__media" src="img/home/deals/0680057_PE719783_S4.webp" width="269" height="269" alt="" /></div>
                    <h3 class="home-product-card__name">VÄRMD</h3>
                    <p class="home-product-card__facts">microwave oven, IKEA 300 black</p>
                    <p class="home-product-card__price">&#36;790</p>
                  </a>
                  <a class="home-product-card" href="https://www.ikea.com.hk/en/products/kitchen-appliances/microwave-and-steam-oven/lagan-art-30609505">
                    <div class="home-product-card__media-wrap"><img class="home-product-card__media" src="img/home/deals/1412015_PE973487_S4.webp" width="269" height="269" alt="" /></div>
                    <h3 class="home-product-card__name">LAGAN</h3>
                    <p class="home-product-card__facts">built-in microwave, black</p>
                    <p class="home-product-card__price">&#36;890</p>
                  </a>
                  <a class="home-product-card" href="https://www.ikea.com.hk/en/products/kitchen-appliances/appliance-accessories/nyttig-fil-900-art-40528858">
                    <div class="home-product-card__media-wrap"><img class="home-product-card__media" src="img/home/deals/0754960_PE748199_S4.webp" width="269" height="269" alt="" /></div>
                    <h3 class="home-product-card__name">NYTTIG FIL 900</h3>
                    <p class="home-product-card__facts">charcoal filter</p>
                    <p class="home-product-card__price">&#36;75</p>
                  </a>
                  <a class="home-product-card" href="https://www.ikea.com.hk/en/products/kitchen-appliances/microwave-and-steam-oven/anratta-art-90508264">
                    <div class="home-product-card__media-wrap"><img class="home-product-card__media" src="img/home/deals/0754878_PE748146_S4.webp" width="269" height="269" alt="" /></div>
                    <h3 class="home-product-card__name">ANRÄTTA</h3>
                    <p class="home-product-card__facts">microwave oven, IKEA 500 stainless steel</p>
                    <p class="home-product-card__price">&#36;3290</p>
                  </a>
                  <a class="home-product-card" href="https://www.ikea.com.hk/en/products/kitchen-appliances/appliance-accessories/nyttig-art-30426638">
                    <div class="home-product-card__media-wrap"><img class="home-product-card__media" src="img/home/deals/0755142_PE748278_S4.webp" width="269" height="269" alt="" /></div>
                    <h3 class="home-product-card__name">NYTTIG</h3>
                    <p class="home-product-card__facts">hob separator for drawer, white, 60 cm</p>
                    <p class="home-product-card__price">&#36;75</p>
                  </a>
                  <a class="home-product-card" href="https://www.ikea.com.hk/en/products/kitchen-appliances/appliance-accessories/nyttig-fil-400-art-20528859">
                    <div class="home-product-card__media-wrap"><img class="home-product-card__media" src="img/home/deals/0754955_PE748195_S4.webp" width="269" height="269" alt="" /></div>
                    <h3 class="home-product-card__name">NYTTIG FIL 400</h3>
                    <p class="home-product-card__facts">charcoal filter, 2 pieces</p>
                    <p class="home-product-card__price">&#36;125</p>
                  </a>
                  <a class="home-product-card" href="https://www.ikea.com.hk/en/products/kitchen-appliances/appliance-accessories/nyttig-fil-120-art-80528861">
                    <div class="home-product-card__media-wrap"><img class="home-product-card__media" src="img/home/deals/0754954_PE748194_S4.webp" width="269" height="269" alt="" /></div>
                    <h3 class="home-product-card__name">NYTTIG FIL 120</h3>
                    <p class="home-product-card__facts">charcoal filter, 2 pieces</p>
                    <p class="home-product-card__price">&#36;200</p>
                  </a>
                  <a class="home-product-card" href="https://www.ikea.com.hk/en/products/kitchen-appliances/appliance-accessories/nyttig-tub-125-art-00528855">
                    <div class="home-product-card__media-wrap"><img class="home-product-card__media" src="img/home/deals/0755146_PE748282_S4.webp" width="269" height="269" alt="" /></div>
                    <h3 class="home-product-card__name">NYTTIG TUB 125</h3>
                    <p class="home-product-card__facts">flexible pipe for fan</p>
                    <p class="home-product-card__price">&#36;120</p>
                  </a>
              </div>
              <button
                type="button"
                class="home-category-arrow home-category-arrow--next"
                aria-label="Next Appliance clearance"
                aria-controls="home-deals-3-track"
                hidden
              >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
            </div>
            <div class="home-category-scrollbar" hidden>
              <div
                class="home-category-scrollbar-track"
                role="scrollbar"
                tabindex="0"
                aria-label="Scroll Appliance clearance"
                aria-controls="home-deals-3-track"
                aria-orientation="horizontal"
                aria-valuemin="0"
                aria-valuemax="100"
                aria-valuenow="0"
              >
                <div class="home-category-scrollbar-thumb"></div>
              </div>
            </div>
          </div></div>
        </section>
        <script>
          document.querySelectorAll("#home-deals button[aria-pressed]").forEach(function (button, index, buttons) {
            button.addEventListener("click", function () {
              buttons.forEach(function (item) {
                const active = item === button;
                item.setAttribute("aria-pressed", String(active));
                item.classList.toggle("is-active", active);
                document.getElementById(item.getAttribute("aria-controls")).hidden = !active;
              });
              window.dispatchEvent(new Event("resize"));
            });
          });
        </script>


        <!-- Trending on Social 10-card portrait carousel matching IKEA HK's social highlights strip. -->
        <section class="home-card-section home-social-section" aria-labelledby="home-social-heading">
          <h2 class="home-card-section__title" id="home-social-heading">
            Trending on Social
          </h2>
          <div class="home-card-carousel">
            <div class="home-category-viewport position-relative">
              <button
                type="button"
                class="home-category-arrow home-category-arrow--prev"
                aria-label="Previous Trending on Social items"
                aria-controls="home-social-track"
                hidden
              >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
              <div class="home-card-track home-social-track" id="home-social-track">
                <a class="home-social-card" href="https://www.ikea.com.hk/en/products/kitchen-tools/cooking-utensils/besinning-art-20494784">
                  <img class="home-social-card__media" src="img/home/social/spatula.jpg" width="180" height="240" alt="5-star silicone spatula" />
                  <span class="home-social-card__pill">5-star silicone spatula</span>
                </a>
                <a class="home-social-card" href="https://www.ikea.com.hk/en/collections/vinterfint">
                  <img class="home-social-card__media" src="img/home/social/christmas.webp" width="180" height="240" alt="Christmas collection" />
                  <span class="home-social-card__pill">Christmas collection</span>
                </a>
                <a class="home-social-card" href="https://www.ikea.com.hk/en/campaign/home-decoration-ideas">
                  <img class="home-social-card__media" src="img/home/social/hot-items.jpg" width="180" height="240" alt="Hot items" />
                  <span class="home-social-card__pill">Hot items</span>
                </a>
                <a class="home-social-card" href="https://www.ikea.com.hk/en/rooms/lighting-and-home-electronics">
                  <img class="home-social-card__media" src="img/home/social/viral-lamp.jpg" width="180" height="240" alt="Viral lamp" />
                  <span class="home-social-card__pill">Viral lamp</span>
                </a>
                <a class="home-social-card" href="https://www.ikea.com.hk/en/rooms/bedroom#cozy">
                  <img class="home-social-card__media" src="img/home/social/cozy-winter.jpg" width="180" height="240" alt="Cozy winter" />
                  <span class="home-social-card__pill">Cozy winter</span>
                </a>
                <a class="home-social-card" href="https://www.ikea.com.hk/en/search?q=VARDAGEN+pot">
                  <img class="home-social-card__media" src="img/home/social/cast-iron-pot.jpg" width="180" height="240" alt="Enamelled cast iron pot" />
                  <span class="home-social-card__pill">Enamelled cast iron pot</span>
                </a>
                <a class="home-social-card" href="https://www.ikea.com.hk/en/collections/ikea-xbox-yxstaby">
                  <img class="home-social-card__media" src="img/home/social/yxstaby.jpg" width="180" height="240" alt="YXSTABY collection" />
                  <span class="home-social-card__pill">YXSTABY collection</span>
                </a>
                <a class="home-social-card" href="https://www.ikea.com.hk/en/collections/konstrunda">
                  <img class="home-social-card__media" src="img/home/social/konstrunda.jpg" width="180" height="240" alt="KONSTRUNDA art collection" />
                  <span class="home-social-card__pill">KONSTRUNDA art collection</span>
                </a>
                <a class="home-social-card" href="https://www.ikea.com.hk/en/products/bathroom-furniture/shelfing-units/husbyan-art-90601653">
                  <img class="home-social-card__media" src="img/home/social/husbyan.jpg" width="180" height="240" alt="HUSBYÅN wall cabinet" />
                  <span class="home-social-card__pill">HUSBYÅN wall cabinet</span>
                </a>
                <a class="home-social-card" href="https://www.ikea.com.hk/en/products/storing-and-washing/food-and-cooking-utensil-organisers?name[]=N%C3%85LBLECKA">
                  <img class="home-social-card__media" src="img/home/social/nalblecka.jpg" width="180" height="240" alt="NÅLBLECKA organiser" />
                  <span class="home-social-card__pill">NÅLBLECKA organiser</span>
                </a>
              </div>
              <button
                type="button"
                class="home-category-arrow home-category-arrow--next"
                aria-label="Next Trending on Social items"
                aria-controls="home-social-track"
                hidden
              >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
            </div>
            <div class="home-category-scrollbar" hidden>
              <div
                class="home-category-scrollbar-track"
                role="scrollbar"
                tabindex="0"
                aria-label="Scroll Trending on Social cards"
                aria-controls="home-social-track"
                aria-orientation="horizontal"
                aria-valuemin="0"
                aria-valuemax="100"
                aria-valuenow="0"
              >
                <div class="home-category-scrollbar-thumb"></div>
              </div>
            </div>
          </div>
        </section>

        <!-- More tips vertical story carousel (standardizing IKEA HK's English page heading) with Explore CTA. -->
        <section class="home-card-section home-tips-section" aria-labelledby="home-tips-heading">
          <div class="home-section-header">
            <h2 class="home-card-section__title mb-0" id="home-tips-heading">
              More tips
            </h2>
            <a
              class="home-pill-link home-pill-link--dark"
              href="https://www.ikea.com.hk/en/popular-on-social-media"
            >
              Explore trending products
            </a>
          </div>
          <div class="home-card-carousel">
            <div class="home-category-viewport position-relative">
              <button
                type="button"
                class="home-category-arrow home-category-arrow--prev"
                aria-label="Previous tips"
                aria-controls="home-tips-track"
                hidden
              >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
              <div class="home-card-track home-tips-track" id="home-tips-track">
                <a class="home-tip-card" href="https://www.ikea.com.hk/en/popular-on-social-media">
                  <img class="home-tip-card__media" src="img/home/tips/glis.png" width="280" height="400" alt="GLIS storage boxes tip" />
                  <span class="home-tip-card__play" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                      <path d="M8 5v14l11-7z" />
                    </svg>
                  </span>
                  <div class="home-tip-card__overlay">
                    <span class="home-tip-card__eyebrow">GLIS</span>
                    <h3 class="home-tip-card__title">Spinning for storage</h3>
                  </div>
                </a>
                <a class="home-tip-card" href="https://www.ikea.com.hk/en/popular-on-social-media">
                  <img class="home-tip-card__media" src="img/home/tips/skinnfisk.jpg" width="280" height="400" alt="SKINNFISK drip coffee tip" />
                  <span class="home-tip-card__play" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                      <path d="M8 5v14l11-7z" />
                    </svg>
                  </span>
                  <div class="home-tip-card__overlay">
                    <span class="home-tip-card__eyebrow">SKINNFISK</span>
                    <h3 class="home-tip-card__title">Junior Barista</h3>
                  </div>
                </a>
                <a class="home-tip-card" href="https://www.ikea.com.hk/en/popular-on-social-media">
                  <img class="home-tip-card__media" src="img/home/tips/enudden.png" width="280" height="400" alt="ENUDDEN over-the-door hanger tip" />
                  <span class="home-tip-card__play" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                      <path d="M8 5v14l11-7z" />
                    </svg>
                  </span>
                  <div class="home-tip-card__overlay">
                    <span class="home-tip-card__eyebrow">ENUDDEN</span>
                    <h3 class="home-tip-card__title">Successfully securing the deposit</h3>
                  </div>
                </a>
                <a class="home-tip-card" href="https://www.ikea.com.hk/en/popular-on-social-media">
                  <img class="home-tip-card__media" src="img/home/tips/nipasen.png" width="280" height="400" alt="NIPÅSEN hall bench with coat rack tip" />
                  <span class="home-tip-card__play" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                      <path d="M8 5v14l11-7z" />
                    </svg>
                  </span>
                  <div class="home-tip-card__overlay">
                    <span class="home-tip-card__eyebrow">NIPÅSEN</span>
                    <h3 class="home-tip-card__title">Triple-purpose</h3>
                  </div>
                </a>
                <a class="home-tip-card" href="https://www.ikea.com.hk/en/popular-on-social-media">
                  <img class="home-tip-card__media" src="img/home/tips/ikea-picks.png" width="280" height="400" alt="IKEA hidden gems tip" />
                  <span class="home-tip-card__play" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                      <path d="M8 5v14l11-7z" />
                    </svg>
                  </span>
                  <div class="home-tip-card__overlay">
                    <span class="home-tip-card__eyebrow">IKEA</span>
                    <h3 class="home-tip-card__title">We are selling these!!!</h3>
                  </div>
                </a>
                <a class="home-tip-card" href="https://www.ikea.com.hk/en/popular-on-social-media">
                  <img class="home-tip-card__media" src="img/home/tips/billy.jpg" width="280" height="400" alt="BILLY bookcase with foldable table tip" />
                  <span class="home-tip-card__play" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                      <path d="M8 5v14l11-7z" />
                    </svg>
                  </span>
                  <div class="home-tip-card__overlay">
                    <span class="home-tip-card__eyebrow">BILLY</span>
                    <h3 class="home-tip-card__title">A bookcase and table in one</h3>
                  </div>
                </a>
              </div>
              <button
                type="button"
                class="home-category-arrow home-category-arrow--next"
                aria-label="Next tips"
                aria-controls="home-tips-track"
                hidden
              >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
            </div>
            <div class="home-category-scrollbar" hidden>
              <div
                class="home-category-scrollbar-track"
                role="scrollbar"
                tabindex="0"
                aria-label="Scroll More tips cards"
                aria-controls="home-tips-track"
                aria-orientation="horizontal"
                aria-valuemin="0"
                aria-valuemax="100"
                aria-valuenow="0"
              >
                <div class="home-category-scrollbar-thumb"></div>
              </div>
            </div>
          </div>
        </section>

        <!-- Under $200 picks product carousel matching IKEA HK's seasonal value recommendations. -->

        <section class="home-card-section home-products-section" aria-labelledby="home-under200-heading">
          <div class="home-section-header">
            <h2 class="home-card-section__title mb-0" id="home-under200-heading">
              Under $200 picks
            </h2>
            <a
              class="home-pill-link home-pill-link--outline"
              href="https://www.ikea.com.hk/en/rooms/bedroom#cozy"
            >
              <span>See more</span>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </a>
          </div>
          <nav class="home-section-tabs" aria-label="Under $200 pick collections">
            <a class="home-section-tab is-active" href="https://www.ikea.com.hk/en/rooms/bedroom#cozy" aria-current="page">Cosy winter</a>
            <a class="home-section-tab" href="https://www.ikea.com.hk/en/offer/all-offers">Combo offer</a>
            <a class="home-section-tab" href="https://www.ikea.com.hk/en/collections/vinterfint">Xmas recommendations</a>
          </nav>
          <div class="home-card-carousel">
            <div class="home-category-viewport position-relative">
              <button
                type="button"
                class="home-category-arrow home-category-arrow--prev"
                aria-label="Previous Under $200 picks"
                aria-controls="home-under200-track"
                hidden
              >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
              <div class="home-card-track home-product-track" id="home-under200-track">
                <?php foreach ($picks as $pick): ?>
                <a class="home-product-card" href="<?= home_pick_escape($pick['url']) ?>">
                  <div class="home-product-card__media-wrap">
                    <?php if ($pick['badge'] !== ''): ?><span class="<?= home_pick_escape($pick['badgeClass']) ?>"><?= home_pick_escape($pick['badge']) ?></span><?php endif; ?>
                    <img class="home-product-card__media" src="<?= home_pick_escape($pick['image']) ?>" width="269" height="269" alt="<?= home_pick_escape($pick['alt']) ?>" />
                  </div>
                  <?php if ($pick['tag'] !== ''): ?><span class="<?= home_pick_escape($pick['tagClass']) ?>"><?= home_pick_escape($pick['tag']) ?></span><?php endif; ?>
                  <h3 class="home-product-card__name"><?= home_pick_escape($pick['name']) ?></h3>
                  <p class="home-product-card__facts"><?= home_pick_escape($pick['summary']) ?></p>
                  <?php [$whole, $fraction] = array_pad(explode('.', $pick['price'], 2), 2, ''); ?>
                  <p class="home-product-card__price"><span class="currency">$</span><?= home_pick_escape($whole) ?><?php if ($fraction !== ''): ?><span class="decimal">.<?= home_pick_escape($fraction) ?></span><?php endif; ?></p>
                  <?php if ($pick['previous'] !== ''): ?><p class="home-product-card__prev-price"><?= home_pick_escape($pick['previous']) ?></p><?php endif; ?>
                </a>
                <?php endforeach; ?>
                <?php if (!$picks): ?>
                <p><?= $catalogue === null ? 'Product data is currently unavailable.' : 'No products under $200 are available.' ?></p>
                <?php endif; ?>
              </div>
              <button
                type="button"
                class="home-category-arrow home-category-arrow--next"
                aria-label="Next Under $200 picks"
                aria-controls="home-under200-track"
                hidden
              >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
            </div>
            <div class="home-category-scrollbar" hidden>
              <div
                class="home-category-scrollbar-track"
                role="scrollbar"
                tabindex="0"
                aria-label="Scroll Under $200 picks"
                aria-controls="home-under200-track"
                aria-orientation="horizontal"
                aria-valuemin="0"
                aria-valuemax="100"
                aria-valuenow="0"
              >
                <div class="home-category-scrollbar-thumb"></div>
              </div>
            </div>
          </div>
        </section>

        <!-- Four-column staggered shop-the-room inspiration masonry grid with floating IKEA product popovers. -->
        <section class="home-card-section home-inspiration-section" aria-label="Shop the room inspiration">
          <div class="row g-3">
            <div class="col-6 col-md-3 d-flex flex-column gap-3">
              <div class="home-promo position-relative">
                <img class="d-block img-fluid w-100" src="img/home/inspiration/room-01.webp" width="500" height="500" alt="Living room corner with BÅRSLÖV sofa and OLSERÖD side table" />
              <div class="home-hotspot-wrap" style="--x: 18%; --y: 49%">
                <button type="button" class="home-hotspot" aria-expanded="false" aria-label="Show product details: B&#197;RSL&#214;V"></button>
                <a class="home-hotspot-card" href="https://www.ikea.com.hk/en/search?q=B%C3%85RSL%C3%96V">
                  <img class="home-hotspot-card__thumb" src="img/home/hotspots/1213693_PE911220_S4.webp" width="64" height="64" alt="" />
                  <span class="home-hotspot-card__info">
                    <span class="home-hotspot-card__name">B&#197;RSL&#214;V</span>
                    <span class="home-hotspot-card__facts">3-seat sofa-bed with chaise longue, Tibbleby beige/grey</span>
                    <span class="home-hotspot-card__price"><span class="currency">$</span>5,799</span>
                  </span>
                  <span class="home-hotspot-card__chevron" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                      <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
              </div>
              <div class="home-hotspot-wrap" style="--x: 83%; --y: 55%">
                <button type="button" class="home-hotspot" aria-expanded="false" aria-label="Show product details: OLSER&#214;D"></button>
                <a class="home-hotspot-card" href="https://www.ikea.com.hk/en/search?q=OLSER%C3%96D">
                  <img class="home-hotspot-card__thumb" src="img/home/hotspots/1150823_PE884681_S4.webp" width="64" height="64" alt="" />
                  <span class="home-hotspot-card__info">
                    <span class="home-hotspot-card__name">OLSER&#214;D</span>
                    <span class="home-hotspot-card__facts">side table, anthracite/dark grey, 53x50 cm</span>
                    <span class="home-hotspot-card__price"><span class="currency">$</span>329<span class="decimal">.9</span></span>
                  </span>
                  <span class="home-hotspot-card__chevron" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                      <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
              </div>
              </div>
              <div class="home-promo position-relative">
                <img class="d-block img-fluid w-100" src="img/home/inspiration/room-02.webp" width="500" height="667" alt="Study nook with EKET wall cabinets and BRIMNES bookcase" />
              <div class="home-hotspot-wrap" style="--x: 16%; --y: 33%">
                <button type="button" class="home-hotspot" aria-expanded="false" aria-label="Show product details: EKET"></button>
                <a class="home-hotspot-card" href="https://www.ikea.com.hk/en/search?q=EKET">
                  <img class="home-hotspot-card__thumb" src="img/home/hotspots/1418051_PE976392_S4.webp" width="64" height="64" alt="" />
                  <span class="home-hotspot-card__info">
                    <span class="home-hotspot-card__name">EKET</span>
                    <span class="home-hotspot-card__facts">wall-mounted shelving unit, white, 70x35x70 cm</span>
                    <span class="home-hotspot-card__price"><span class="currency">$</span>690</span>
                  </span>
                  <span class="home-hotspot-card__chevron" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                      <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
              </div>
              <div class="home-hotspot-wrap" style="--x: 60%; --y: 28%">
                <button type="button" class="home-hotspot" aria-expanded="false" aria-label="Show product details: BRIMNES"></button>
                <a class="home-hotspot-card" href="https://www.ikea.com.hk/en/search?q=BRIMNES">
                  <img class="home-hotspot-card__thumb" src="img/home/hotspots/0644268_PE702543_S4.webp" width="64" height="64" alt="" />
                  <span class="home-hotspot-card__info">
                    <span class="home-hotspot-card__name">BRIMNES</span>
                    <span class="home-hotspot-card__facts">bookcase, white, 60x190 cm</span>
                    <span class="home-hotspot-card__price"><span class="currency">$</span>1,499</span>
                  </span>
                  <span class="home-hotspot-card__chevron" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                      <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
              </div>
              </div>
            </div>
            <div class="col-6 col-md-3 d-flex flex-column gap-3">
              <div class="home-promo position-relative">
                <img class="d-block img-fluid w-100" src="img/home/inspiration/room-03.webp" width="500" height="667" alt="Organized shelving with FJÄDERHARV desk organisers and boxes" />
              <div class="home-hotspot-wrap" style="--x: 8%; --y: 28%">
                <button type="button" class="home-hotspot" aria-expanded="false" aria-label="Show product details: FJ&#196;DERHARV"></button>
                <a class="home-hotspot-card" href="https://www.ikea.com.hk/en/search?q=FJ%C3%84DERHARV">
                  <img class="home-hotspot-card__thumb" src="img/home/hotspots/1396170_PE967195_S4.webp" width="64" height="64" alt="" />
                  <span class="home-hotspot-card__info">
                    <span class="home-hotspot-card__name">FJ&#196;DERHARV</span>
                    <span class="home-hotspot-card__facts">magazine file, white</span>
                    <span class="home-hotspot-card__price"><span class="currency">$</span>29<span class="decimal">.9</span></span>
                  </span>
                  <span class="home-hotspot-card__chevron" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                      <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
              </div>
              <div class="home-hotspot-wrap" style="--x: 42%; --y: 40%">
                <button type="button" class="home-hotspot" aria-expanded="false" aria-label="Show product details: FJ&#196;DERHARV"></button>
                <a class="home-hotspot-card" href="https://www.ikea.com.hk/en/search?q=FJ%C3%84DERHARV">
                  <img class="home-hotspot-card__thumb" src="img/home/hotspots/1396171_PE967196_S4.webp" width="64" height="64" alt="" />
                  <span class="home-hotspot-card__info">
                    <span class="home-hotspot-card__name">FJ&#196;DERHARV</span>
                    <span class="home-hotspot-card__facts">mini chest with 2 drawers, white, 16x25 cm</span>
                    <span class="home-hotspot-card__price"><span class="currency">$</span>79<span class="decimal">.9</span></span>
                  </span>
                  <span class="home-hotspot-card__chevron" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                      <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
              </div>
              <div class="home-hotspot-wrap" style="--x: 76%; --y: 27%">
                <button type="button" class="home-hotspot" aria-expanded="false" aria-label="Show product details: FJ&#196;DERHARV"></button>
                <a class="home-hotspot-card" href="https://www.ikea.com.hk/en/search?q=FJ%C3%84DERHARV">
                  <img class="home-hotspot-card__thumb" src="img/home/hotspots/1396172_PE967197_S4.webp" width="64" height="64" alt="" />
                  <span class="home-hotspot-card__info">
                    <span class="home-hotspot-card__name">FJ&#196;DERHARV</span>
                    <span class="home-hotspot-card__facts">mini chest with 2 drawers, white, 32x25 cm</span>
                    <span class="home-hotspot-card__price"><span class="currency">$</span>129<span class="decimal">.9</span></span>
                  </span>
                  <span class="home-hotspot-card__chevron" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                      <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
              </div>
              </div>
              <div class="home-promo position-relative">
                <img class="d-block img-fluid w-100" src="img/home/inspiration/room-04.webp" width="500" height="500" alt="Living room accent with FÖRLUNDA storage footstool" />
              <div class="home-hotspot-wrap" style="--x: 65%; --y: 19%">
                <button type="button" class="home-hotspot" aria-expanded="false" aria-label="Show product details: F&#214;RLUNDA"></button>
                <a class="home-hotspot-card" href="https://www.ikea.com.hk/en/search?q=F%C3%96RLUNDA">
                  <img class="home-hotspot-card__thumb" src="img/home/hotspots/1320736_PE941339_S4.webp" width="64" height="64" alt="" />
                  <span class="home-hotspot-card__info">
                    <span class="home-hotspot-card__name">F&#214;RLUNDA</span>
                    <span class="home-hotspot-card__facts">pouffe, with storage/Vissle beige</span>
                    <span class="home-hotspot-card__price"><span class="currency">$</span>399<span class="decimal">.9</span></span>
                  </span>
                  <span class="home-hotspot-card__chevron" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                      <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
              </div>
              </div>
            </div>
            <div class="col-6 col-md-3 d-flex flex-column gap-3">
              <div class="home-promo position-relative">
                <img class="d-block img-fluid w-100" src="img/home/inspiration/room-05.webp" width="500" height="500" alt="Modern lounge with LANDSKRONA sofa and STYRSPEL gaming chair" />
              <div class="home-hotspot-wrap" style="--x: 44%; --y: 61%">
                <button type="button" class="home-hotspot" aria-expanded="false" aria-label="Show product details: LANDSKRONA"></button>
                <a class="home-hotspot-card" href="https://www.ikea.com.hk/en/search?q=LANDSKRONA">
                  <img class="home-hotspot-card__thumb" src="img/home/hotspots/1576906_PE1032803_S4.webp" width="64" height="64" alt="" />
                  <span class="home-hotspot-card__info">
                    <span class="home-hotspot-card__name">LANDSKRONA</span>
                    <span class="home-hotspot-card__facts">three-seat sofa, Grann/Bomstad black/wood</span>
                    <span class="home-hotspot-card__price"><span class="currency">$</span>5,999</span>
                  </span>
                  <span class="home-hotspot-card__chevron" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                      <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
              </div>
              <div class="home-hotspot-wrap" style="--x: 82%; --y: 39%">
                <button type="button" class="home-hotspot" aria-expanded="false" aria-label="Show product details: STYRSPEL"></button>
                <a class="home-hotspot-card" href="https://www.ikea.com.hk/en/search?q=STYRSPEL">
                  <img class="home-hotspot-card__thumb" src="img/home/hotspots/1443429_PE987154_S4.webp" width="64" height="64" alt="" />
                  <span class="home-hotspot-card__info">
                    <span class="home-hotspot-card__badge home-hotspot-card__badge--nlp">New lower price</span>
                    <span class="home-hotspot-card__name">STYRSPEL</span>
                    <span class="home-hotspot-card__facts">gaming chair, red</span>
                    <span class="home-hotspot-card__price"><span class="currency">$</span>1,799</span>
                    <span class="home-hotspot-card__prev">Previous price: $2,199</span>
                  </span>
                  <span class="home-hotspot-card__chevron" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                      <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
              </div>
              </div>
              <div class="home-promo position-relative">
                <img class="d-block img-fluid w-100" src="img/home/inspiration/room-06.webp" width="500" height="667" alt="Warm dining area with RÅDMANSÖ walnut sideboard" />
              <div class="home-hotspot-wrap" style="--x: 41%; --y: 50%">
                <button type="button" class="home-hotspot" aria-expanded="false" aria-label="Show product details: R&#197;DMANS&#214;"></button>
                <a class="home-hotspot-card" href="https://www.ikea.com.hk/en/search?q=R%C3%85DMANS%C3%96">
                  <img class="home-hotspot-card__thumb" src="img/home/hotspots/1417025_PE975801_S4.webp" width="64" height="64" alt="" />
                  <span class="home-hotspot-card__info">
                    <span class="home-hotspot-card__badge home-hotspot-card__badge--nlp">New lower price</span>
                    <span class="home-hotspot-card__name">R&#197;DMANS&#214;</span>
                    <span class="home-hotspot-card__facts">cabinet, brown walnut effect, 118x49x103 cm</span>
                    <span class="home-hotspot-card__price"><span class="currency">$</span>1,799</span>
                    <span class="home-hotspot-card__prev">Previous price: $1,999</span>
                  </span>
                  <span class="home-hotspot-card__chevron" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                      <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
              </div>
              </div>
            </div>
            <div class="col-6 col-md-3 d-flex flex-column gap-3">
              <div class="home-promo position-relative">
                <img class="d-block img-fluid w-100" src="img/home/inspiration/room-07.webp" width="500" height="667" alt="Bright reading nook with STOCKHOLM 2025 armchair and floor lamp" />
              <div class="home-hotspot-wrap" style="--x: 88%; --y: 15%">
                <button type="button" class="home-hotspot" aria-expanded="false" aria-label="Show product details: STOCKHOLM 2025"></button>
                <a class="home-hotspot-card" href="https://www.ikea.com.hk/en/search?q=STOCKHOLM+2025">
                  <img class="home-hotspot-card__thumb" src="img/home/hotspots/1285165_PE933236_S4.webp" width="64" height="64" alt="" />
                  <span class="home-hotspot-card__info">
                    <span class="home-hotspot-card__name">STOCKHOLM 2025</span>
                    <span class="home-hotspot-card__facts">floor lamp, white textile/brass-plated, 159 cm</span>
                    <span class="home-hotspot-card__price"><span class="currency">$</span>999</span>
                  </span>
                  <span class="home-hotspot-card__chevron" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                      <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
              </div>
              <div class="home-hotspot-wrap" style="--x: 75%; --y: 42%">
                <button type="button" class="home-hotspot" aria-expanded="false" aria-label="Show product details: STOCKHOLM 2025"></button>
                <a class="home-hotspot-card" href="https://www.ikea.com.hk/en/search?q=STOCKHOLM+2025">
                  <img class="home-hotspot-card__thumb" src="img/home/hotspots/1334072_PE946630_S4.webp" width="64" height="64" alt="" />
                  <span class="home-hotspot-card__info">
                    <span class="home-hotspot-card__name">STOCKHOLM 2025</span>
                    <span class="home-hotspot-card__facts">cushion cover, white/black, 50x50 cm</span>
                    <span class="home-hotspot-card__price"><span class="currency">$</span>149<span class="decimal">.9</span></span>
                  </span>
                  <span class="home-hotspot-card__chevron" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                      <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
              </div>
              <div class="home-hotspot-wrap" style="--x: 30%; --y: 70%">
                <button type="button" class="home-hotspot" aria-expanded="false" aria-label="Show product details: STOCKHOLM 2025"></button>
                <a class="home-hotspot-card" href="https://www.ikea.com.hk/en/search?q=STOCKHOLM+2025">
                  <img class="home-hotspot-card__thumb" src="img/home/hotspots/1362740_PE955313_S4.webp" width="64" height="64" alt="" />
                  <span class="home-hotspot-card__info">
                    <span class="home-hotspot-card__name">STOCKHOLM 2025</span>
                    <span class="home-hotspot-card__facts">armchair, Djurmo grey/white</span>
                    <span class="home-hotspot-card__price"><span class="currency">$</span>1,799</span>
                  </span>
                  <span class="home-hotspot-card__chevron" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                      <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
              </div>
              </div>
              <div class="home-promo position-relative">
                <img class="d-block img-fluid w-100" src="img/home/inspiration/room-08.webp" width="500" height="500" alt="Dining storage with illuminated glass-door cabinet" />
              <div class="home-hotspot-wrap" style="--x: 43%; --y: 24%">
                <button type="button" class="home-hotspot" aria-expanded="false" aria-label="Show product details: BEST&#197;"></button>
                <a class="home-hotspot-card" href="https://www.ikea.com.hk/en/search?q=BEST%C3%85">
                  <img class="home-hotspot-card__thumb" src="img/home/hotspots/1420593_PE977417_S4.webp" width="64" height="64" alt="" />
                  <span class="home-hotspot-card__info">
                    <span class="home-hotspot-card__name">BEST&#197;</span>
                    <span class="home-hotspot-card__facts">storage combination w glass doors, white stained oak effect, 120x42x193 cm</span>
                    <span class="home-hotspot-card__price"><span class="currency">$</span>4,280</span>
                  </span>
                  <span class="home-hotspot-card__chevron" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                      <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
              </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Room planning tools carousel matching IKEA HK's Planning tools section. -->
        <section class="home-card-section" aria-labelledby="home-planning-heading">
          <h2 class="home-card-section__title" id="home-planning-heading">
            Planning tools
          </h2>
          <div class="home-card-carousel">
            <div class="home-category-stage position-relative">
              <button
                type="button"
                class="home-category-arrow home-category-arrow--prev"
                aria-label="Previous planning tools"
                aria-controls="home-planning-track"
                hidden
              >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
              <div class="home-card-track" id="home-planning-track">
                <a
                  class="home-feature-card"
                  href="https://www.ikea.com/addon-app/space/platform/latest/HK/en/#/room/living-room"
                  style="--card-bg: #000; --card-fg: #fff; --cta-bg: #fff; --cta-fg: #111"
                >
                  <img
                    class="home-feature-card__media"
                    src="img/home/planning/living-room.jpg"
                    width="900"
                    height="506"
                    loading="lazy"
                    alt=""
                  />
                  <div class="home-feature-card__body">
                    <h3 class="home-feature-card__title">Design living room</h3>
                    <p class="home-feature-card__desc">
                      Become your own interior designer with IKEA planning tools. Easily create smart storage solutions and bring your dream home to life.
                    </p>
                    <span class="home-feature-card__cta" aria-hidden="true">
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </span>
                  </div>
                </a>
                <a
                  class="home-feature-card"
                  href="https://www.ikea.com/addon-app/space/platform/latest/HK/en/#/room/bedroom"
                  style="--card-bg: #000; --card-fg: #fff; --cta-bg: #fff; --cta-fg: #111"
                >
                  <img
                    class="home-feature-card__media"
                    src="img/home/planning/bedroom.jpg"
                    width="900"
                    height="506"
                    loading="lazy"
                    alt=""
                  />
                  <div class="home-feature-card__body">
                    <h3 class="home-feature-card__title">Bedroom planner</h3>
                    <p class="home-feature-card__desc">
                      Wake up to what makes you super comfortable and try our comfort guide. Give your room and clothing the gift of storage that perfectly fits their needs with IKEA wardrobe.
                    </p>
                    <span class="home-feature-card__cta" aria-hidden="true">
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </span>
                  </div>
                </a>
                <a
                  class="home-feature-card"
                  href="https://www.ikea.com/addon-app/space/platform/latest/HK/en/#/room/workspace"
                  style="--card-bg: #000; --card-fg: #fff; --cta-bg: #fff; --cta-fg: #111"
                >
                  <img
                    class="home-feature-card__media"
                    src="img/home/planning/office.jpg"
                    width="900"
                    height="506"
                    loading="lazy"
                    alt=""
                  />
                  <div class="home-feature-card__body">
                    <h3 class="home-feature-card__title">Office planner</h3>
                    <p class="home-feature-card__desc">
                      Plan and design your new dream office from your own office or home with Office Planner that support different working situations.
                    </p>
                    <span class="home-feature-card__cta" aria-hidden="true">
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </span>
                  </div>
                </a>
                <a
                  class="home-feature-card"
                  href="https://www.ikea.com/addon-app/space/platform/latest/HK/en/#/room/dining"
                  style="--card-bg: #000; --card-fg: #fff; --cta-bg: #fff; --cta-fg: #111"
                >
                  <img
                    class="home-feature-card__media"
                    src="img/home/planning/dining.jpg"
                    width="900"
                    height="506"
                    loading="lazy"
                    alt=""
                  />
                  <div class="home-feature-card__body">
                    <h3 class="home-feature-card__title">Create your dining space</h3>
                    <p class="home-feature-card__desc">
                      We offer a variety of dining furniture, including extendable dining tables, folding tables, dining chairs, benches and more, allowing you to choose freely and create your ideal dining space.
                    </p>
                    <span class="home-feature-card__cta" aria-hidden="true">
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </span>
                  </div>
                </a>
                <a
                  class="home-feature-card"
                  href="https://www.ikea.com/addon-app/space/platform/latest/HK/en/#/room/childrens-room"
                  style="--card-bg: #000; --card-fg: #fff; --cta-bg: #fff; --cta-fg: #111"
                >
                  <img
                    class="home-feature-card__media"
                    src="img/home/planning/children.jpg"
                    width="900"
                    height="506"
                    loading="lazy"
                    alt=""
                  />
                  <div class="home-feature-card__body">
                    <h3 class="home-feature-card__title">Smart design that grows with your children</h3>
                    <p class="home-feature-card__desc">
                      Use IKEA planning tools to customise your children room, practical solution for your home.
                    </p>
                    <span class="home-feature-card__cta" aria-hidden="true">
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </span>
                  </div>
                </a>
                <a
                  class="home-feature-card"
                  href="https://www.ikea.com/addon-app/space/platform/latest/HK/en/#/room/bathroom"
                  style="--card-bg: #000; --card-fg: #fff; --cta-bg: #fff; --cta-fg: #111"
                >
                  <img
                    class="home-feature-card__media"
                    src="img/home/planning/bathroom.jpg"
                    width="900"
                    height="506"
                    loading="lazy"
                    alt=""
                  />
                  <div class="home-feature-card__body">
                    <h3 class="home-feature-card__title">Bathroom planner</h3>
                    <p class="home-feature-card__desc">
                      Combine storage and wash-basin that best suit the space of your bathroom.
                    </p>
                    <span class="home-feature-card__cta" aria-hidden="true">
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </span>
                  </div>
                </a>
                <a
                  class="home-feature-card"
                  href="https://www.ikea.com/addon-app/space/platform/latest/HK/en/#/room/outdoor"
                  style="--card-bg: #000; --card-fg: #fff; --cta-bg: #fff; --cta-fg: #111"
                >
                  <img
                    class="home-feature-card__media"
                    src="img/home/planning/outdoor.jpg"
                    width="900"
                    height="506"
                    loading="lazy"
                    alt=""
                  />
                  <div class="home-feature-card__body">
                    <h3 class="home-feature-card__title">Make the most of your outdoor space</h3>
                    <p class="home-feature-card__desc">
                      Keep your outdoor cushions, garden tools, and accessories organised and protected with durable, moist-proof storage furniture.
                    </p>
                    <span class="home-feature-card__cta" aria-hidden="true">
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </span>
                  </div>
                </a>
              </div>
              <button
                type="button"
                class="home-category-arrow home-category-arrow--next"
                aria-label="Next planning tools"
                aria-controls="home-planning-track"
                hidden
              >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
            </div>
            <div class="home-category-scrollbar" hidden>
              <div
                class="home-category-scrollbar-track"
                role="scrollbar"
                tabindex="0"
                aria-label="Scroll planning tools"
                aria-controls="home-planning-track"
                aria-orientation="horizontal"
                aria-valuemin="0"
                aria-valuemax="100"
                aria-valuenow="0"
              >
                <div class="home-category-scrollbar-thumb"></div>
              </div>
            </div>
          </div>
        </section>
        <!-- End of Planning tools carousel. -->

        <!-- Latest activities and seasonal promotions carousel matching IKEA HK's Latest activities section. -->
        <section class="home-card-section" aria-labelledby="home-activities-heading">
          <h2 class="home-card-section__title" id="home-activities-heading">
            Latest activities
          </h2>
          <div class="home-card-carousel">
            <div class="home-category-stage position-relative">
              <button
                type="button"
                class="home-category-arrow home-category-arrow--prev"
                aria-label="Previous latest activities"
                aria-controls="home-activities-track"
                hidden
              >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
              <div class="home-card-track" id="home-activities-track">
                <a
                  class="home-feature-card"
                  href="https://forms.cloud.microsoft/pages/responsepage.aspx?id=xdbAniWKj0GzhBx3xVWEwmNf-fs61BZMkf0IHhIuefdUNlBROThGSlI4TDFPUUxaUjJQS1BBTTkzNiQlQCN0PWcu&amp;route=shorturl"
                  style="--card-bg: #517f1e; --card-fg: #fff; --cta-bg: #fff; --cta-fg: #111"
                >
                  <img
                    class="home-feature-card__media"
                    src="img/home/activities/christmas-tree.webp"
                    width="900"
                    height="506"
                    loading="lazy"
                    alt=""
                  />
                  <div class="home-feature-card__body">
                    <h3 class="home-feature-card__title">Real Nordmann fir Christmas tree online order</h3>
                    <p class="home-feature-card__desc">
                      Order a real Christmas tree and enjoy free delivery. Our fir real Christmas trees are grown in a sustainable eco-environment in Denmark. Each tree is naturally unique, bringing a warm festive touch to your home.
                    </p>
                    <span class="home-feature-card__cta" aria-hidden="true">
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </span>
                  </div>
                </a>
                <a
                  class="home-feature-card"
                  href="https://www.ikea.com.hk/en/campaign/occupants-special-offer"
                  style="--card-bg: #c1ced4; --card-fg: #111; --cta-bg: #111; --cta-fg: #fff"
                >
                  <img
                    class="home-feature-card__media"
                    src="img/home/activities/new-home.jpg"
                    width="900"
                    height="506"
                    loading="lazy"
                    alt=""
                  />
                  <div class="home-feature-card__body">
                    <h3 class="home-feature-card__title">Bothered by new home decoration?</h3>
                    <p class="home-feature-card__desc">
                      From now till 31 December, 2026, enjoy the special offers on home delivery order to the designated estates.
                    </p>
                    <span class="home-feature-card__cta" aria-hidden="true">
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </span>
                  </div>
                </a>
                <a
                  class="home-feature-card"
                  href="https://www.ikea.com.hk/en/collections/metod"
                  style="--card-bg: #ffec43; --card-fg: #111; --cta-bg: #111; --cta-fg: #fff"
                >
                  <img
                    class="home-feature-card__media"
                    src="img/home/activities/metod-kitchen.jpg"
                    width="900"
                    height="506"
                    loading="lazy"
                    alt=""
                  />
                  <div class="home-feature-card__body">
                    <span class="home-feature-card__eyebrow">\ Store only /</span>
                    <h3 class="home-feature-card__title">METOD kitchen products offer</h3>
                    <p class="home-feature-card__desc">
                      Spend $28,000 or more on METOD kitchen products, get IKEA gift card $3,000.
                    </p>
                    <span class="home-feature-card__cta" aria-hidden="true">
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </span>
                  </div>
                </a>
                <a
                  class="home-feature-card"
                  href="https://www.ikea.com.hk/en/ikea-food"
                  style="--card-bg: #f5f5f5; --card-fg: #111; --cta-bg: #111; --cta-fg: #fff"
                >
                  <img
                    class="home-feature-card__media"
                    src="img/home/activities/swedish-taste.jpg"
                    width="900"
                    height="506"
                    loading="lazy"
                    alt=""
                  />
                  <div class="home-feature-card__body">
                    <h3 class="home-feature-card__title">A taste of Sweden, available for a limited time</h3>
                    <p class="home-feature-card__desc">
                      Savor a limited-time selection of chef-crafted dishes, freshly prepared and inspired by the flavors of Sweden.
                    </p>
                    <span class="home-feature-card__cta" aria-hidden="true">
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </span>
                  </div>
                </a>
                <a
                  class="home-feature-card"
                  href="https://www.ikea.com.hk/en/campaign/home-visit-tell-us-your-dreams"
                  style="--card-bg: #eb2c81; --card-fg: #fff; --cta-bg: #fff; --cta-fg: #111"
                >
                  <img
                    class="home-feature-card__media"
                    src="img/home/activities/home-visits.jpg"
                    width="900"
                    height="506"
                    loading="lazy"
                    alt=""
                  />
                  <div class="home-feature-card__body">
                    <h3 class="home-feature-card__title">Apply for home visits</h3>
                    <p class="home-feature-card__desc">
                      Your everyday life inspires better home solutions. Share your home with us and apply today. HK$400 IKEA gift card for selected participants who complete the visit.
                    </p>
                    <span class="home-feature-card__cta" aria-hidden="true">
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </span>
                  </div>
                </a>
                <a
                  class="home-feature-card"
                  href="https://www.ikea.com.hk/en/campaign/home-planning-service"
                  style="--card-bg: #f5f5f5; --card-fg: #111; --cta-bg: #111; --cta-fg: #fff"
                >
                  <img
                    class="home-feature-card__media"
                    src="img/home/activities/home-planning.jpg"
                    width="900"
                    height="506"
                    loading="lazy"
                    alt=""
                  />
                  <div class="home-feature-card__body">
                    <h3 class="home-feature-card__title">One stop destination to plan and furnish your home</h3>
                    <p class="home-feature-card__desc">
                      IKEA provides a one-stop professional home planning advice, and provides a variety of professional services to display your favorite furniture and home accessories so that you can make better use of the space in your home.
                    </p>
                    <span class="home-feature-card__cta" aria-hidden="true">
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </span>
                  </div>
                </a>
                <a
                  class="home-feature-card"
                  href="https://www.ikea.com.hk/en/ikea-for-business/index"
                  style="--card-bg: #c3b18d; --card-fg: #111; --cta-bg: #111; --cta-fg: #fff"
                >
                  <img
                    class="home-feature-card__media"
                    src="img/home/activities/ikea-business.jpg"
                    width="900"
                    height="506"
                    loading="lazy"
                    alt=""
                  />
                  <div class="home-feature-card__body">
                    <h3 class="home-feature-card__title">IKEA for Business</h3>
                    <p class="home-feature-card__desc">
                      We offer personalised help with your entire purchase from planning to assembly, through our IKEA for Business team. The team will gather and connect the help and services you need for interior design ideas, furnishing tips and much more.
                    </p>
                    <span class="home-feature-card__cta" aria-hidden="true">
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </span>
                  </div>
                </a>
              </div>
              <button
                type="button"
                class="home-category-arrow home-category-arrow--next"
                aria-label="Next latest activities"
                aria-controls="home-activities-track"
                hidden
              >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
            </div>
            <div class="home-category-scrollbar" hidden>
              <div
                class="home-category-scrollbar-track"
                role="scrollbar"
                tabindex="0"
                aria-label="Scroll latest activities"
                aria-controls="home-activities-track"
                aria-orientation="horizontal"
                aria-valuemin="0"
                aria-valuemax="100"
                aria-valuenow="0"
              >
                <div class="home-category-scrollbar-thumb"></div>
              </div>
            </div>
          </div>
        </section>
        <!-- End of Latest activities carousel. -->

        <!-- Sustainability 5-card portrait carousel matching IKEA HK's Sustainability strip (no heading above cards). -->
        <section class="home-card-section" aria-label="Sustainability">
          <div class="home-card-carousel">
            <div class="home-category-viewport position-relative">
              <button
                type="button"
                class="home-category-arrow home-category-arrow--prev"
                aria-label="Previous Sustainability items"
                aria-controls="home-sustainability-track"
                hidden
              >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
              <div class="home-card-track" id="home-sustainability-track">
                <a class="home-overlay-card" href="https://www.ikea.com.hk/en/about/sustainable-everyday" aria-label="Sustainability">
                  <img class="home-overlay-card__media" src="img/home/sustainability/sustainability.jpg" width="600" height="800" loading="lazy" alt="Do something, change everything" />
                  <span class="home-overlay-card__pill home-overlay-card__pill--icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                      <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
                <a class="home-overlay-card" href="https://www.ikea.com.hk/en/about/sustainable-everyday/live-more-sustainable/save-energy">
                  <img class="home-overlay-card__media" src="img/home/sustainability/save-energy.jpg" width="600" height="800" loading="lazy" alt="Save energy" />
                  <span class="home-overlay-card__pill">Save energy</span>
                </a>
                <a class="home-overlay-card" href="https://www.ikea.com.hk/en/about/sustainable-everyday/live-more-sustainable/save-water">
                  <img class="home-overlay-card__media" src="img/home/sustainability/save-water.jpg" width="600" height="800" loading="lazy" alt="Save water" />
                  <span class="home-overlay-card__pill">Save water</span>
                </a>
                <a class="home-overlay-card" href="https://www.ikea.com.hk/en/about/sustainable-everyday/live-more-sustainable/led">
                  <img class="home-overlay-card__media" src="img/home/sustainability/led-lighting.jpg" width="600" height="800" loading="lazy" alt="LED lighting" />
                  <span class="home-overlay-card__pill">LED lighting</span>
                </a>
                <a class="home-overlay-card" href="https://www.ikea.com.hk/en/about/sustainable-everyday/live-more-sustainable/waste">
                  <img class="home-overlay-card__media" src="img/home/sustainability/reduce-food-waste.jpg" width="600" height="800" loading="lazy" alt="Reduce food waste" />
                  <span class="home-overlay-card__pill">Reduce food waste</span>
                </a>
              </div>
              <button
                type="button"
                class="home-category-arrow home-category-arrow--next"
                aria-label="Next Sustainability items"
                aria-controls="home-sustainability-track"
                hidden
              >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
            </div>
            <div class="home-category-scrollbar" hidden>
              <div
                class="home-category-scrollbar-track"
                role="scrollbar"
                tabindex="0"
                aria-label="Scroll Sustainability items"
                aria-controls="home-sustainability-track"
                aria-orientation="horizontal"
                aria-valuemin="0"
                aria-valuemax="100"
                aria-valuenow="0"
              >
                <div class="home-category-scrollbar-thumb"></div>
              </div>
            </div>
          </div>
        </section>

        <!-- All services 6-card portrait carousel matching IKEA HK's All services strip (no heading above cards). -->
        <section class="home-card-section home-card-section--compact-group" aria-label="All services">
          <div class="home-card-carousel">
            <div class="home-category-viewport position-relative">
              <button
                type="button"
                class="home-category-arrow home-category-arrow--prev"
                aria-label="Previous All services items"
                aria-controls="home-services-track"
                hidden
              >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
              <div class="home-card-track" id="home-services-track">
                <a class="home-overlay-card" href="https://www.ikea.com.hk/en/customerservice">
                  <img class="home-overlay-card__media" src="img/home/services/all-services.jpg" width="600" height="800" loading="lazy" alt="All services" />
                  <span class="home-overlay-card__pill">All services</span>
                </a>
                <a class="home-overlay-card" href="https://www.ikea.com.hk/en/customerservice/about-service/delivery">
                  <img class="home-overlay-card__media" src="img/home/services/delivery.jpg" width="600" height="800" loading="lazy" alt="Delivery service" />
                  <span class="home-overlay-card__pill">Delivery service</span>
                </a>
                <a class="home-overlay-card" href="https://www.ikea.com.hk/en/customerservice/about-service/pick-up-service">
                  <img class="home-overlay-card__media" src="img/home/services/pick-up.jpg" width="600" height="800" loading="lazy" alt="Pick-up service" />
                  <span class="home-overlay-card__pill">Pick-up service</span>
                </a>
                <a class="home-overlay-card" href="https://www.ikea.com.hk/en/customerservice/about-service/assembly">
                  <img class="home-overlay-card__media" src="img/home/services/assembly.jpg" width="600" height="800" loading="lazy" alt="Assembly service" />
                  <span class="home-overlay-card__pill">Assembly service</span>
                </a>
                <a class="home-overlay-card" href="https://www.ikea.com.hk/en/customerservice/about-service/installation-services">
                  <img class="home-overlay-card__media" src="img/home/services/installation.jpg" width="600" height="800" loading="lazy" alt="Installation service" />
                  <span class="home-overlay-card__pill">Installation service</span>
                </a>
                <a class="home-overlay-card" href="https://www.ikea.com.hk/en/customerservice/about-service/disposal-of-old-furniture-service">
                  <img class="home-overlay-card__media" src="img/home/services/disposal.jpg" width="600" height="800" loading="lazy" alt="Disposal of old furniture service" />
                  <span class="home-overlay-card__pill">Disposal of old furniture service</span>
                </a>
              </div>
              <button
                type="button"
                class="home-category-arrow home-category-arrow--next"
                aria-label="Next All services items"
                aria-controls="home-services-track"
                hidden
              >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
            </div>
            <div class="home-category-scrollbar" hidden>
              <div
                class="home-category-scrollbar-track"
                role="scrollbar"
                tabindex="0"
                aria-label="Scroll All services items"
                aria-controls="home-services-track"
                aria-orientation="horizontal"
                aria-valuemin="0"
                aria-valuemax="100"
                aria-valuenow="0"
              >
                <div class="home-category-scrollbar-thumb"></div>
              </div>
            </div>
          </div>
        </section>

        <!-- Help, store & policy 6-card text-only carousel above the IKEA editorial overview box. -->
        <section class="home-card-section home-card-section--compact-group" aria-label="Help and policies">
          <div class="home-card-carousel">
            <div class="home-category-viewport position-relative">
              <button
                type="button"
                class="home-category-arrow home-category-arrow--prev"
                aria-label="Previous help and policy cards"
                aria-controls="home-help-track"
                hidden
              >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
              <div class="home-card-track" id="home-help-track">
                <a class="home-policy-card" href="https://www.ikea.com.hk/en/campaign/ikea-app">
                  <p class="home-policy-card__eyebrow">Experience new feature</p>
                  <h3 class="home-policy-card__title">IKEA APP</h3>
                  <span class="home-policy-card__cta" aria-hidden="true">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                      <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
                <a class="home-policy-card" href="https://www.ikea.com.hk/en/customerservice/about-shopping/return-policy">
                  <p class="home-policy-card__eyebrow">Up to 365 days in-home trial</p>
                  <h3 class="home-policy-card__title">Product exchange &amp; return policy</h3>
                  <span class="home-policy-card__cta" aria-hidden="true">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                      <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
                <a class="home-policy-card" href="https://www.ikea.com.hk/en/where-are-we">
                  <p class="home-policy-card__eyebrow">Locations and opening hours</p>
                  <h3 class="home-policy-card__title">IKEA store locator</h3>
                  <span class="home-policy-card__cta" aria-hidden="true">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                      <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
                <a class="home-policy-card" href="https://www.ikea.com.hk/en/customerservice/about-product/guarantees-and-warranties">
                  <p class="home-policy-card__eyebrow">Guarantee description and conditions</p>
                  <h3 class="home-policy-card__title">Product guarantees and warranties</h3>
                  <span class="home-policy-card__cta" aria-hidden="true">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                      <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
                <a class="home-policy-card" href="https://www.ikea.com.hk/en/news/detail/anti-fraud-statement-stay-alert-to-protect-your-interests">
                  <p class="home-policy-card__eyebrow">Stay Alert to Protect Your Interests</p>
                  <h3 class="home-policy-card__title">IKEA Anti-fraud Statement</h3>
                  <span class="home-policy-card__cta" aria-hidden="true">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                      <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
                <a class="home-policy-card" href="https://www.ikea.com.hk/en/recalls">
                  <p class="home-policy-card__eyebrow">Product safety updates</p>
                  <h3 class="home-policy-card__title">Product safety alerts and recall</h3>
                  <span class="home-policy-card__cta" aria-hidden="true">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                      <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </span>
                </a>
              </div>
              <button
                type="button"
                class="home-category-arrow home-category-arrow--next"
                aria-label="Next help and policy cards"
                aria-controls="home-help-track"
                hidden
              >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </button>
            </div>
            <div class="home-category-scrollbar" hidden>
              <div
                class="home-category-scrollbar-track"
                role="scrollbar"
                tabindex="0"
                aria-label="Scroll help and policy cards"
                aria-controls="home-help-track"
                aria-orientation="horizontal"
                aria-valuemin="0"
                aria-valuemax="100"
                aria-valuenow="0"
              >
                <div class="home-category-scrollbar-thumb"></div>
              </div>
            </div>
          </div>
        </section>

        <!-- Bottom IKEA editorial overview block above the shared site footer. -->
        <section class="home-seo-section" aria-labelledby="home-seo-heading">
          <div class="home-seo-box">
            <h2 id="home-seo-heading" class="home-seo-box__title">
              IKEA: Creating a Better Everyday Life for Many People
            </h2>
            <p>
              IKEA offers practical, stylish and affordable <a href="products.php"> furniture </a>, from sofas, sofa beds,
              mattresses, bed frames, wardrobes and dining tables to desks,
              storage solutions and children&#x27;s furniture, for every living
              room, kitchen, bedroom, home office and children&#x27;s room to
              meet diverse needs in different spaces and <a href="https://www.ikea.com.hk/en/rooms"> rooms </a>.
            </p>
            <p>
              Explore curtains, lighting, rugs and home accessories, as well as
              home furnishing ideas and design <a href="https://www.ikea.com.hk/en/inspirations"> inspiration </a> to create a comfortable home that reflects your style.
            </p>
            <p>
              Shop online, on the <a href="https://www.ikea.com.hk/en/campaign/ikea-app"> IKEA app </a> or at your nearest IKEA store. Enjoy Swedish food at the <a href="https://www.ikea.com.hk/en/ikea-food"> IKEA Swedish Restaurant and Bistro </a> and make use of our home services including delivery, assembly and
              so on. Discover the latest offers, promotions and member benefits.
            </p>
          </div>
        </section>
        <!-- End of homepage editorial overview block. -->
        <!-- Show up to three catalogue records from data/items.xml, linking each to its local detail page. -->
        <section class="home-card-section" aria-labelledby="featured-heading">
          <div class="home-section-header"><h2 id="featured-heading" class="home-card-section__title">Featured products</h2><a href="products.php">View all products</a></div>
          <div class="row g-3">
          <?php foreach ($featured as $item): ?>
            <?php
              $itemId = $item->getAttribute('id');
              $itemName = catalogue_child_text($item, 'name');
              $itemSummary = catalogue_child_text($item, 'summary');
              $itemPrice = catalogue_child_text($item, 'price');
              $itemImage = catalogue_child_text($item, 'image');
              $itemAlt = trim($itemName . ($itemSummary !== '' ? ', ' . $itemSummary : ''));
            ?>
            <article class="col-6 col-md-4">
              <a class="d-block text-decoration-none text-dark" href="product-detail.php?id=<?= rawurlencode($itemId) ?>">
                <div class="mb-3">
                  <img class="img-fluid w-100" width="500" height="500" style="height:auto" loading="lazy" src="<?= home_pick_escape($itemImage) ?>" alt="<?= home_pick_escape($itemAlt) ?>" />
                </div>
                <h3 class="item-name"><?= home_pick_escape($itemName) ?></h3>
              </a>
              <p class="item-facts"><?= home_pick_escape($itemSummary) ?></p>
              <p class="item-price"><?= format_ikea_price($itemPrice) ?></p>
            </article>
          <?php endforeach; ?>
          <?php if (!$featured): ?><p>Featured products are temporarily unavailable.</p><?php endif; ?>
          </div>
        </section>
        <!-- End of XML-driven featured products section. -->
      </div>
    </main>
    <!-- End of homepage main content. -->
<?php require __DIR__ . '/includes/footer.php'; ?>
