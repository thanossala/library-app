'use strict';
/* Εγγραφή και σύνδεση. Οι φόρμες ελέγχονται στον browser (εδώ) και ξανά στον server (PHP).
   Τα δεδομένα στέλνονται ως JSON με fetch(), όπως στα APIs του μαθήματος. */

/** Εμφανίζει το αποτέλεσμα σε ένα στοιχείο της σελίδας (πράσινο ή κόκκινο). */
function showResult(elementId, message, success) {
  const node = document.getElementById(elementId);
  node.textContent = message; // όχι innerHTML: αποφεύγουμε script injection
  node.classList.remove('is-hidden', 'is-success', 'is-danger');
  node.classList.add('is-light', success ? 'is-success' : 'is-danger');
}

/**
 * Στέλνει δεδομένα σε PHP API ως JSON και επιστρέφει την απάντηση.
 * Αν το HTTP status δεν είναι 200–299 ή το payload.ok είναι false, πετάει Error με τα σφάλματα πεδίων.
 */
async function postJson(path, data) {
  const response = await fetch(path, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data),
    cache: 'no-store',
    credentials: 'same-origin' // ο browser στέλνει/δέχεται το session cookie
  });
  const payload = await response.json();
  if (!response.ok || !payload.ok) {
    const error = new Error(payload.message || 'HTTP ' + response.status);
    error.errors = payload.errors || {};
    throw error;
  }
  return payload;
}

/**
 * Έλεγχος των πεδίων εγγραφής στον browser. Οι κανόνες είναι ίδιοι με της κλάσης Validator (PHP).
 * @returns {Object} [όνομα πεδίου => μήνυμα σφάλματος]. Κενό αντικείμενο = όλα σωστά.
 */
function validateRegistration(d) {
  const errors = {};
  if (!/^[A-Za-z0-9_]{3,30}$/.test(d.username)) {
    errors.username = 'Το username έχει 3–30 χαρακτήρες: γράμματα, αριθμούς ή _.';
  }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(d.email)) {
    errors.email = 'Γράψε ένα έγκυρο email.';
  }
  if (d.password.length < 8 || d.password.length > 72) {
    errors.password = 'Ο κωδικός πρέπει να έχει 8–72 χαρακτήρες.';
  }
  if (d.password2 !== d.password) {
    errors.password2 = 'Οι δύο κωδικοί δεν ταιριάζουν.';
  }
  if (d.role_id === '') {
    errors.role_id = 'Διάλεξε ρόλο.';
  }
  if (d.code.trim() === '') {
    errors.code = 'Γράψε τον ειδικό κωδικό εγγραφής.';
  }
  return errors;
}

/** Γράφει τα μηνύματα σφάλματος κάτω από τα πεδία της φόρμας εγγραφής (και καθαρίζει τα παλιά). */
function showFieldErrors(errors) {
  for (const name of ['username', 'email', 'password', 'password2', 'role_id', 'code']) {
    document.getElementById('err-' + name).textContent = errors[name] || '';
  }
}

const registerForm = document.getElementById('register-form');
if (registerForm) {
  registerForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    const button = document.getElementById('register-button');
    const data = Object.fromEntries(new FormData(registerForm));

    // 1. Έλεγχος στον browser: αν κάτι είναι λάθος, δεν στέλνουμε τίποτα στον server
    const errors = validateRegistration(data);
    showFieldErrors(errors);
    if (Object.keys(errors).length > 0) return;

    // 2. Αποστολή στον server (που ελέγχει ξανά)
    button.disabled = true;
    try {
      const result = await postJson('api/create_account.php', data);
      showResult('register-result', result.message, true);
      registerForm.reset();
    } catch (error) {
      showFieldErrors(error.errors || {});
      showResult('register-result', error.message, false);
    } finally {
      button.disabled = false;
    }
  });
}

const loginForm = document.getElementById('login-form');
if (loginForm) {
  loginForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    const data = Object.fromEntries(new FormData(loginForm));
    try {
      const result = await postJson('api/login.php', data);
      showResult('login-result', result.message, true);
      // Η PHP επιστρέφει τον προορισμό και η JavaScript μεταφέρει τον χρήστη εκεί
      window.location.assign(result.data.redirect);
    } catch (error) {
      showResult('login-result', error.message, false);
    }
  });
}
