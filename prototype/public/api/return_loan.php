<?php
/**
 * return_loan.php – Καταχώριση επιστροφής βιβλίου (μόνο βιβλιοθηκονόμοι).
 * POST JSON: loan_id. Απαντήσεις: 200 καταχωρίστηκε, 404 ο δανεισμός δεν είναι ενεργός, 422 μη έγκυρο id.
 */
require_once __DIR__ . '/../../app/loan_model.php';
require_once __DIR__ . '/../../app/auth.php';

require_method('POST');
require_role(ROLE_LIBRARIAN);
require_csrf();

$id = json_id(read_json_body(), 'loan_id');
if ($id === 0) {
    send_json(422, ['ok' => false, 'message' => 'Μη έγκυρος δανεισμός.']);
}

try {
    if (!LoanModel::returnBook($id)) {
        send_json(404, ['ok' => false, 'message' => 'Ο δανεισμός δεν βρέθηκε ή έχει ήδη επιστραφεί.']);
    }
    send_json(200, ['ok' => true, 'message' => 'Η επιστροφή καταχωρίστηκε. Το βιβλίο είναι ξανά διαθέσιμο.']);
} catch (PDOException $e) {
    send_db_error($e);
}
