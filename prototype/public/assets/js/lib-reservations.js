'use strict';
/* Κρατήσεις όλων των μελών (βιβλιοθηκονόμος): μόνο προβολή. Βασίζεται στο app.js. */

/** Φέρνει όλες τις κρατήσεις και τις εμφανίζει. */
async function loadReservations() {
  try {
    const result = await api('reservations.php');
    renderList(result.data, 'Δεν υπάρχουν κρατήσεις.', buildReservation);
  } catch (error) {
    showNotice(error.message, false);
  }
}

/** Φτιάχνει την κάρτα μιας κράτησης με το όνομα του μέλους. */
function buildReservation(r) {
  const card = el('article', 'box item-card');
  const info = el('div', 'item-info');
  info.appendChild(el('h2', 'title is-5 mb-1', r.title));
  info.appendChild(el('p', '', r.author));
  info.appendChild(el('p', 'has-text-grey', 'Μέλος: ' + r.username + ' · ' + formatDate(r.created_at)));

  const actions = el('div', 'item-actions');
  actions.appendChild(makeTag(r.state_label, r.state_code === 'active' ? 'is-warning is-light' : 'is-light'));
  card.append(info, actions);
  return card;
}

loadReservations();
startPolling(loadReservations, 10000);
