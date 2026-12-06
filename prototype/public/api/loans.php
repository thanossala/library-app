<?php
/**
 * loans.php – Οι δανεισμοί που δεν έχουν επιστραφεί. GET, μόνο βιβλιοθηκονόμοι.
 */
require_once __DIR__ . '/../../app/loan_model.php';
require_once __DIR__ . '/../../app/auth.php';

require_method('GET');
require_role(ROLE_LIBRARIAN);

try {
    send_json(200, ['ok' => true, 'data' => LoanModel::listActive()]);
} catch (PDOException $e) {
    send_db_error($e);
}
