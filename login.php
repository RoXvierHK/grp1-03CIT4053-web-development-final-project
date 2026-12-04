<?php
/*
  Assignment: Final Project Part II
  Project: IKEA Hong Kong Website
  Scope: register.php / forgot-password.php
  Group: 1
  Members:
    ZHAO Yuheng    (Student ID: 24545131)
    CAI Peijia     (Student ID: 25522310)
    CHAN Pak Ching (Student ID: 25529697)
  Date: 2026-12-04
*/

require_once __DIR__ . '/includes/xml-helper.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$email = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Please enter your email and password.';
    } else {
        $usersDom = load_xml_file(xml_data_path('users.xml'));
        $matchedUser = null;

        if ($usersDom !== null) {
            foreach ($usersDom->getElementsByTagName('user') as $userNode) {
                $storedEmail = strtolower(trim($userNode->getElementsByTagName('email')->item(0)?->textContent ?? ''));
                $storedHash = $userNode->getElementsByTagName('password_hash')->item(0)?->textContent ?? '';
                if ($storedEmail === $email && password_verify($password, $storedHash)) {
                    $storedUsername = trim($userNode->getElementsByTagName('username')->item(0)?->textContent ?? '');
$matchedUser = ['username' => $storedUsername, 'email' => $storedEmail];
break;
                }
            }
        }

        if ($matchedUser !== null) {
            session_regenerate_id(true);
            $_SESSION['user_email'] = $matchedUser['email'];
            $_SESSION['username'] = $matchedUser['username'];
            $target = is_file(__DIR__ . '/index.php') ? 'index.php' : 'contact.php';
            header('Location: ' . $target);
            exit;
        }

        $error = 'Invalid email or password.';
    }
}
$pageTitle = 'Log in | IKEA Hong Kong';
require __DIR__ . '/includes/header.php';
?>

    <!-- Present the login form content. -->
    <main class="shell flex-grow-1">
      <div class="home-content">
        <h1>Log in</h1>
        <!-- Start of login form section. -->
                <div class="row">
          <div class="col-12 col-md-6 col-lg-4">
            <?php if ($error !== ''): ?>
              <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
              </div>
            <?php endif; ?>

            <form action="login.php" method="post">
              <!-- Email input field -->
              <div class="mb-3">
                <label for="login-email" class="form-label">Email</label>
                <input
                  type="email"
                  class="form-control"
                  id="login-email"
                  name="email"
                  value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                  required
                />
              </div>

              <!-- Password input field -->
              <div class="mb-3">
                <label for="login-password" class="form-label">Password</label>
                <input
                  type="password"
                  class="form-control"
                  id="login-password"
                  name="password"
                  required
                />
              </div>

              <!-- Submit button -->
              <button type="submit" class="btn btn-dark w-100">Log in</button>
            </form>

            <!-- Links to registration and password recovery pages -->
            <div class="mt-3 d-flex justify-content-between">
              <a href="register.html">Create an account</a>
              <a href="forgot-password.html">Forgot Password</a>
            </div>
          </div>
        </div>
        <!-- End of login form section. -->
      </div>
    </main>
    <!-- End of login content. -->

    <?php require __DIR__ . '/includes/footer.php'; ?>
    <?php if ($error !== ''): ?>
  <div class="alert alert-danger" role="alert">
    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
  </div>
<?php endif; ?>