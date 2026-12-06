<?php
/**
 * register.php – Σελίδα εγγραφής. Η φόρμα στέλνεται με JavaScript (fetch) στο api/create_account.php.
 */
require_once __DIR__ . '/../app/auth.php';
start_app_session();
if (isset($_SESSION['user_id'])) {   // ήδη συνδεδεμένος
    header('Location: dashboard.php');
    exit;
}

$page_title = 'Εγγραφή | ' . LIBRARY_NAME;
$base_path = '';
$css_path = 'assets/css/app.css';
$js_files = ['assets/js/account.js'];
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/public_navbar.php';
?>
<main class="container py-5 px-3">
  <div class="columns is-centered">
    <div class="column is-6-tablet is-5-desktop">
      <section class="box">
        <h1 class="title is-4">Εγγραφή</h1>
        <form id="register-form" novalidate>
          <div class="field">
            <label class="label" for="username">Username</label>
            <input class="input" id="username" name="username" maxlength="30" autocomplete="username" required>
            <p class="help is-danger" id="err-username"></p>
          </div>
          <div class="field">
            <label class="label" for="email">Email</label>
            <input class="input" type="email" id="email" name="email" maxlength="190" autocomplete="email" required>
            <p class="help is-danger" id="err-email"></p>
          </div>
          <div class="field">
            <label class="label" for="password">Κωδικός</label>
            <input class="input" type="password" id="password" name="password" autocomplete="new-password" required>
            <p class="help">8–72 χαρακτήρες.</p>
            <p class="help is-danger" id="err-password"></p>
          </div>
          <div class="field">
            <label class="label" for="password2">Επιβεβαίωση κωδικού</label>
            <input class="input" type="password" id="password2" name="password2" autocomplete="new-password" required>
            <p class="help is-danger" id="err-password2"></p>
          </div>
          <div class="field">
            <label class="label" for="role_id">Ρόλος</label>
            <div class="select is-fullwidth">
              <select id="role_id" name="role_id" required>
                <option value="">Διάλεξε ρόλο</option>
                <option value="<?= ROLE_MEMBER ?>">Μέλος</option>
                <option value="<?= ROLE_LIBRARIAN ?>">Βιβλιοθηκονόμος</option>
              </select>
            </div>
            <p class="help is-danger" id="err-role_id"></p>
          </div>
          <div class="field">
            <label class="label" for="code">Ειδικός κωδικός εγγραφής</label>
            <input class="input" id="code" name="code" autocomplete="off" required>
            <p class="help is-danger" id="err-code"></p>
          </div>
          <button type="submit" class="button is-link is-fullwidth" id="register-button">Εγγραφή</button>
        </form>
        <p class="notification is-hidden mt-4" id="register-result" role="status" aria-live="polite"></p>
        <p class="mt-3">Έχεις ήδη λογαριασμό; <a href="login.php">Σύνδεση</a></p>
      </section>
    </div>
  </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
