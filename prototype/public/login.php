<?php
/**
 * login.php – Σελίδα σύνδεσης. Η φόρμα στέλνεται με JavaScript (fetch) στο api/login.php.
 */
require_once __DIR__ . '/../app/auth.php';
start_app_session();
if (isset($_SESSION['user_id'])) {   // ήδη συνδεδεμένος
    header('Location: dashboard.php');
    exit;
}

$page_title = 'Σύνδεση | ' . LIBRARY_NAME;
$base_path = '';
$css_path = 'assets/css/app.css';
$js_files = ['assets/js/account.js'];
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/public_navbar.php';
?>
<main class="container py-5 px-3">
  <div class="columns is-centered">
    <div class="column is-6-tablet is-4-desktop">
      <section class="box">
        <h1 class="title is-4">Σύνδεση</h1>
        <form id="login-form" novalidate>
          <div class="field">
            <label class="label" for="login-email">Email</label>
            <input class="input" type="email" id="login-email" name="email" autocomplete="username" required>
          </div>
          <div class="field">
            <label class="label" for="login-password">Κωδικός</label>
            <input class="input" type="password" id="login-password" name="password" autocomplete="current-password" required>
          </div>
          <button type="submit" class="button is-link is-fullwidth">Σύνδεση</button>
        </form>
        <p class="notification is-hidden mt-4" id="login-result" role="status" aria-live="polite"></p>
        <p class="mt-3">Δεν έχεις λογαριασμό; <a href="register.php">Εγγραφή</a></p>
      </section>
    </div>
  </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
