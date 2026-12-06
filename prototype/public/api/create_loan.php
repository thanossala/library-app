<?php
/**
 * create_loan.php – Καταχώριση δανεισμού από ενεργή κράτηση (μόνο βιβλιοθηκονόμοι).
 * POST JSON: reservation_id. Απαντήσεις: 201 καταχωρίστηκε, 404 δεν υπάρχει ενεργή κράτηση, 422 μη έγκυρο id.
 */
require_once __DIR__ . '/../../app/loan_model.php';
require_once __DIR__ . '/../../app/auth.php';

require_method('POST');
require_role(ROLE_LIBRARIAN);
require_csrf();

$id = json_id(read_json_body(), 'reservation_id');
if ($id === 0) {
    send_json(422, ['ok' => false, 'message' => 'Μη έγκυρη κράτηση.']);
}

try {
    if (!LoanModel::createFromReservation($id)) {
        send_json(404, ['ok' => false, 'message' => 'Δεν υπάρχει ενεργή κράτηση με αυτό το id.']);
    }
    send_json(201, ['ok' => true, 'message' => 'Ο δανεισμός καταχωρίστηκε. Προθεσμία επιστροφής: ' . LOAN_DAYS . ' ημέρες.']);
} catch (PDOException $e) {
    send_db_error($e);
}
