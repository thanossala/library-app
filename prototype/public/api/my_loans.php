<?php
/**
 * my_loans.php – Οι δανεισμοί του συνδεδεμένου μέλους. GET, μόνο μέλη.
 * Χωρίς παράμετρο: ό,τι δεν έχει επιστραφεί. Με ?history=1: όλο το ιστορικό.
 */
require_once __DIR__ . '/../../app/loan_model.php';
require_once __DIR__ . '/../../app/auth.php';

require_method('GET');
require_role(ROLE_MEMBER);

$history = (isset($_GET['history']) && $_GET['history'] === '1');
try {
    send_json(200, ['ok' => true, 'data' => LoanModel::listForUser((int) $_SESSION['user_id'], $history)]);
} catch (PDOException $e) {
    send_db_error($e);
}
