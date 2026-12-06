<?php
/**
 * my_reservations.php – Οι κρατήσεις του συνδεδεμένου μέλους. GET, μόνο μέλη.
 */
require_once __DIR__ . '/../../app/reservation_model.php';
require_once __DIR__ . '/../../app/auth.php';

require_method('GET');
require_role(ROLE_MEMBER);

try {
    send_json(200, ['ok' => true, 'data' => ReservationModel::listForUser((int) $_SESSION['user_id'])]);
} catch (PDOException $e) {
    send_db_error($e);
}
