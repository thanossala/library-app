<?php
/**
 * index.php – Δημόσια αρχική σελίδα: πληροφορίες βιβλιοθήκης, εικόνα, χάρτης Leaflet,
 * σύνδεσμοι σύνδεσης και εγγραφής. Προσβάσιμη χωρίς σύνδεση.
 */
require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/book_model.php';
start_app_session();

// Πόσα βιβλία έχει η βιβλιοθήκη (από τη βάση). Αν η βάση δεν απαντά, η σελίδα συνεχίζει χωρίς τον αριθμό.
try {
    $book_count = (string) BookModel::count();
} catch (PDOException $e) {
    error_log($e->getMessage());
    $book_count = '—';
}

$page_title = LIBRARY_NAME;
$base_path = '';
$use_leaflet = true;
$css_path = 'assets/css/app.css';
$js_files = ['assets/js/map.js'];
require __DIR__ . '/../includes/header.php';
if (isset($_SESSION['user_id'])) {
    // Συνδεδεμένος χρήστης: κανονικό navbar του dashboard
    $active_page = '';
    require __DIR__ . '/../includes/navbar.php';
} else {
    require __DIR__ . '/../includes/public_navbar.php';
}
?>
<section class="hero is-link">
  <div class="hero-body">
    <div class="container">
      <div class="columns is-vcentered">
        <div class="column is-6">
          <h1 class="title">Βρες το επόμενο βιβλίο σου</h1>
          <p class="subtitle">Κράτησε βιβλία online και παρέλαβέ τα από τη βιβλιοθήκη. Ο κατάλογος έχει <strong><?= htmlspecialchars($book_count, ENT_QUOTES, 'UTF-8') ?></strong> βιβλία.</p>
          <div class="buttons">
            <?php if (isset($_SESSION['user_id'])): ?>
              <a class="button is-light" href="dashboard.php">Πήγαινε στο dashboard</a>
            <?php else: ?>
              <a class="button is-light" href="register.php">Δημιούργησε λογαριασμό</a>
              <a class="button is-link is-inverted is-outlined" href="login.php">Έχω ήδη λογαριασμό</a>
            <?php endif; ?>
          </div>
        </div>
        <div class="column is-6">
          <img src="assets/img/shelf.svg" alt="Ράφι με βιβλία" width="480" height="240">
        </div>
      </div>
    </div>
  </div>
</section>
<main class="container py-5 px-3">
  <section class="box">
    <h2 class="title is-4">Η βιβλιοθήκη</h2>
    <p>Η Δημοτική Βιβλιοθήκη δανείζει βιβλία στα μέλη της. Οι βιβλιοθηκονόμοι καταχωρίζουν δανεισμούς και επιστροφές, και τα μέλη βλέπουν πάντα ποια βιβλία είναι διαθέσιμα.</p>
    <div class="columns mt-3">
      <div class="column"><strong>Διεύθυνση</strong><br><?= htmlspecialchars(LIBRARY_ADDRESS, ENT_QUOTES, 'UTF-8') ?></div>
      <div class="column"><strong>Ωράριο</strong><br>Δευτέρα–Παρασκευή 09:00–20:00<br>Σάββατο 10:00–15:00</div>
      <div class="column"><strong>Τηλέφωνο</strong><br><?= htmlspecialchars(LIBRARY_PHONE, ENT_QUOTES, 'UTF-8') ?></div>
      <div class="column"><strong>Email</strong><br><?= htmlspecialchars(LIBRARY_EMAIL, ENT_QUOTES, 'UTF-8') ?></div>
    </div>
  </section>
  <section class="box">
    <h2 class="title is-4">Πού βρισκόμαστε</h2>
    <div id="library-map" class="map" data-lat="<?= LIBRARY_LAT ?>" data-lng="<?= LIBRARY_LNG ?>"
         data-name="<?= htmlspecialchars(LIBRARY_NAME, ENT_QUOTES, 'UTF-8') ?>"
         role="region" aria-label="Χάρτης με τη θέση της βιβλιοθήκης"></div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
