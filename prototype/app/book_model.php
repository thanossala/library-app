<?php
// Model: αποκλειστικά πρόσβαση στα δεδομένα βιβλίων (πίνακας books).
require_once __DIR__ . '/database.php';

/**
 * Class BookModel
 * Κάθε εγγραφή του πίνακα books είναι ένα αντίτυπο. Η διαθεσιμότητα ΔΕΝ αποθηκεύεται:
 * υπολογίζεται από τους πίνακες loans και reservations, ώστε μια αλλαγή του βιβλιοθηκονόμου
 * (π.χ. επιστροφή) να φαίνεται αμέσως σε όλα τα μέλη.
 */
class BookModel
{
    /**
     * Λίστα βιβλίων με κατάσταση, με προαιρετική αναζήτηση.
     * status: 'loaned' (δανεισμένο) | 'reserved' (κρατημένο) | 'available' (διαθέσιμο).
     * mine: true αν η ενεργή κράτηση ανήκει στον χρήστη $user_id.
     *
     * @param string $search Όρος αναζήτησης σε τίτλο, συγγραφέα ή κατηγορία
     * @param int $user_id Ο συνδεδεμένος χρήστης
     * @return array
     */
    public static function search(string $search, int $user_id): array
    {
        $pdo = get_db_connection();
        $sql = "SELECT b.id, b.title, b.author, b.category, b.pub_year,
                  (SELECT COUNT(*) FROM loans l WHERE l.book_id = b.id AND l.return_date IS NULL) AS active_loans,
                  (SELECT r.user_id FROM reservations r WHERE r.book_id = b.id AND r.state_code = 'active' LIMIT 1) AS reserved_by
                FROM books b";
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE b.title LIKE :q1 OR b.author LIKE :q2 OR b.category LIKE :q3';
            $like = '%' . $search . '%';
            $params = ['q1' => $like, 'q2' => $like, 'q3' => $like];
        }
        $sql .= ' ORDER BY b.title';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $books = [];
        foreach ($stmt->fetchAll() as $row) {
            if ((int) $row['active_loans'] > 0) {
                $status = 'loaned';
            } elseif ($row['reserved_by'] !== null) {
                $status = 'reserved';
            } else {
                $status = 'available';
            }
            $books[] = [
                'id' => (int) $row['id'],
                'title' => $row['title'],
                'author' => $row['author'],
                'category' => $row['category'],
                'pub_year' => $row['pub_year'] === null ? null : (int) $row['pub_year'],
                'status' => $status,
                'mine' => ($status === 'reserved' && (int) $row['reserved_by'] === $user_id)
            ];
        }
        return $books;
    }

    /**
     * Κατάσταση ενός βιβλίου: 'available', 'reserved', 'loaned' ή null αν το βιβλίο δεν υπάρχει.
     *
     * @return string|null
     */
    public static function status(int $id): ?string
    {
        $pdo = get_db_connection();
        $stmt = $pdo->prepare('SELECT id FROM books WHERE id = :id');
        $stmt->execute(['id' => $id]);
        if (!$stmt->fetch()) return null;

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM loans WHERE book_id = :id AND return_date IS NULL');
        $stmt->execute(['id' => $id]);
        if ((int) $stmt->fetchColumn() > 0) return 'loaned';

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE book_id = :id AND state_code = 'active'");
        $stmt->execute(['id' => $id]);
        if ((int) $stmt->fetchColumn() > 0) return 'reserved';

        return 'available';
    }

    /**
     * Βρίσκει ένα βιβλίο με βάση το id.
     *
     * @return array|false
     */
    public static function find(int $id)
    {
        $stmt = get_db_connection()->prepare('SELECT id, title, author, category, pub_year FROM books WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Πόσα βιβλία έχει η βιβλιοθήκη.
     */
    public static function count(): int
    {
        return (int) get_db_connection()->query('SELECT COUNT(*) FROM books')->fetchColumn();
    }

    /**
     * Προσθέτει νέο βιβλίο. Τα κενά πεδία category/pub_year αποθηκεύονται ως NULL.
     *
     * @return int Το id του νέου βιβλίου
     */
    public static function create(string $title, string $author, string $category, string $pub_year): int
    {
        $pdo = get_db_connection();
        $stmt = $pdo->prepare('INSERT INTO books (title, author, category, pub_year) VALUES (?, ?, ?, ?)');
        $stmt->execute([$title, $author, ($category === '' ? null : $category), ($pub_year === '' ? null : (int) $pub_year)]);
        return (int) $pdo->lastInsertId();
    }

    /**
     * Αλλάζει τα στοιχεία ενός βιβλίου.
     */
    public static function update(int $id, string $title, string $author, string $category, string $pub_year): void
    {
        $stmt = get_db_connection()->prepare('UPDATE books SET title = ?, author = ?, category = ?, pub_year = ? WHERE id = ?');
        $stmt->execute([$title, $author, ($category === '' ? null : $category), ($pub_year === '' ? null : (int) $pub_year), $id]);
    }

    /**
     * Διαγράφει ένα βιβλίο.
     */
    public static function delete(int $id): void
    {
        $stmt = get_db_connection()->prepare('DELETE FROM books WHERE id = ?');
        $stmt->execute([$id]);
    }
}
