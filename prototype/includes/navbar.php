<?php
// Navbar του dashboard: ίδιο layout για όλους, διαφορετικό μενού ανά ρόλο (RBAC).
// Μεταβλητές: $base_path ('' ή '../') και $active_page (κλειδί του ενεργού στοιχείου).
$is_librarian = ($_SESSION['role_id'] === ROLE_LIBRARIAN);

if ($is_librarian) {
    $menu = [
        'home'         => ['Αρχική',     'dashboard.php'],
        'books'        => ['Βιβλία',     'librarian/books.php'],
        'reservations' => ['Κρατήσεις',  'librarian/reservations.php'],
        'loans'        => ['Δανεισμοί',  'librarian/loans.php'],
        'returns'      => ['Επιστροφές', 'librarian/returns.php'],
    ];
} else {
    $menu = [
        'home'         => ['Αρχική',    'dashboard.php'],
        'catalog'      => ['Κατάλογος', 'member/catalog.php'],
        'reservations' => ['Κρατήσεις', 'member/reservations.php'],
        'loans'        => ['Δανεισμοί', 'member/loans.php'],
        'history'      => ['Ιστορικό',  'member/history.php'],
    ];
}
?>
<nav class="navbar is-dark" aria-label="Κύρια πλοήγηση" data-base="<?= $base_path ?>" data-csrf="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
  <div class="navbar-brand">
    <a class="navbar-item" href="<?= $base_path ?>dashboard.php"><strong>Βιβλιοθήκη</strong></a>
    <button type="button" class="navbar-burger" aria-label="Μενού" aria-expanded="false" aria-controls="main-menu"><span></span><span></span><span></span><span></span></button>
  </div>
  <div id="main-menu" class="navbar-menu">
    <div class="navbar-start">
      <?php foreach ($menu as $key => $item): ?>
        <a class="navbar-item<?= $key === $active_page ? ' is-active' : '' ?>" href="<?= $base_path . $item[1] ?>"><?= $item[0] ?></a>
      <?php endforeach; ?>
    </div>
    <div class="navbar-end">
      <div class="navbar-item">
        <span class="mr-3"><?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?></span>
        <span class="tag <?= $is_librarian ? 'is-warning' : 'is-info' ?> mr-3"><?= $is_librarian ? 'Βιβλιοθηκονόμος' : 'Μέλος' ?></span>
        <button id="logout" class="button is-light">Έξοδος</button>
      </div>
    </div>
  </div>
</nav>
<script src="<?= $base_path ?>assets/js/navbar.js" defer></script>
