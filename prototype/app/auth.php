<?php
require_once __DIR__ . '/constants.php';
require_once __DIR__ . '/response.php';

/**
 * Ξεκινά ή ανακτά το PHP session με αυστηρές ρυθμίσεις ασφαλείας.
 */
function start_app_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    // Απορρίπτει άγνωστα session IDs (μειώνει το session fixation)
    ini_set('session.use_strict_mode', '1');
    // Το session ID ταξιδεύει μόνο με cookie
    ini_set('session.use_only_cookies', '1');
    session_name('LIBRARYSESSID');
    session_set_cookie_params([
        'lifetime' => 0,                  // μέχρι να κλείσει ο browser
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,               // η JavaScript δεν διαβάζει το cookie (XSS)
        'samesite' => 'Lax'               // μειώνει τον κίνδυνο CSRF
    ]);
    session_start();
}

/**
 * Αποθηκεύει τον συνδεδεμένο χρήστη στο session (user_id, username, role_id).
 *
 * @param array $user Η εγγραφή του χρήστη από τη βάση
 */
function login_session(array $user): void {
    start_app_session();
    // Νέο session ID μετά το login (προστασία από session fixation)
    session_regenerate_id(true);
    $_SESSION = [];
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role_id'] = (int) $user['role_id'];
}

/**
 * Καταστρέφει πλήρως το session (δεδομένα στον server και cookie στον browser).
 */
function destroy_session(): void {
    start_app_session();
    $_SESSION = [];
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 3600, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    session_destroy();
}

/**
 * Απαιτεί συνδεδεμένο χρήστη.
 * - API (json = true): απαντά 401 JSON.
 * - Σελίδα (json = false): ανακατεύθυνση στη σελίδα σύνδεσης.
 *
 * @param bool $json true για API, false για HTML σελίδα
 * @param string $base_path '' ή '../' ανάλογα με τον φάκελο της σελίδας
 */
function require_user(bool $json = true, string $base_path = ''): void {
    start_app_session();
    if (isset($_SESSION['user_id'])) return;

    if ($json) {
        send_json(401, ['ok' => false, 'message' => 'Απαιτείται σύνδεση.']);
    }
    header('Cache-Control: no-store');
    header('Location: ' . $base_path . 'login.php');
    exit;
}

/**
 * RBAC: επιτρέπει πρόσβαση μόνο στον συγκεκριμένο ρόλο.
 * Αν ο χρήστης δεν είναι συνδεδεμένος → 401 / ανακατεύθυνση στη σύνδεση.
 * Αν έχει άλλο ρόλο → 403 και μήνυμα "Forbidden Action".
 *
 * @param int $role ROLE_MEMBER ή ROLE_LIBRARIAN
 * @param bool $json true για API, false για HTML σελίδα
 * @param string $base_path '' ή '../' (μόνο για σελίδες)
 */
function require_role(int $role, bool $json = true, string $base_path = ''): void {
    require_user($json, $base_path);
    if ($_SESSION['role_id'] === $role) return;

    if ($json) {
        send_json(403, ['ok' => false, 'message' => 'Forbidden Action']);
    }
    // HTML: δείχνουμε το μήνυμα μέσα στο κανονικό layout
    http_response_code(403);
    header('Cache-Control: no-store');
    $page_title = 'Forbidden Action';
    $active_page = '';
    $css_path = $base_path . 'assets/css/app.css';
    $js_files = [];
    require __DIR__ . '/../includes/header.php';
    require __DIR__ . '/../includes/navbar.php';
    echo '<main class="container py-5 px-3"><h1 class="title">Forbidden Action</h1>';
    echo '<p class="notification is-danger is-light">Δεν έχεις δικαίωμα πρόσβασης σε αυτή τη σελίδα.</p>';
    echo '<a class="button is-primary" href="' . $base_path . 'dashboard.php">Επιστροφή στην αρχική</a></main>';
    require __DIR__ . '/../includes/footer.php';
    exit;
}

/**
 * Δημιουργεί (ή επιστρέφει) το CSRF token του session.
 *
 * @return string 64 δεκαεξαδικοί χαρακτήρες
 */
function csrf_token(): string {
    start_app_session();
    if (!isset($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/**
 * Ελέγχει ότι το header X-CSRF-Token ταιριάζει με το token του session.
 * Καλείται σε κάθε API που αλλάζει δεδομένα (POST).
 */
function require_csrf(): void {
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals(csrf_token(), $token)) {
        send_json(403, ['ok' => false, 'message' => 'Μη έγκυρο CSRF token.']);
    }
}
