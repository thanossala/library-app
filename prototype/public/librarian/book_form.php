<?php
/**
 * librarian/book_form.php – Φόρμα προσθήκης (χωρίς id) ή επεξεργασίας (?id=) βιβλίου.
 * Πρόσβαση μόνο για βιβλιοθηκονόμους. Η φόρμα στέλνεται με JavaScript στο api/save_book.php.
 */
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/book_model.php';
$base_path = '../';
require_role(ROLE_LIBRARIAN, false, $base_path);
header('Cache-Control: no-store');

// Αν υπάρχει id στη διεύθυνση, κάνουμε επεξεργασία: φέρνουμε το βιβλίο για να γεμίσουν τα πεδία
$id = (isset($_GET['id']) && ctype_digit($_GET['id'])) ? (int) $_GET['id'] : 0;
$book = ['title' => '', 'author' => '', 'category' => '', 'pub_year' => ''];
if ($id > 0) {
    try {
        $found = BookModel::find($id);
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $found = false;
    }
    if (!$found) {
        header('Location: books.php');
        exit;
    }
    $book = $found;
}

$page_title = ($id > 0 ? 'Επεξεργασία βιβλίου' : 'Νέο βιβλίο') . ' | ' . LIBRARY_NAME;
$active_page = 'books';
$css_path = '../assets/css/app.css';
$js_files = ['../assets/js/app.js', '../assets/js/book-form.js'];
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/navbar.php';
?>
<main class="container py-5 px-3">
  <h1 class="title"><?= $id > 0 ? 'Επεξεργασία βιβλίου' : 'Νέο βιβλίο' ?></h1>
  <section class="box">
    <form id="book-form" data-id="<?= $id ?>" novalidate>
      <div class="field">
        <label class="label" for="title">Τίτλος</label>
        <input class="input" id="title" name="title" maxlength="200" value="<?= htmlspecialchars((string) $book['title'], ENT_QUOTES, 'UTF-8') ?>" required>
        <p class="help is-danger" id="err-title"></p>
      </div>
      <div class="field">
        <label class="label" for="author">Συγγραφέας</label>
        <input class="input" id="author" name="author" maxlength="120" value="<?= htmlspecialchars((string) $book['author'], ENT_QUOTES, 'UTF-8') ?>" required>
        <p class="help is-danger" id="err-author"></p>
      </div>
      <div class="field">
        <label class="label" for="category">Κατηγορία (προαιρετικό)</label>
        <input class="input" id="category" name="category" maxlength="60" value="<?= htmlspecialchars((string) $book['category'], ENT_QUOTES, 'UTF-8') ?>">
        <p class="help is-danger" id="err-category"></p>
      </div>
      <div class="field">
        <label class="label" for="pub_year">Έτος έκδοσης (προαιρετικό)</label>
        <input class="input" id="pub_year" name="pub_year" inputmode="numeric" maxlength="4" value="<?= htmlspecialchars((string) $book['pub_year'], ENT_QUOTES, 'UTF-8') ?>">
        <p class="help is-danger" id="err-pub_year"></p>
      </div>
      <div class="buttons">
        <button class="button is-primary" type="submit" id="save-button">Αποθήκευση</button>
        <a class="button" href="books.php">Άκυρο</a>
      </div>
    </form>
    <p id="notice" class="notification is-hidden mt-4" role="status"></p>
  </section>
</main>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
