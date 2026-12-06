'use strict';
/* Καταχώριση επιστροφών (βιβλιοθηκονόμος). Βασίζεται στο app.js. */
const today = new Date().toISOString().slice(0, 10);

/** Φέρνει τους δανεισμούς που δεν έχουν επιστραφεί και τους εμφανίζει. */
async function loadLoans() {
  try {
    const result = await api('loans.php');
    renderList(result.data, 'Δεν υπάρχουν βιβλία σε δανεισμό.', buildLoan);
  } catch (error) {
    showNotice(error.message, false);
  }
}

/** Φτιάχνει την κάρτα ενός δανεισμού με το κουμπί «Καταχώριση επιστροφής». */
function buildLoan(loan) {
  const card = el('article', 'box item-card');
  const info = el('div', 'item-info');
  info.appendChild(el('h2', 'title is-5 mb-1', loan.title));
  info.appendChild(el('p', '', loan.author));
  info.appendChild(el('p', 'has-text-grey', 'Μέλος: ' + loan.username + ' · Επιστροφή έως: ' + formatDate(loan.due_date)));

  const actions = el('div', 'item-actions');
  if (loan.due_date < today) {
    actions.appendChild(makeTag('Καθυστέρηση', 'is-danger is-light'));
  }
  const button = el('button', 'button is-primary', 'Καταχώριση επιστροφής');
  button.addEventListener('click', () => returnLoan(loan.id, button));
  actions.appendChild(button);
  card.append(info, actions);
  return card;
}

/** Καταχωρίζει την επιστροφή. Από εκείνη τη στιγμή το βιβλίο είναι διαθέσιμο στον κατάλογο των μελών. */
async function returnLoan(loanId, button) {
  button.disabled = true;
  try {
    const result = await api('return_loan.php', { body: { loan_id: loanId } });
    showNotice(result.message, true);
  } catch (error) {
    showNotice(error.message, false);
  }
  await loadLoans();
}

loadLoans();
startPolling(loadLoans, 10000);
