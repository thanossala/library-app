<?php
/**
 * create_account.php – Εγγραφή χρήστη (μέλος ή βιβλιοθηκονόμος).
 * POST JSON: username, email, password, password2, role_id, code
 * Απαντήσεις: 201 επιτυχία, 409 υπάρχει ήδη email/username, 422 μη έγκυρα δεδομένα, 500 σφάλμα βάσης.
 */
require_once __DIR__ . '/../../app/user_model.php';
require_once __DIR__ . '/../../app/validator.php';
require_once __DIR__ . '/../../app/response.php';
require_once __DIR__ . '/../../app/constants.php';

require_method('POST');
$data = read_json_body();

// Παίρνουμε και καθαρίζουμε τα πεδία (το email σε πεζά για να μην υπάρχουν διπλές εγγραφές)
$input = [
    'username'  => json_text($data, 'username'),
    'email'     => strtolower(json_text($data, 'email')),
    'password'  => isset($data['password']) && is_string($data['password']) ? $data['password'] : '',
    'password2' => isset($data['password2']) && is_string($data['password2']) ? $data['password2'] : '',
    'role_id'   => json_id($data, 'role_id'),
    'code'      => json_text($data, 'code'),
];

// Έλεγχος στον server (ο έλεγχος της JavaScript δεν αρκεί)
$errors = Validator::registration($input);
if ($errors) {
    send_json(422, ['ok' => false, 'message' => 'Ελέγξτε τα πεδία της φόρμας.', 'errors' => $errors]);
}

try {
    // Υπάρχει ήδη το email ή το username;
    $exists = UserModel::exists($input['email'], $input['username']);
    if ($exists['email'] || $exists['username']) {
        $errors = [];
        if ($exists['email']) $errors['email'] = 'Υπάρχει ήδη λογαριασμός με αυτό το email.';
        if ($exists['username']) $errors['username'] = 'Αυτό το username χρησιμοποιείται ήδη.';
        send_json(409, ['ok' => false, 'message' => 'Ο λογαριασμός υπάρχει ήδη.', 'errors' => $errors]);
    }

    // Αποθηκεύουμε μόνο hash, ποτέ το πραγματικό password
    $hash = password_hash($input['password'], PASSWORD_DEFAULT);
    $id = UserModel::create($input['username'], $input['email'], $hash, $input['role_id']);
    send_json(201, ['ok' => true, 'message' => 'Η εγγραφή ολοκληρώθηκε. Μπορείς να συνδεθείς.', 'data' => ['id' => $id]]);
} catch (PDOException $e) {
    send_db_error($e);
}
