<?php
/**
 * reservations.php – Οι κρατήσεις όλων των μελών. GET, μόνο βιβλιοθηκονόμοι.
 */
require_once __DIR__ . '/../../app/reservation_model.php';
require_once __DIR__ . '/../../app/auth.php';

require_method('GET');
require_role(ROLE_LIBRARIAN);

try {
    send_json(200, ['ok' => true, 'data' => ReservationModel::listAll()]);
} catch (PDOException $e) {
    send_db_error($e);
}
