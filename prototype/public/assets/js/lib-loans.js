'use strict';
/* Καταχώριση δανεισμών από τις ενεργές κρατήσεις (βιβλιοθηκονόμος). Βασίζεται στο app.js. */

/** Φέρνει τις κρατήσεις και κρατά μόνο τις ενεργές (αυτές που περιμένουν παραλαβή). */
async function loadPending() {
  try {
    const result = await api('reservations.php');
    const pending = result.data.filter((r) => r.state_code === 'active');
    renderList(pending, 'Δεν υπάρχουν ενεργές κρατήσεις.', buildPending);
  } catch (error) {
    showNotice(error.message, false);
  }
}

/** Φτιάχνει την κάρτα μιας ενεργής κράτησης με το κουμπί «Καταχώριση δανεισμού». */
function buildPending(r) {
  const card = el('article', 'box item-card');
  const info = el('div', 'item-info');
  info.appendChild(el('h2', 'title is-5 mb-1', r.title));
  info.appendChild(el('p', '', r.author));
  info.appendChild(el('p', 'has-text-grey', 'Μέλος: ' + r.username + ' · Κράτηση: ' + formatDate(r.created_at)));

  const actions = el('div', 'item-actions');
  const button = el('button', 'button is-primary', 'Καταχώριση δανεισμού');
  button.addEventListener('click', () => createLoan(r.id, button));
  actions.appendChild(button);
  card.append(info, actions);
  return card;
}

/** Καταχωρίζει τον δανεισμό και ανανεώνει τη λίστα. */
async function createLoan(reservationId, button) {
  button.disabled = true;
  try {
    const result = await api('create_loan.php', { body: { reservation_id: reservationId } });
    showNotice(result.message, true);
  } catch (error) {
    showNotice(error.message, false);
  }
  await loadPending();
}

loadPending();
startPolling(loadPending, 10000);
