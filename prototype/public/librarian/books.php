<?php
/**
 * librarian/books.php – Διαχείριση βιβλίων.
 * Η PHP ελέγχει τον ρόλο και επιστρέφει το HTML· η JavaScript φέρνει τα δεδομένα από το API.
 */
require_once __DIR__ . '/../../app/auth.php';
$base_path = '../';
require_role(ROLE_LIBRARIAN, false, $base_path);   // χωρίς session: σύνδεση, λάθος ρόλος: Forbidden Action
header('Cache-Control: no-store');

$page_title = 'Διαχείριση βιβλίων | ' . LIBRARY_NAME;
$active_page = 'books';
$css_path = '../assets/css/app.css';
$js_files = ['../assets/js/app.js', '../assets/js/books-admin.js'];
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/navbar.php';
?>
<main class="container py-5 px-3">
  <!-- Τίτλος και κουμπί: αλλάζουν γραμμή στο κινητό αντί να βγαίνουν έξω από την οθόνη -->
  <div class="is-flex is-flex-wrap-wrap is-justify-content-space-between is-align-items-center is-gap-3 mb-4">
    <h1 class="title mb-0">Διαχείριση βιβλίων</h1>
    <a class="button is-primary" href="book_form.php">+ Νέο βιβλίο</a>
  </div>
  <form id="search-form" class="field has-addons mb-4" role="search">
    <div class="control is-expanded"><input id="search" class="input" type="search" placeholder="Τίτλος, συγγραφέας ή κατηγορία" aria-label="Αναζήτηση"></div>
    <div class="control"><button class="button is-primary" type="submit">Αναζήτηση</button></div>
  </form>
  <p id="notice" class="notification is-hidden" role="status"></p>
  <div id="list"></div>
  <p id="empty" class="has-text-grey is-hidden"></p>
</main>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
