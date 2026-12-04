'use strict';
/* Οι κρατήσεις του μέλους και ακύρωση των ενεργών. Βασίζεται στο app.js. */

/** Φέρνει τις κρατήσεις του συνδεδεμένου μέλους και τις εμφανίζει. */
async function loadReservations() {
  try {
    const result = await api('my_reservations.php');
    renderList(result.data, 'Δεν έχεις κρατήσεις. Δες τον κατάλογο.', buildReservation);
  } catch (error) {
    showNotice(error.message, false);
  }
}

/** Φτιάχνει την κάρτα μιας κράτησης. Το κουμπί «Ακύρωση» υπάρχει μόνο στις ενεργές. */
function buildReservation(r) {
  const card = el('article', 'box item-card');
  const info = el('div', 'item-info');
  info.appendChild(el('h2', 'title is-5 mb-1', r.title));
  info.appendChild(el('p', '', r.author));
  info.appendChild(el('p', 'has-text-grey', 'Κράτηση: ' + formatDate(r.created_at)));

  const actions = el('div', 'item-actions');
  actions.appendChild(makeTag(r.state_label, r.state_code === 'active' ? 'is-warning is-light' : 'is-light'));
  if (r.state_code === 'active') {
    const button = el('button', 'button', 'Ακύρωση');
    button.addEventListener('click', () => cancelReservation(r.id, button));
    actions.appendChild(button);
  }
  card.append(info, actions);
  return card;
}

/** Ακυρώνει μια κράτηση και ανανεώνει τη λίστα. */
async function cancelReservation(id, button) {
  button.disabled = true;
  try {
    const result = await api('cancel_reservation.php', { body: { reservation_id: id } });
    showNotice(result.message, true);
  } catch (error) {
    showNotice(error.message, false);
  }
  await loadReservations();
}

loadReservations();
startPolling(loadReservations, 10000);
