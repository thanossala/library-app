<?php
/**
 * logout.php – Αποσύνδεση: καταστρέφει το session.
 * POST με header X-CSRF-Token. Απαντήσεις: 200, 401 (δεν υπάρχει session), 403 (λάθος CSRF).
 */
require_once __DIR__ . '/../../app/auth.php';

require_method('POST');
require_user();
require_csrf();
destroy_session();
send_json(200, ['ok' => true]);
