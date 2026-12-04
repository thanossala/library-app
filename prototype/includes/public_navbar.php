<?php // Navbar των δημόσιων σελίδων. $base_path είναι '' (οι δημόσιες σελίδες είναι στον κύριο φάκελο). ?>
<nav class="navbar is-dark" aria-label="Κύρια πλοήγηση">
  <div class="navbar-brand">
    <a class="navbar-item" href="<?= $base_path ?>index.php"><strong>Βιβλιοθήκη</strong></a>
    <a class="navbar-item" href="<?= $base_path ?>login.php">Σύνδεση</a>
    <a class="navbar-item" href="<?= $base_path ?>register.php">Εγγραφή</a>
  </div>
</nav>
