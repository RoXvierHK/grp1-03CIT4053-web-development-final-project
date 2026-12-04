<?php
/*
  Assignment: Final Project Part II
  Project: IKEA Hong Kong Website
  Scope: Show the Contact Us page and save submitted enquiries to data/contacts.xml.
  Group: 1
  Members:
    ZHAO Yuheng    (Student ID: 24545131)
    CAI Peijia     (Student ID: 25522310)
    CHAN Pak Ching (Student ID: 25529697)
  Date: 2026-12-03
*/

require_once __DIR__ . '/includes/xml-helper.php';

// Record enquiry times in Hong Kong time.
date_default_timezone_set('Asia/Hong_Kong');

// Start the session early so the success message can survive the redirect after saving.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Field values shown in the form and validation messages for the visitor.
$form = ['name' => '', 'email' => '', 'message' => ''];
$errors = [];

/*
  Handle a submitted enquiry.
  Input:  $_POST['name'], $_POST['email'] and $_POST['message'] from the form below.
  Output: on success, one new <enquiry> is appended to <enquiries> in data/contacts.xml and the
          browser is redirected back to contact.php; on failure, $errors explains what went wrong.
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['name'] = trim((string) ($_POST['name'] ?? ''));
    $form['email'] = trim((string) ($_POST['email'] ?? ''));
    $form['message'] = trim((string) ($_POST['message'] ?? ''));

    // Server-side checks repeat the browser checks because browser prompts can be bypassed.
    if ($form['name'] === '') {
        $errors[] = 'Please enter your full name.';
    } elseif (mb_strlen($form['name']) > 100) {
        $errors[] = 'Full name must be 100 characters or fewer.';
    }

    if ($form['email'] === '') {
        $errors[] = 'Please enter your email address.';
    } elseif (filter_var($form['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Please enter a valid email address.';
    }

    if ($form['message'] === '') {
        $errors[] = 'Please enter your message.';
    } elseif (mb_strlen($form['message']) > 2000) {
        $errors[] = 'Message must be 2000 characters or fewer.';
    }

    if (empty($errors)) {
        // Append one <enquiry> to <enquiries> in data/contacts.xml while the file is locked.
        $saved = update_xml_file(xml_data_path('contacts.xml'), 'enquiries', function (DOMDocument $dom) use ($form) {
            $root = $dom->documentElement;

            // Give the new record the next number after the highest existing <id>.
            $nextId = 1;
            foreach ($root->getElementsByTagName('id') as $idNode) {
                $nextId = max($nextId, (int) $idNode->textContent + 1);
            }

            $enquiry = $dom->createElement('enquiry');
            add_text_child($dom, $enquiry, 'id', $nextId);
            add_text_child($dom, $enquiry, 'name', $form['name']);
            add_text_child($dom, $enquiry, 'email', $form['email']);
            add_text_child($dom, $enquiry, 'message', $form['message']);
            add_text_child($dom, $enquiry, 'created_at', date('c'));
            $root->appendChild($enquiry);

            return true;
        });

        if ($saved) {
            // Redirect after a successful save so refreshing the page cannot submit the enquiry twice.
            $_SESSION['contact_sent'] = true;
            header('Location: contact.php');
            exit;
        }

        $errors[] = 'Sorry, your enquiry could not be saved right now. Please try again later.';
    }
}

// Show the success message once, and only after a save that really reached data/contacts.xml.
$sent = !empty($_SESSION['contact_sent']);
unset($_SESSION['contact_sent']);

$pageTitle = 'Contact Us | IKEA Hong Kong';
require __DIR__ . '/includes/header.php';
?>
    <!-- Present the Contact Us main content with breadcrumb, FAQ banner, support channels, and enquiry form. -->
    <main class="shell flex-grow-1 contact-page">
      <!-- Display breadcrumb navigation so users can trace and return to the homepage. -->
      <nav aria-label="Breadcrumb">
        <ol class="breadcrumb site-breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
        </ol>
      </nav>
      <!-- End of breadcrumb navigation. -->

      <!-- Introduce the Contact Us page purpose before listing support options. -->
      <header class="mb-4">
        <h1 class="fw-bold mb-2">Contact Us</h1>
        <p class="text-muted mb-0">
          Need help with an order, delivery schedule, or store service? Check
          our self-service FAQ or reach our support team below.
        </p>
      </header>
      <!-- End of page heading section. -->

      <!-- Direct visitors to the local FAQ page to resolve common questions quickly. -->
      <section
        class="p-4 bg-light border rounded mb-5"
        aria-labelledby="faq-guide-heading"
      >
        <div class="d-md-flex justify-content-between align-items-center gap-3">
          <div class="mb-3 mb-md-0">
            <h2 id="faq-guide-heading" class="h4 fw-bold mb-1">
              Find quick answers in our FAQ
            </h2>
            <p class="mb-0">
              Browse common questions about store returns, online orders, and
              delivery arrangements before sending a message.
            </p>
          </div>
          <a
            class="btn btn-dark rounded-pill px-4 flex-shrink-0"
            href="faq.php"
            >View FAQ</a
          >
        </div>
      </section>
      <!-- End of FAQ guide banner. -->

      <!-- Organize customer service channels in a responsive grid across mobile and desktop screens. -->
      <section class="mb-5" aria-labelledby="channels-heading">
        <h2 id="channels-heading" class="h3 fw-bold mb-3">
          Customer Service Channels
        </h2>
        <div class="row g-4">
          <div class="col-12 col-md-4">
            <article class="h-100 p-4 border rounded">
              <h3 class="h5 fw-bold">Customer Hotline</h3>
              <p class="mb-1">Email: enquiry@ikea.com.hk</p>
              <p class="small text-muted mb-0">
                Service hours: 9:00 am – 6:30 pm (replies within 24 hours)
              </p>
            </article>
          </div>

          <div class="col-12 col-md-4">
            <article class="h-100 p-4 border rounded">
              <h3 class="h5 fw-bold">Email Support</h3>
              <p class="text-break mb-1">enquiry@ikea.com.hk</p>
              <p class="small text-muted mb-0">
                Replies typically sent within 1 working day.
              </p>
            </article>
          </div>

          <div class="col-12 col-md-4">
            <article class="h-100 p-4 border rounded">
              <h3 class="h5 fw-bold">Instant Messaging</h3>
              <p class="mb-1">Business: ikea.business@IKEA.com.hk</p>
              <p class="small text-muted mb-0">
                For IKEA for Business and commercial workspace enquiries
              </p>
            </article>
          </div>
        </div>
      </section>
      <!-- End of customer service channels section. -->

      <!-- Enquiry form: posts back to contact.php, which validates the fields and saves them to data/contacts.xml. -->
      <section class="mb-4" aria-labelledby="enquiry-heading">
        <h2 id="enquiry-heading" class="h3 fw-bold mb-3">Send Us an Enquiry</h2>
        <div class="row">
          <div class="col-12 col-md-8 col-lg-6">
            <?php if ($sent): ?>
              <!-- Confirm the enquiry only after it was written to data/contacts.xml. -->
              <div class="alert alert-success" role="status">
                Thank you! Your enquiry has been received. We will reply by email within 1 working day.
              </div>
            <?php endif; ?>
            <?php if (!empty($errors)): ?>
              <!-- List every problem so the visitor can correct the form. -->
              <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                  <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>

            <form action="contact.php" method="post">
              <div class="mb-3">
                <label for="contact-name" class="form-label">Full Name</label>
                <input
                  type="text"
                  class="form-control"
                  id="contact-name"
                  name="name"
                  maxlength="100"
                  value="<?= htmlspecialchars($form['name'], ENT_QUOTES, 'UTF-8') ?>"
                  required
                />
              </div>

              <div class="mb-3">
                <label for="contact-email" class="form-label"
                  >Email Address</label
                >
                <input
                  type="email"
                  class="form-control"
                  id="contact-email"
                  name="email"
                  aria-describedby="contact-email-help"
                  value="<?= htmlspecialchars($form['email'], ENT_QUOTES, 'UTF-8') ?>"
                  required
                />
                <div id="contact-email-help" class="form-text">
                  We will send our reply to this email address.
                </div>
              </div>

              <div class="mb-3">
                <label for="contact-message" class="form-label">Message</label>
                <textarea
                  class="form-control"
                  id="contact-message"
                  name="message"
                  rows="5"
                  maxlength="2000"
                  required
                ><?= htmlspecialchars($form['message'], ENT_QUOTES, 'UTF-8') ?></textarea>
              </div>

              <button type="submit" class="btn btn-dark rounded-pill px-4">
                Submit Enquiry
              </button>
            </form>
          </div>
        </div>
      </section>
      <!-- End of enquiry form section. -->
    </main>
    <!-- End of Contact Us main content. -->
<?php require __DIR__ . '/includes/footer.php'; ?>
