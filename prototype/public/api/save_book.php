<?php
/**
 * save_book.php – Προσθήκη ή επεξεργασία βιβλίου (μόνο βιβλιοθηκονόμοι).
 * POST JSON: title, author, category, pub_year και προαιρετικά id (αν υπάρχει id → επεξεργασία).
 * Απαντήσεις: 201 προστέθηκε, 200 ενημερώθηκε, 404 δεν υπάρχει, 422 μη έγκυρα δεδομένα.
 */
require_once __DIR__ . '/../../app/book_model.php';
require_once __DIR__ . '/../../app/validator.php';
require_once __DIR__ . '/../../app/auth.php';

require_method('POST');
require_role(ROLE_LIBRARIAN);
require_csrf();

$data = read_json_body();
$id = json_id($data, 'id');
$pub_year = isset($data['pub_year']) ? trim((string) $data['pub_year']) : '';
$input = [
    'title' => json_text($data, 'title'),
    'author' => json_text($data, 'author'),
    'category' => json_text($data, 'category'),
    'pub_year' => $pub_year,
];

$errors = Validator::book($input);
if ($errors) {
    send_json(422, ['ok' => false, 'message' => 'Ελέγξτε τα πεδία της φόρμας.', 'errors' => $errors]);
}

try {
    if ($id > 0) {
        if (!BookModel::find($id)) {
            send_json(404, ['ok' => false, 'message' => 'Το βιβλίο δεν βρέθηκε.']);
        }
        BookModel::update($id, $input['title'], $input['author'], $input['category'], $input['pub_year']);
        send_json(200, ['ok' => true, 'message' => 'Το βιβλίο ενημερώθηκε.']);
    }
    $new_id = BookModel::create($input['title'], $input['author'], $input['category'], $input['pub_year']);
    send_json(201, ['ok' => true, 'message' => 'Το βιβλίο προστέθηκε.', 'data' => ['id' => $new_id]]);
} catch (PDOException $e) {
    send_db_error($e);
}
