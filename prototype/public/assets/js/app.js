'use strict';
/* Κοινές συναρτήσεις των σελίδων του dashboard (φορτώνεται πριν από το JavaScript κάθε σελίδας).
   Δεν περιέχει SQL: μιλά μόνο με τα JSON APIs μέσω fetch(). */

// Το navbar μεταφέρει τη διαδρομή προς τον κύριο φάκελο και το CSRF token με data-attributes.
const nav = document.querySelector('nav[data-csrf]');
const BASE = nav ? nav.dataset.base : '';
const CSRF = nav ? nav.dataset.csrf : '';

// Κατάσταση βιβλίου: [κείμενο, κλάση Bulma]
const BOOK_STATUS = {
  available: ['Διαθέσιμο', 'is-success is-light'],
  reserved: ['Κρατημένο', 'is-warning is-light'],
  loaned: ['Δανεισμένο', 'is-danger is-light']
};

/**
 * Καλεί ένα API της εφαρμογής.
 * Χωρίς options.body κάνει GET. Με options.body κάνει POST με JSON και header X-CSRF-Token.
 * Σε σφάλμα (HTTP status εκτός 200–299 ή ok:false) πετάει Error με το μήνυμα του server.
 * Αν η συνεδρία έχει λήξει (401) μεταφέρει τον χρήστη στη σύνδεση.
 *
 * @param {string} path π.χ. 'books.php?q=1984'
 * @param {{body?: object}} options
 * @returns {Promise<object>} το JSON της απάντησης
 */
async function api(path, options = {}) {
  const init = { cache: 'no-store', credentials: 'same-origin', headers: {} };
  if (options.body !== undefined) {
    init.method = 'POST';
    init.headers['Content-Type'] = 'application/json';
    init.headers['X-CSRF-Token'] = CSRF;
    init.body = JSON.stringify(options.body);
  }
  const response = await fetch(BASE + 'api/' + path, init);
  let payload;
  try {
    payload = await response.json();
  } catch (e) {
    throw new Error('HTTP ' + response.status);
  }
  if (response.status === 401) {
    window.location.href = BASE + 'login.php';
  }
  // response.ok: HTTP status 200–299. payload.ok: πεδίο που ορίζει το δικό μας API.
  if (!response.ok || !payload.ok) {
    const error = new Error(payload.message || 'HTTP ' + response.status);
    error.errors = payload.errors || {};
    throw error;
  }
  return payload;
}

/**
 * Δημιουργεί στοιχείο HTML. Το κείμενο μπαίνει με textContent (όχι innerHTML), ώστε
 * περιεχόμενο από τη βάση να μην μπορεί να εκτελεστεί ως κώδικας (XSS).
 */
function el(tag, className, text) {
  const node = document.createElement(tag);
  if (className) node.className = className;
  if (text !== undefined && text !== null) node.textContent = text;
  return node;
}

/** Εμφανίζει μήνυμα επιτυχίας (πράσινο) ή σφάλματος (κόκκινο) στο στοιχείο #notice. */
function showNotice(message, success) {
  const notice = document.getElementById('notice');
  notice.textContent = message;
  notice.className = 'notification is-light ' + (success ? 'is-success' : 'is-danger');
}

/** Μετατρέπει ημερομηνία 2026-12-31 (ή 2026-12-31 10:00:00) σε 31/12/2026. */
function formatDate(value) {
  if (!value) return '-';
  const parts = String(value).slice(0, 10).split('-');
  return parts[2] + '/' + parts[1] + '/' + parts[0];
}

/** Φτιάχνει μια ετικέτα (tag) του Bulma. */
function makeTag(text, classes) {
  return el('span', 'tag is-medium ' + classes, text);
}

/**
 * Γεμίζει το #list με στοιχεία. Αν δεν υπάρχουν, δείχνει το μήνυμα emptyText στο #empty.
 *
 * @param {Array} items τα δεδομένα από το API
 * @param {string} emptyText μήνυμα όταν η λίστα είναι κενή
 * @param {function(object): HTMLElement} buildItem συνάρτηση που φτιάχνει το HTML ενός στοιχείου
 */
function renderList(items, emptyText, buildItem) {
  const list = document.getElementById('list');
  const empty = document.getElementById('empty');
  list.replaceChildren();
  for (const item of items) {
    list.appendChild(buildItem(item));
  }
  empty.textContent = items.length ? '' : emptyText;
  empty.classList.toggle('is-hidden', items.length > 0);
}

/**
 * Συγχρονισμός με τη βάση: ξανακαλεί τη loadFunction κάθε ms χιλιοστά του δευτερολέπτου,
 * μόνο όταν η καρτέλα είναι ορατή. Έτσι οι αλλαγές άλλων χρηστών (π.χ. μιας επιστροφής
 * από τον βιβλιοθηκονόμο) εμφανίζονται χωρίς ανανέωση της σελίδας.
 */
function startPolling(loadFunction, ms) {
  setInterval(() => {
    if (!document.hidden) loadFunction();
  }, ms);
}
