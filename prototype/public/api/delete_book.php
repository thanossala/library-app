<?php
/**
 * delete_book.php – Διαγραφή βιβλίου (μόνο βιβλιοθηκονόμοι).
 * POST JSON: book_id. Απαντήσεις: 200 διαγράφηκε, 404 δεν υπάρχει, 409 έχει κράτηση ή δανεισμό, 422 μη έγκυρο id.
 */
require_once __DIR__ . '/../../app/book_model.php';
require_once __DIR__ . '/../../app/auth.php';

require_method('POST');
require_role(ROLE_LIBRARIAN);
require_csrf();

$book_id = json_id(read_json_body(), 'book_id');
if ($book_id === 0) {
    send_json(422, ['ok' => false, 'message' => 'Μη έγκυρο βιβλίο.']);
}

try {
    $status = BookModel::status($book_id);
    if ($status === null) {
        send_json(404, ['ok' => false, 'message' => 'Το βιβλίο δεν υπάρχει.']);
    }
    // Δεν διαγράφουμε βιβλίο που είναι κρατημένο ή δανεισμένο
    if ($status !== 'available') {
        send_json(409, ['ok' => false, 'message' => 'Το βιβλίο έχει κράτηση ή δανεισμό και δεν μπορεί να διαγραφεί.']);
    }
    BookModel::delete($book_id);
    send_json(200, ['ok' => true, 'message' => 'Το βιβλίο διαγράφηκε.']);
} catch (PDOException $e) {
    send_db_error($e);
}
