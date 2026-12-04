<?php
// Model: αποκλειστικά πρόσβαση στα δεδομένα δανεισμών (πίνακας loans).
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/constants.php';

/**
 * Class LoanModel
 * Δανεισμοί βιβλίων. Αν το return_date είναι NULL, το βιβλίο δεν έχει επιστραφεί ακόμα.
 */
class LoanModel
{
    /**
     * Καταχωρίζει δανεισμό με βάση μια ενεργή κράτηση: δημιουργεί τον δανεισμό
     * (προθεσμία: σήμερα + LOAN_DAYS ημέρες) και αλλάζει την κράτηση σε 'fulfilled'.
     *
     * @return bool true αν καταχωρίστηκε
     */
    public static function createFromReservation(int $reservation_id): bool
    {
        $pdo = get_db_connection();
        $stmt = $pdo->prepare("SELECT book_id, user_id FROM reservations WHERE id = ? AND state_code = 'active'");
        $stmt->execute([$reservation_id]);
        $reservation = $stmt->fetch();
        if (!$reservation) {
            return false;
        }

        $today = date('Y-m-d');
        $due = date('Y-m-d', strtotime('+' . LOAN_DAYS . ' days'));
        $stmt = $pdo->prepare('INSERT INTO loans (book_id, user_id, reservation_id, loan_date, due_date) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$reservation['book_id'], $reservation['user_id'], $reservation_id, $today, $due]);

        // Η κράτηση έχει πλέον εκπληρωθεί
        $stmt = $pdo->prepare("UPDATE reservations SET state_code = 'fulfilled' WHERE id = ?");
        $stmt->execute([$reservation_id]);
        return true;
    }

    /**
     * Καταχωρίζει επιστροφή: βάζει τη σημερινή ημερομηνία στο return_date.
     * Από εκείνη τη στιγμή το βιβλίο εμφανίζεται ξανά ως διαθέσιμο.
     *
     * @return bool true αν ο δανεισμός ήταν ενεργός και έκλεισε
     */
    public static function returnBook(int $loan_id): bool
    {
        $stmt = get_db_connection()->prepare('UPDATE loans SET return_date = ? WHERE id = ? AND return_date IS NULL');
        $stmt->execute([date('Y-m-d'), $loan_id]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Δανεισμοί ενός μέλους.
     *
     * @param bool $history true: όλο το ιστορικό, false: μόνο όσα δεν έχουν επιστραφεί
     * @return array
     */
    public static function listForUser(int $user_id, bool $history): array
    {
        $sql = 'SELECT l.id, l.loan_date, l.due_date, l.return_date, b.title, b.author
                FROM loans l JOIN books b ON b.id = l.book_id
                WHERE l.user_id = ?';
        if (!$history) {
            $sql .= ' AND l.return_date IS NULL';
        }
        $sql .= ' ORDER BY l.id DESC';
        $stmt = get_db_connection()->prepare($sql);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    /**
     * Όλοι οι δανεισμοί που δεν έχουν επιστραφεί (για τον βιβλιοθηκονόμο).
     *
     * @return array
     */
    public static function listActive(): array
    {
        return get_db_connection()->query(
            'SELECT l.id, l.loan_date, l.due_date, b.title, b.author, u.username
             FROM loans l
             JOIN books b ON b.id = l.book_id
             JOIN users u ON u.id = l.user_id
             WHERE l.return_date IS NULL ORDER BY l.due_date'
        )->fetchAll();
    }
}
