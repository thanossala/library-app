<?php
/**
 * books.php – Κατάλογος βιβλίων με κατάσταση (διαθέσιμο / κρατημένο / δανεισμένο).
 * GET ?q=όρος αναζήτησης. Μπορεί να τον καλέσει κάθε συνδεδεμένος χρήστης.
 */
require_once __DIR__ . '/../../app/book_model.php';
require_once __DIR__ . '/../../app/auth.php';

require_method('GET');
require_user();

$search = (isset($_GET['q']) && is_string($_GET['q'])) ? trim($_GET['q']) : '';
try {
    send_json(200, ['ok' => true, 'data' => BookModel::search($search, (int) $_SESSION['user_id'])]);
} catch (PDOException $e) {
    send_db_error($e);
}
