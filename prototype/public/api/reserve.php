<?php
/**
 * reserve.php – Κράτηση βιβλίου (μόνο μέλη).
 * POST JSON: book_id. Απαντήσεις: 201 έγινε, 404 δεν υπάρχει βιβλίο, 409 δεν είναι διαθέσιμο, 422 μη έγκυρο id.
 */
require_once __DIR__ . '/../../app/reservation_model.php';
require_once __DIR__ . '/../../app/auth.php';

require_method('POST');
require_role(ROLE_MEMBER);
require_csrf();

$book_id = json_id(read_json_body(), 'book_id');
if ($book_id === 0) {
    send_json(422, ['ok' => false, 'message' => 'Μη έγκυρο βιβλίο.']);
}

try {
    if (BookModel::status($book_id) === null) {
        send_json(404, ['ok' => false, 'message' => 'Το βιβλίο δεν υπάρχει.']);
    }
    if (!ReservationModel::create($book_id, (int) $_SESSION['user_id'])) {
        send_json(409, ['ok' => false, 'message' => 'Το βιβλίο δεν είναι διαθέσιμο για κράτηση.']);
    }
    send_json(201, ['ok' => true, 'message' => 'Η κράτηση έγινε.']);
} catch (PDOException $e) {
    send_db_error($e);
}
