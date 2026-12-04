'use strict';
/* Οι δανεισμοί του μέλους. Η ίδια σελίδα JavaScript εξυπηρετεί δύο σελίδες:
   «Δανεισμοί μου» (data-history="0": ό,τι δεν έχει επιστραφεί) και «Ιστορικό» (data-history="1": όλα). */
const showHistory = document.getElementById('list').dataset.history === '1';
const today = new Date().toISOString().slice(0, 10);

/** Φέρνει τους δανεισμούς από το API και τους εμφανίζει. */
async function loadLoans() {
  try {
    const result = await api('my_loans.php' + (showHistory ? '?history=1' : ''));
    renderList(result.data, showHistory ? 'Δεν έχεις δανειστεί βιβλία ακόμα.' : 'Δεν έχεις βιβλία σε δανεισμό αυτή τη στιγμή.', buildLoan);
  } catch (error) {
    showNotice(error.message, false);
  }
}

/** Φτιάχνει την κάρτα ενός δανεισμού, με ημερομηνίες και κατάσταση. */
function buildLoan(loan) {
  const card = el('article', 'box item-card');
  const info = el('div', 'item-info');
  info.appendChild(el('h2', 'title is-5 mb-1', loan.title));
  info.appendChild(el('p', '', loan.author));
  info.appendChild(el('p', 'has-text-grey', 'Δανεισμός: ' + formatDate(loan.loan_date)));
  info.appendChild(el('p', '', 'Επιστροφή έως: ' + formatDate(loan.due_date)));

  const actions = el('div', 'item-actions');
  if (loan.return_date) {
    actions.appendChild(makeTag('Επεστράφη ' + formatDate(loan.return_date), 'is-success is-light'));
  } else if (loan.due_date < today) {
    actions.appendChild(makeTag('Καθυστέρηση', 'is-danger is-light'));
  } else {
    actions.appendChild(makeTag(showHistory ? 'Σε δανεισμό' : 'Εντός προθεσμίας', showHistory ? 'is-warning is-light' : 'is-success is-light'));
  }
  card.append(info, actions);
  return card;
}

loadLoans();
startPolling(loadLoans, 10000);
