<?php
/*
  Assignment: Final Project Part II
  Project: IKEA Hong Kong Website
  Scope: Render grouped customer service FAQs dynamically from data/faq.xml while preserving faq.html layout.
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
  Read an optional <link url="...">Label</link> element inside an FAQ <entry>.
*/
function faq_entry_link(DOMElement $entryNode): ?array
{
    foreach ($entryNode->childNodes as $child) {
        if ($child instanceof DOMElement && $child->tagName === 'link') {
            $url = trim($child->getAttribute('url'));
            $label = trim($child->textContent);
            if ($url !== '' && $label !== '' && preg_match('#^https?://#i', $url)) {
                return ['url' => $url, 'label' => $label];
            }
        }
    }
    return null;
}

/*
  Convert a category title into a URL-safe heading slug with a numeric index suffix to guarantee uniqueness.
*/
function faq_heading_id(string $categoryName, int $index): string
{
    $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $categoryName) ?? '', '-'));
    if ($slug === '') {
        $slug = 'category';
    }
    return $slug . '-heading-' . $index;
}

// Load data/faq.xml once and collect categories with their entries in original order.
$dom = load_xml_file(xml_data_path('faq.xml'));
$xmlLoadError = ($dom === null);
$categories = [];

if (!$xmlLoadError && $dom->documentElement !== null) {
    foreach ($dom->documentElement->childNodes as $catNode) {
        if (!($catNode instanceof DOMElement) || $catNode->tagName !== 'category') {
            continue;
        }

        $categoryName = trim($catNode->getAttribute('name'));
        if ($categoryName === '') {
            continue;
        }

        $entries = [];
        foreach ($catNode->childNodes as $entryNode) {
            if (!($entryNode instanceof DOMElement) || $entryNode->tagName !== 'entry') {
                continue;
            }

            $question = catalogue_child_text($entryNode, 'question');
            $answer = catalogue_child_text($entryNode, 'answer');
            if ($question === '' || $answer === '') {
                continue;
            }

            $entries[] = [
                'question' => $question,
                'answer' => $answer,
                'link' => faq_entry_link($entryNode),
            ];
        }

        if (!empty($entries)) {
            $categories[] = [
                'name' => $categoryName,
                'entries' => $entries,
            ];
        }
    }
}

$pageTitle = 'FAQ | IKEA Hong Kong';
$extraCss = ['css/faq.css'];

require __DIR__ . '/includes/header.php';
?>

    <!-- Present grouped customer service frequently asked questions with expandable rows. -->
    <main class="shell flex-grow-1 faq-page">
      <nav aria-label="Breadcrumb">
        <ol class="breadcrumb small">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item">
            <a href="https://www.ikea.com.hk/en/customerservice">Customer service</a>
          </li>
        </ol>
      </nav>
      <h1 class="fw-bold">FAQ</h1>

      <?php if ($xmlLoadError): ?>
      <div class="alert alert-warning mx-2 my-4" role="alert">
        Frequently asked questions could not be loaded right now. Please try again later.
      </div>
      <?php elseif (empty($categories)): ?>
      <p class="text-secondary mx-2 my-4">No FAQ entries are currently available.</p>
      <?php else: ?>
      <?php foreach ($categories as $catIdx => $category): ?>
      <?php
      $catNumber = $catIdx + 1;
      $headingId = faq_heading_id($category['name'], $catNumber);
      ?>
      <!-- Group the <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?> questions so each answer can open independently. -->
      <section aria-labelledby="<?= htmlspecialchars($headingId, ENT_QUOTES, 'UTF-8') ?>">
        <h2 id="<?= htmlspecialchars($headingId, ENT_QUOTES, 'UTF-8') ?>" class="h3">
          <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>
        </h2>
        <?php foreach ($category['entries'] as $entryIdx => $entry): ?>
        <?php $entryId = 'faq-entry-' . $catNumber . '-' . ($entryIdx + 1); ?>
        <details id="<?= htmlspecialchars($entryId, ENT_QUOTES, 'UTF-8') ?>">
          <summary><?= htmlspecialchars($entry['question'], ENT_QUOTES, 'UTF-8') ?></summary>
          <p>
            <?= nl2br(htmlspecialchars($entry['answer'], ENT_QUOTES, 'UTF-8')) ?><?php if ($entry['link'] !== null): ?>
            <a href="<?= htmlspecialchars($entry['link']['url'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($entry['link']['label'], ENT_QUOTES, 'UTF-8') ?></a>.<?php endif; ?>
          </p>
        </details>
        <?php endforeach; ?>
      </section>
      <?php endforeach; ?>
      <?php endif; ?>
    </main>
    <!-- End of FAQ main content. -->

<?php require __DIR__ . '/includes/footer.php'; ?>
