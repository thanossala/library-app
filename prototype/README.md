# Δημοτική Βιβλιοθήκη – CN5006

Εφαρμογή PHP/MySQL με κοινό dashboard για **μέλη** και **βιβλιοθηκονόμους** (RBAC), mobile-first (Bulma),
JSON APIs με `fetch()` και χάρτη Leaflet.

## Εγκατάσταση (XAMPP)
1. Ξεκίνα **Apache** και **MySQL** από το XAMPP Control Panel.
2. Αντίγραψε τον φάκελο `prototype` στο `C:\xampp\htdocs\` και μετονόμασέ τον σε `library`.
3. Άνοιξε `http://localhost/phpmyadmin` → **Import** → διάλεξε `database/library.sql` → **Go**.
   Δημιουργείται η βάση `library_db` (6 πίνακες, 8 βιβλία).
4. Άνοιξε **http://localhost/library/public/** (ή απλώς `http://localhost/library/`).
5. Αν το MySQL σου δεν έχει τα προεπιλεγμένα στοιχεία XAMPP (`root`, κενός κωδικός), άλλαξέ τα στο `app/config.php`.

Χρειάζεται internet: τα Bulma και Leaflet φορτώνονται από CDN, όπως στα εργαστήρια του μαθήματος.

### Προαιρετικά: Virtual Host (όπως στο εργαστήριο Week 06)
Με `DocumentRoot "C:/xampp/htdocs/library/public"` ο φάκελος `app/` μένει εκτός web root.
Στο Apache 2.4 οι φάκελοι `app/`, `includes/` και `database/` προστατεύονται και με `.htaccess` (`Require all denied`).

## Εγγραφή χρηστών
Οι χρήστες δημιουργούνται από τη σελίδα **Εγγραφή**. Ειδικοί κωδικοί:

| Ρόλος | Κωδικός |
|---|---|
| Μέλος | `MEMB2026` |
| Βιβλιοθηκονόμος | `LIBR2026` |

## Δομή
```
app/        εσωτερικός κώδικας: config, database (PDO), auth (session, RBAC, CSRF), response (send_json),
            validator και models (user, book, reservation, loan)
includes/   κοινά τμήματα HTML: header, navbar, public_navbar, footer
public/     ό,τι ζητά ο browser: σελίδες PHP, api/*.php (JSON), assets/ (css, js, img)
database/   library.sql (export της βάσης)
```
