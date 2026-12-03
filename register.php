<?php
/*
  Assignment: Final Project Part II
  Project: IKEA Hong Kong Website
  Scope: Handle user registration and store records in data/users.xml.
  Group: 1
  Members:
    ZHAO Yuheng    (Student ID: 24545131)
    CAI Peijia     (Student ID: 25522310)
    CHAN Pak Ching (Student ID: 25529697)
  Date: 2026-11-04
*/

require_once __DIR__ . '/includes/xml-helper.php';
require_once __DIR__ . '/includes/validation.php';
date_default_timezone_set('Asia/Hong_Kong');

$username = '';
$email = '';
$errors = [];
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

    $usernameErr = validate_username($username);
    if ($usernameErr !== '') {
        $errors[] = $usernameErr;
    }

        $emailErr = validate_gmail($email);
    if ($emailErr !== '') {
        $errors[] = $emailErr;
    }
        $passwordErr = validate_password($password, $confirmPassword);
    if ($passwordErr !== '') {
        $errors[] = $passwordErr;
    }
            // 1. Check for duplicate Gmail in data/users.xml when basic validation passes.
    if (empty($errors)) {
        $usersDom = load_xml_file(xml_data_path('users.xml'));
        if ($usersDom !== null) {
            foreach ($usersDom->getElementsByTagName('user') as $userNode) {
                $existingEmail = $userNode->getElementsByTagName('email')->item(0)?->textContent ?? '';
                if (strtolower(trim($existingEmail)) === $email) {
                    $errors[] = 'This Gmail address is already registered.';
                    break;
                }
            }
        }
    }

    // 2. Append new <user> node to data/users.xml when no errors remain.
    if (empty($errors)) {
        $saved = update_xml_file(
            xml_data_path('users.xml'),
            'users',
            function (DOMDocument $dom) use ($username, $email, $password) {
                $user = $dom->createElement('user');
                $dom->documentElement->appendChild($user);

                add_text_child($dom, $user, 'id', uniqid('u_', true));
                add_text_child($dom, $user, 'username', $username);
                add_text_child($dom, $user, 'email', $email);
                add_text_child($dom, $user, 'password_hash', password_hash($password, PASSWORD_DEFAULT));
                add_text_child($dom, $user, 'created_at', date('c'));
                add_text_child($dom, $user, 'reset_code_hash', '');
                add_text_child($dom, $user, 'reset_expires_at', '');

                return true;
            }
        );

        if ($saved) {
            $success = 'Account created successfully. You can now log in.';
            $username = '';
            $email = '';
        } else {
            $errors[] = 'Could not save your account. Please try again.';
        }
    }
}

$pageTitle = 'Register | IKEA Hong Kong';
require __DIR__ . '/includes/header.php';
?>

    <!-- End of main navigation. -->

    <!-- Present the registration form content. -->
    <main class="shell flex-grow-1">
      <div class="home-content">
        <h1>Create an account</h1>

        <?php if (!empty($errors)): ?>
  <div class="alert alert-danger" role="alert">
    <ul class="mb-0">
      <?php foreach ($errors as $error): ?>
        <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<?php if ($success !== ''): ?>
  <div class="alert alert-success" role="alert">
    <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
  </div>
<?php endif; ?>

        <!-- Start of registration form section. -->
        <div class="row">
          <div class="col-12 col-md-6 col-lg-4">
            <form action="register.php" method="post">
                <!-- Username input field -->
<div class="mb-3">
  <label for="register-username" class="form-label">Username</label>
  <input
    type="text"
    class="form-control"
    id="register-username"
    name="username"
    minlength="3"
    maxlength="20"
    pattern="[A-Za-z0-9_]{3,20}"
    required
  />
  <div class="form-text">
    3-20 characters: letters, numbers, or underscore only.
  </div>
</div>
              <!-- Gmail input field -->
              <div class="mb-3">
                <label for="register-email" class="form-label"
                  >Gmail address</label
                >
                <input
                  type="email"
                  class="form-control"
                  id="register-email"
                  name="email"
                  required
                />
                <div class="form-text">
                  Please use a valid @gmail.com address.
                </div>
              </div>

              <!-- Password input field -->
              <div class="mb-3">
                <label for="register-password" class="form-label"
                  >Password</label
                >
                <input
                  type="password"
                  class="form-control"
                  id="register-password"
                  name="password"
                  minlength="8"
                  required
                />
                <div class="form-text">
                  Please use at least 8 characters, including uppercase,
                  lowercase, and numbers.
                </div>
              </div>

              <!-- Confirm password input field -->
              <div class="mb-3">
                <label for="register-confirm-password" class="form-label"
                  >Confirm Password</label
                >
                <input
                  type="password"
                  class="form-control"
                  id="register-confirm-password"
                  name="confirm_password"
                  minlength="8"
                  required
                />
              </div>

              <!-- Submit button -->
              <button type="submit" class="btn btn-dark w-100">
                Create Account
              </button>
            </form>

            <!-- Link back to the login page -->
            <div class="mt-3">
              <a href="login.php">Already have an account? Log in</a>
            </div>
          </div>
        </div>
        <!-- End of registration form section. -->
      </div>
    </main>
    <!-- End of registration content. -->

<?php require __DIR__ . '/includes/footer.php'; ?>
    