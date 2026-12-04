<?php
/*
  Assignment: Final Project Part II
  Project: IKEA Hong Kong Website
  Scope: Send Gmail verification code and reset user password in data/users.xml.
  Group: 1
  Members:
    ZHAO Yuheng    (Student ID: 24545131)
    CAI Peijia     (Student ID: 25522310)
    CHAN Pak Ching (Student ID: 25529697)
  Date: 2026-12-05
*/

require_once __DIR__ . '/includes/xml-helper.php';
require_once __DIR__ . '/includes/validation.php';
date_default_timezone_set('Asia/Hong_Kong');

$email = '';
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));

    if ($action === 'send_code') {
        $emailErr = validate_gmail($email);
        if ($emailErr !== '') {
            $errors[] = $emailErr;
        } else {
            $code = (string) random_int(100000, 999999);
            $expiresAt = (string) (time() + 600);
            $userFound = false;

            $saved = update_xml_file(
                xml_data_path('users.xml'),
                'users',
                function (DOMDocument $dom) use ($email, $code, $expiresAt, &$userFound) {
                    foreach ($dom->getElementsByTagName('user') as $userNode) {
                        $storedEmail = strtolower(trim($userNode->getElementsByTagName('email')->item(0)?->textContent ?? ''));
                        if ($storedEmail === $email) {
                            $userFound = true;
                            $userNode->getElementsByTagName('reset_code_hash')->item(0)->textContent = password_hash($code, PASSWORD_DEFAULT);
                            $userNode->getElementsByTagName('reset_expires_at')->item(0)->textContent = $expiresAt;
                            return true;
                        }
                    }
                    return false;
                }
            );

            if (!$userFound) {
                $errors[] = 'No account found with that Gmail address.';
            } elseif ($saved) {
                $subject = 'IKEA HK Password Reset Verification Code';
                $body = "Your verification code is: {$code}\r\nThis code will expire in 10 minutes.\r\n";
                $headers = "MIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\n";
                if (mail($email, $subject, $body, $headers)) {
                    $success = 'Verification code sent! Please check your Gmail inbox or spam folder.';
                } else {
                    $errors[] = 'Failed to send verification email. Please check XAMPP mail settings.';
                }
            } else {
                $errors[] = 'Could not save verification code. Please try again.';
            }
        }
    
        } elseif ($action === 'reset_password') {
        $codeInput = trim((string) ($_POST['verification_code'] ?? ''));
        $newPassword = (string) ($_POST['new_password'] ?? '');
        $confirmNewPassword = (string) ($_POST['confirm_new_password'] ?? '');

        $emailErr = validate_gmail($email);
        if ($emailErr !== '') {
            $errors[] = $emailErr;
        }
        if ($codeInput === '') {
            $errors[] = 'Verification code is required.';
        }
        $passwordErr = validate_password($newPassword, $confirmNewPassword);
        if ($passwordErr !== '') {
            $errors[] = $passwordErr;
        }

        if (empty($errors)) {
            $resetError = '';
            $resetOk = false;

            $saved = update_xml_file(
                xml_data_path('users.xml'),
                'users',
                function (DOMDocument $dom) use ($email, $codeInput, $newPassword, &$resetError, &$resetOk) {
                    foreach ($dom->getElementsByTagName('user') as $userNode) {
                        $storedEmail = strtolower(trim($userNode->getElementsByTagName('email')->item(0)?->textContent ?? ''));
                        if ($storedEmail === $email) {
                            $codeHash = $userNode->getElementsByTagName('reset_code_hash')->item(0)?->textContent ?? '';
                            $expiresAt = (int) ($userNode->getElementsByTagName('reset_expires_at')->item(0)?->textContent ?? '0');

                            if ($codeHash === '' || time() > $expiresAt) {
                                $resetError = 'Verification code is missing or expired. Please request a new one.';
                                return false;
                            }
                            if (!password_verify($codeInput, $codeHash)) {
                                $resetError = 'Invalid verification code.';
                                return false;
                            }

                            $userNode->getElementsByTagName('password_hash')->item(0)->textContent = password_hash($newPassword, PASSWORD_DEFAULT);
                            $userNode->getElementsByTagName('reset_code_hash')->item(0)->textContent = '';
                            $userNode->getElementsByTagName('reset_expires_at')->item(0)->textContent = '';
                            $resetOk = true;
                            return true;
                        }
                    }
                    $resetError = 'No account found with that Gmail address.';
                    return false;
                }
            );

            if ($resetOk && $saved) {
                $success = 'Password reset successfully. You can now log in with your new password.';
            } else {
                $errors[] = $resetError !== '' ? $resetError : 'Could not reset password. Please try again.';
            }
        }
    }
}

$pageTitle = 'Forgot Password | IKEA Hong Kong';
require __DIR__ . '/includes/header.php';
?>

    <main class="shell flex-grow-1">
      <div class="home-content">
        <h1>Reset your password</h1>

        <!-- Start of password recovery form section. -->
        <div class="row">
  <div class="col-12 col-md-6 col-lg-4">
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
           

            <!-- Step 1: Request verification code -->
            <form action="forgot-password.php" method="post" class="mb-4">  
              <input type="hidden" name="action" value="send_code" />        
              <h2 class="h5 mb-3">Step 1: Request verification code</h2>
              <div class="mb-3">
                <label for="recovery-email" class="form-label"
                  >Gmail address</label
                >
                <input
                  type="email"
                  class="form-control"
                  id="recovery-email"
                  name="email"
                  value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"  
                  required
                />
              </div>
              <button type="submit" class="btn btn-outline-dark w-100">
                Send verification code
              </button>
            </form>

            <hr class="my-4" />

            <!-- Step 2: Enter verification code and set new password -->
            <form action="forgot-password.php" method="post">
              <input type="hidden" name="action" value="reset_password" />
              <h2 class="h5 mb-3">Step 2: Verify code and set new password</h2>
              <div class="mb-3">
                <label for="reset-email" class="form-label">Gmail address</label>
                <input
                  type="email"
                  class="form-control"
                  id="reset-email"
                  name="email"
                  value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                  required
                />
                </div>
              <div class="mb-3">
                <label for="verification-code" class="form-label"
                  >Verification code</label
                >
                <input
                  type="text"
                  class="form-control"
                  id="verification-code"
                  name="verification_code"
                  required
                />
              </div>
              <div class="mb-3">
                <label for="new-password" class="form-label"
                  >New password</label
                >
                <input
                  type="password"
                  class="form-control"
                  id="new-password"
                  name="new_password"
                  minlength="8"
                  required
                />
              </div>
              <div class="mb-3">
                <label for="confirm-new-password" class="form-label"
                  >Confirm new password</label
                >
                <input
                  type="password"
                  class="form-control"
                  id="confirm-new-password"
                  name="confirm_new_password"
                  minlength="8"
                  required
                />
              </div>
              <button type="submit" class="btn btn-dark w-100">
                Reset password
              </button>
            </form>

            <!-- Link back to the login page -->
            <div class="mt-3">
              <a href="login.php">Back to Log in</a>
            </div>
          </div>
        </div>
        <!-- End of password recovery form section. -->
      </div>
    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>
