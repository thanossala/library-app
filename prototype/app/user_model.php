<?php
// Model: αποκλειστικά πρόσβαση στα δεδομένα χρηστών (πίνακας users).
require_once __DIR__ . '/database.php';

/**
 * Class UserModel
 * Ερωτήματα SQL για τους χρήστες. Δεν περιέχει HTML ούτε JSON.
 */
class UserModel
{
    /**
     * Βρίσκει χρήστη με βάση το email (για τη σύνδεση).
     *
     * @param string $email
     * @return array|false id, username, email, password_hash, role_id ή false αν δεν υπάρχει
     */
    public static function findByEmail(string $email)
    {
        $pdo = get_db_connection();
        $stmt = $pdo->prepare('SELECT id, username, email, password_hash, role_id FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    /**
     * Υπάρχει ήδη χρήστης με αυτό το email ή username;
     *
     * @return array ['email' => bool, 'username' => bool]
     */
    public static function exists(string $email, string $username): array
    {
        $pdo = get_db_connection();
        $stmt = $pdo->prepare('SELECT email, username FROM users WHERE email = :email OR username = :username');
        $stmt->execute(['email' => $email, 'username' => $username]);
        $result = ['email' => false, 'username' => false];
        foreach ($stmt->fetchAll() as $row) {
            if ($row['email'] === $email) $result['email'] = true;
            if (strtolower($row['username']) === strtolower($username)) $result['username'] = true;
        }
        return $result;
    }

    /**
     * Καταχωρίζει νέο χρήστη. Δέχεται ΜΟΝΟ hash, ποτέ το πραγματικό password.
     *
     * @return int Το id του νέου χρήστη
     */
    public static function create(string $username, string $email, string $password_hash, int $role_id): int
    {
        $pdo = get_db_connection();
        $stmt = $pdo->prepare('INSERT INTO users (username, email, password_hash, role_id) VALUES (:username, :email, :password_hash, :role_id)');
        $stmt->execute([
            'username' => $username,
            'email' => $email,
            'password_hash' => $password_hash,
            'role_id' => $role_id
        ]);
        return (int) $pdo->lastInsertId();
    }
}
