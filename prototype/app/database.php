<?php
// Reusable function: δεν χρειάζεται global.

/**
 * Δημιουργεί και επιστρέφει σύνδεση PDO προς τη MySQL/MariaDB,
 * με τις ρυθμίσεις του config.php.
 *
 * @return PDO
 * @throws PDOException αν η σύνδεση αποτύχει (πιάνεται από το API που την καλεί)
 */
function get_db_connection(): PDO {
    // Οι ρυθμίσεις έρχονται από το config.php ως τοπική μεταβλητή (όχι global)
    $config = require __DIR__ . '/config.php';

    $dsn = 'mysql:host=' . $config['host'];
    $dsn .= ';dbname=' . $config['name'];
    $dsn .= ';charset=utf8mb4';

    $pdo = new PDO($dsn, $config['user'], $config['password']);
    // Τα σφάλματα SQL γίνονται exceptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Πραγματικά prepared statements της MySQL (προστασία από SQL injection)
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    // Τα αποτελέσματα επιστρέφονται ως associative arrays
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    return $pdo;
}
