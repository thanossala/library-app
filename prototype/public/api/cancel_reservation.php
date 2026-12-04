<?php
/**
 * cancel_reservation.php – Ακύρωση δικής του κράτησης (μόνο μέλη).
 * POST JSON: reservation_id. Απαντήσεις: 200 ακυρώθηκε, 404 δεν ακυρώνεται, 422 μη έγκυρο id.
 */
require_once __DIR__ . '/../../app/reservation_model.php';
require_once __DIR__ . '/../../app/auth.php';

require_method('POST');
require_role(ROLE_MEMBER);
require_csrf();

$id = json_id(read_json_body(), 'reservation_id');
if ($id === 0) {
    send_json(422, ['ok' => false, 'message' => 'Μη έγκυρη κράτηση.']);
}

try {
    // Το user_id του session μπαίνει στο SQL: δεν ακυρώνεται κράτηση άλλου μέλους
    if (!ReservationModel::cancel($id, (int) $_SESSION['user_id'])) {
        send_json(404, ['ok' => false, 'message' => 'Η κράτηση δεν βρέθηκε ή δεν είναι ενεργή.']);
    }
    send_json(200, ['ok' => true, 'message' => 'Η κράτηση ακυρώθηκε.']);
} catch (PDOException $e) {
    send_db_error($e);
}
