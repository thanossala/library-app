<?php
// Model: αποκλειστικά πρόσβαση στα δεδομένα κρατήσεων (πίνακας reservations).
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/book_model.php';

/**
 * Class ReservationModel
 * Κρατήσεις βιβλίων. state_code: active, cancelled ή fulfilled (πίνακας reservation_states).
 */
class ReservationModel
{
    /**
     * Δημιουργεί κράτηση, μόνο αν το βιβλίο είναι διαθέσιμο.
     *
     * @return bool true αν η κράτηση έγινε, false αν το βιβλίο δεν είναι διαθέσιμο
     */
    public static function create(int $book_id, int $user_id): bool
    {
        if (BookModel::status($book_id) !== 'available') {
            return false;
        }
        $stmt = get_db_connection()->prepare("INSERT INTO reservations (book_id, user_id, state_code) VALUES (?, ?, 'active')");
        $stmt->execute([$book_id, $user_id]);
        return true;
    }

    /**
     * Ακυρώνει ενεργή κράτηση. Το user_id μπαίνει στο WHERE: κάθε μέλος ακυρώνει μόνο τις δικές του.
     *
     * @return bool true αν ακυρώθηκε
     */
    public static function cancel(int $id, int $user_id): bool
    {
        $stmt = get_db_connection()->prepare("UPDATE reservations SET state_code = 'cancelled' WHERE id = ? AND user_id = ? AND state_code = 'active'");
        $stmt->execute([$id, $user_id]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Οι κρατήσεις ενός μέλους (πιο πρόσφατες πρώτα).
     *
     * @return array
     */
    public static function listForUser(int $user_id): array
    {
        $stmt = get_db_connection()->prepare(
            'SELECT r.id, r.state_code, s.label AS state_label, r.created_at, b.title, b.author
             FROM reservations r
             JOIN books b ON b.id = r.book_id
             JOIN reservation_states s ON s.code = r.state_code
             WHERE r.user_id = ? ORDER BY r.id DESC'
        );
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    /**
     * Όλες οι κρατήσεις όλων των μελών (για τον βιβλιοθηκονόμο).
     *
     * @return array
     */
    public static function listAll(): array
    {
        return get_db_connection()->query(
            'SELECT r.id, r.state_code, s.label AS state_label, r.created_at, b.title, b.author, u.username
             FROM reservations r
             JOIN books b ON b.id = r.book_id
             JOIN users u ON u.id = r.user_id
             JOIN reservation_states s ON s.code = r.state_code
             ORDER BY r.id DESC'
        )->fetchAll();
    }
}
