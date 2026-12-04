'use strict';
/* Κατάλογος βιβλίων (μέλη): αναζήτηση, κατάσταση, κράτηση. Βασίζεται στο app.js. */
const searchForm = document.getElementById('search-form');
const searchInput = document.getElementById('search');

/** Φέρνει τα βιβλία από το API (με τον όρο αναζήτησης) και τα εμφανίζει. */
async function loadBooks() {
  try {
    const result = await api('books.php?q=' + encodeURIComponent(searchInput.value.trim()));
    renderList(result.data, 'Δεν βρέθηκαν βιβλία.', buildBook);
  } catch (error) {
    showNotice(error.message, false);
  }
}

/** Φτιάχνει την κάρτα ενός βιβλίου. Το κουμπί «Κράτηση» υπάρχει μόνο αν το βιβλίο είναι διαθέσιμο. */
function buildBook(book) {
  const card = el('article', 'box item-card');

  const info = el('div', 'item-info');
  info.appendChild(el('h2', 'title is-5 mb-1', book.title));
  info.appendChild(el('p', '', book.author));
  const details = [book.category, book.pub_year].filter(Boolean).join(' · ');
  info.appendChild(el('p', 'has-text-grey', details));

  const actions = el('div', 'item-actions');
  const status = BOOK_STATUS[book.status];
  actions.appendChild(makeTag(book.mine ? 'Κρατημένο από εσένα' : status[0], status[1]));
  if (book.status === 'available') {
    const button = el('button', 'button is-primary', 'Κράτηση');
    button.addEventListener('click', () => reserve(book.id, button));
    actions.appendChild(button);
  }
  card.append(info, actions);
  return card;
}

/** Στέλνει την κράτηση στον server και ανανεώνει τη λίστα. */
async function reserve(bookId, button) {
  button.disabled = true;
  try {
    const result = await api('reserve.php', { body: { book_id: bookId } });
    showNotice(result.message, true);
  } catch (error) {
    showNotice(error.message, false);
  }
  await loadBooks();
}

searchForm.addEventListener('submit', (event) => {
  event.preventDefault();
  loadBooks();
});

loadBooks();
startPolling(loadBooks, 10000);
