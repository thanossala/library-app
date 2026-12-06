<?php
/**
 * member/history.php – Ιστορικό δανεισμών.
 * Η PHP ελέγχει τον ρόλο και επιστρέφει το HTML· η JavaScript φέρνει τα δεδομένα από το API.
 */
require_once __DIR__ . '/../../app/auth.php';
$base_path = '../';
require_role(ROLE_MEMBER, false, $base_path);   // χωρίς session: σύνδεση, λάθος ρόλος: Forbidden Action
header('Cache-Control: no-store');

$page_title = 'Ιστορικό δανεισμών | ' . LIBRARY_NAME;
$active_page = 'history';
$css_path = '../assets/css/app.css';
$js_files = ['../assets/js/app.js', '../assets/js/my-loans.js'];
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/navbar.php';
?>
<main class="container py-5 px-3">
  <h1 class="title">Ιστορικό δανεισμών</h1>

  <p id="notice" class="notification is-hidden" role="status"></p>
  <div id="list" data-history="1"></div>
  <p id="empty" class="has-text-grey is-hidden"></p>
</main>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
