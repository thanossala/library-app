<?php
// Σταθερές της εφαρμογής (ρόλοι, κωδικοί εγγραφής, στοιχεία βιβλιοθήκης).

// Ρόλοι: ίδια νούμερα με τον πίνακα roles
const ROLE_MEMBER = 1;
const ROLE_LIBRARIAN = 2;

// Ειδικοί κωδικοί εγγραφής ανά ρόλο (για λόγους ασφαλείας από τη Διεύθυνση)
const REGISTRATION_CODES = [
    ROLE_MEMBER => 'MEMB2026',
    ROLE_LIBRARIAN => 'LIBR2026',
];

// Διάρκεια δανεισμού σε ημέρες
const LOAN_DAYS = 14;

// Στοιχεία βιβλιοθήκης για τη δημόσια σελίδα και τον χάρτη
const LIBRARY_NAME = 'Δημοτική Βιβλιοθήκη Αθηνών';
const LIBRARY_ADDRESS = 'Πλατεία Συντάγματος, Αθήνα';
const LIBRARY_PHONE = '210 000 0000';
const LIBRARY_EMAIL = 'info@vivliothiki.example';
const LIBRARY_LAT = 37.9755;
const LIBRARY_LNG = 23.7348;

date_default_timezone_set('Europe/Athens');
