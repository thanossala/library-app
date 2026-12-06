<?php
require_once __DIR__ . '/constants.php';

/**
 * Class Validator
 * Έλεγχος εγκυρότητας δεδομένων στον server (οι ίδιοι κανόνες ελέγχονται και στον browser με JavaScript,
 * αλλά ο έλεγχος του server είναι ο αξιόπιστος). Επιστρέφει πίνακα [πεδίο => μήνυμα]· κενός = όλα σωστά.
 */
class Validator
{
    /**
     * Έλεγχος των πεδίων εγγραφής χρήστη.
     *
     * @param array $d username, email, password, password2, role_id, code
     * @return array<string,string>
     */
    public static function registration(array $d): array
    {
        $errors = [];

        if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $d['username'])) {
            $errors['username'] = 'Το username έχει 3–30 χαρακτήρες: γράμματα, αριθμούς ή _.';
        }
        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL) || strlen($d['email']) > 190) {
            $errors['email'] = 'Γράψε ένα έγκυρο email.';
        }
        // Έως 72 bytes: όριο του bcrypt που χρησιμοποιεί το password_hash
        if (strlen($d['password']) < 8 || strlen($d['password']) > 72) {
            $errors['password'] = 'Ο κωδικός πρέπει να έχει 8–72 χαρακτήρες.';
        }
        if ($d['password'] !== $d['password2']) {
            $errors['password2'] = 'Οι δύο κωδικοί δεν ταιριάζουν.';
        }
        if (!isset(REGISTRATION_CODES[$d['role_id']])) {
            $errors['role_id'] = 'Διάλεξε ρόλο.';
        } elseif (!hash_equals(REGISTRATION_CODES[$d['role_id']], $d['code'])) {
            // Ο κωδικός πρέπει να ταιριάζει με τον ρόλο που επιλέχθηκε
            $errors['code'] = 'Ο ειδικός κωδικός δεν είναι σωστός για αυτόν τον ρόλο.';
        }
        return $errors;
    }

    /**
     * Έλεγχος των πεδίων βιβλίου.
     *
     * @param array $d title, author, category, pub_year (pub_year: '' ή ακέραιος σε string)
     * @return array<string,string>
     */
    public static function book(array $d): array
    {
        $errors = [];

        if ($d['title'] === '' || mb_strlen($d['title']) > 200) {
            $errors['title'] = 'Ο τίτλος είναι υποχρεωτικός (έως 200 χαρακτήρες).';
        }
        if ($d['author'] === '' || mb_strlen($d['author']) > 120) {
            $errors['author'] = 'Ο συγγραφέας είναι υποχρεωτικός (έως 120 χαρακτήρες).';
        }
        if (mb_strlen($d['category']) > 60) {
            $errors['category'] = 'Η κατηγορία έχει έως 60 χαρακτήρες.';
        }
        if ($d['pub_year'] !== '' && (!ctype_digit($d['pub_year']) || (int) $d['pub_year'] < 1000 || (int) $d['pub_year'] > (int) date('Y'))) {
            $errors['pub_year'] = 'Γράψε έγκυρο έτος, π.χ. 1999.';
        }
        return $errors;
    }
}
