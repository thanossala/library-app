<?php
/**
 * login.php – Σύνδεση με email και password.
 * POST JSON: email, password
 * Απαντήσεις: 200 επιτυχία (με redirect), 401 λάθος στοιχεία, 422 κενά/μη έγκυρα πεδία.
 */
require_once __DIR__ . '/../../app/user_model.php';
require_once __DIR__ . '/../../app/response.php';
require_once __DIR__ . '/../../app/auth.php';

require_method('POST');
$data = read_json_body();
$email = strtolower(json_text($data, 'email'));
$password = isset($data['password']) && is_string($data['password']) ? $data['password'] : '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    send_json(422, ['ok' => false, 'message' => 'Συμπληρώστε έγκυρο email και password.']);
}

try {
    $user = UserModel::findByEmail($email);
    // Ίδιο μήνυμα για λάθος email ή λάθος κωδικό (δεν αποκαλύπτουμε ποιο από τα δύο ισχύει)
    if (!$user || !password_verify($password, $user['password_hash'])) {
        send_json(401, ['ok' => false, 'message' => 'Λανθασμένο email ή password.']);
    }
    // Δημιουργία session με user_id, username, role_id
    login_session($user);
    send_json(200, [
        'ok' => true,
        'message' => 'Επιτυχής σύνδεση.',
        'data' => ['username' => $user['username'], 'redirect' => 'dashboard.php']
    ]);
} catch (PDOException $e) {
    send_db_error($e);
}
