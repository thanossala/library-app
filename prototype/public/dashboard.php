<?php
/**
 * dashboard.php – Κοινό dashboard για μέλη και βιβλιοθηκονόμους.
 * Η σελίδα είναι ίδια για όλους, αλλά το μενού και οι κάρτες αλλάζουν ανάλογα με τον ρόλο (RBAC).
 */
require_once __DIR__ . '/../app/auth.php';
$base_path = '';
require_user(false, $base_path);   // χωρίς session: ανακατεύθυνση στη σύνδεση
header('Cache-Control: no-store');

$page_title = 'Αρχική | ' . LIBRARY_NAME;
$active_page = 'home';
$css_path = 'assets/css/app.css';
$js_files = [];
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/navbar.php';   // ορίζει και τον πίνακα $menu του ρόλου

$descriptions = [
    'catalog'      => 'Δες τα βιβλία και κράτησε όποιο είναι διαθέσιμο.',
    'reservations' => $is_librarian ? 'Δες τις κρατήσεις των μελών.' : 'Δες και ακύρωσε τις κρατήσεις σου.',
    'loans'        => $is_librarian ? 'Καταχώρισε δανεισμούς από τις κρατήσεις.' : 'Τα βιβλία που έχεις δανειστεί και η ημερομηνία επιστροφής.',
    'history'      => 'Όλοι οι δανεισμοί σου μέχρι σήμερα.',
    'books'        => 'Πρόσθεσε, άλλαξε ή διέγραψε βιβλία.',
    'returns'      => 'Καταχώρισε την επιστροφή ενός βιβλίου.',
];
?>
<main class="container py-5 px-3">
  <h1 class="title">Καλώς ήρθες, <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?></h1>
  <p class="subtitle">Συνδέθηκες ως <strong><?= $is_librarian ? 'Βιβλιοθηκονόμος' : 'Μέλος' ?></strong>.</p>
  <div class="columns is-multiline">
    <?php foreach ($menu as $key => $item): ?>
      <?php if ($key === 'home') continue; ?>
      <div class="column is-12-mobile is-6-tablet is-4-desktop">
        <a class="box" href="<?= $item[1] ?>">
          <h2 class="title is-5"><?= $item[0] ?></h2>
          <p class="has-text-grey"><?= $descriptions[$key] ?></p>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
