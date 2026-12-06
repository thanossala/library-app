<?php
// Κοινές συναρτήσεις για τα JSON APIs (DRY: γράφονται μία φορά).

/**
 * Στέλνει απάντηση JSON με συγκεκριμένο HTTP status και τερματίζει το script.
 *
 * @param int $status HTTP status code (200, 201, 401, 403, 422, 500...)
 * @param array $response Τα δεδομένα της απάντησης, π.χ. ['ok' => true, 'data' => [...]]
 */
function send_json(int $status, array $response): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Επιτρέπει μόνο συγκεκριμένη HTTP μέθοδο, αλλιώς απαντά 405.
 *
 * @param string $method 'GET' ή 'POST'
 */
function require_method(string $method): void {
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        send_json(405, ['ok' => false, 'message' => 'Χρειάζεται ' . $method . ' request.']);
    }
}

/**
 * Διαβάζει το σώμα του request ως JSON. Αν δεν είναι έγκυρο JSON, απαντά 400.
 *
 * @return array
 */
function read_json_body(): array {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) {
        send_json(400, ['ok' => false, 'message' => 'Μη έγκυρο JSON.']);
    }
    return $data;
}

/**
 * Παίρνει ένα πεδίο κειμένου από τα δεδομένα JSON (trim). Αν λείπει ή δεν είναι string, επιστρέφει ''.
 */
function json_text(array $data, string $key): string {
    if (isset($data[$key]) && is_string($data[$key])) {
        return trim($data[$key]);
    }
    return '';
}

/**
 * Παίρνει ένα πεδίο-ακέραιο (π.χ. id) από τα δεδομένα JSON. Αν δεν είναι θετικός ακέραιος, επιστρέφει 0.
 */
function json_id(array $data, string $key): int {
    if (isset($data[$key])) {
        $value = filter_var($data[$key], FILTER_VALIDATE_INT);
        if ($value !== false && $value > 0) {
            return $value;
        }
    }
    return 0;
}

/**
 * Καταγράφει ένα σφάλμα βάσης στο PHP error log και απαντά 500
 * (δεν αποκαλύπτουμε SQL ή credentials στον browser).
 */
function send_db_error(PDOException $e): void {
    error_log($e->getMessage());
    send_json(500, ['ok' => false, 'message' => 'Σφάλμα βάσης δεδομένων.']);
}
