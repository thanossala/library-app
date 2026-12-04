'use strict';
/* Διαχείριση βιβλίων (βιβλιοθηκονόμος): λίστα, επεξεργασία, διαγραφή. Βασίζεται στο app.js. */
const searchForm = document.getElementById('search-form');
const searchInput = document.getElementById('search');

/** Φέρνει τα βιβλία από το API και τα εμφανίζει. */
async function loadBooks() {
  try {
    const result = await api('books.php?q=' + encodeURIComponent(searchInput.value.trim()));
    renderList(result.data, 'Δεν βρέθηκαν βιβλία.', buildBook);
  } catch (error) {
    showNotice(error.message, false);
  }
}

/** Φτιάχνει την κάρτα ενός βιβλίου με κατάσταση και κουμπιά Επεξεργασία / Διαγραφή. */
function buildBook(book) {
  const card = el('article', 'box item-card');
  const info = el('div', 'item-info');
  info.appendChild(el('h2', 'title is-5 mb-1', book.title));
  info.appendChild(el('p', '', book.author));
  info.appendChild(el('p', 'has-text-grey', [book.category, book.pub_year].filter(Boolean).join(' · ')));

  const actions = el('div', 'item-actions');
  const status = BOOK_STATUS[book.status];
  actions.appendChild(makeTag(status[0], status[1]));

  const edit = el('a', 'button', 'Επεξεργασία');
  edit.href = 'book_form.php?id=' + book.id;
  actions.appendChild(edit);

  const remove = el('button', 'button is-danger is-light', 'Διαγραφή');
  remove.addEventListener('click', () => deleteBook(book, remove));
  actions.appendChild(remove);

  card.append(info, actions);
  return card;
}

/** Διαγράφει ένα βιβλίο (μετά από επιβεβαίωση) και ανανεώνει τη λίστα. */
async function deleteBook(book, button) {
  if (!confirm('Να διαγραφεί το βιβλίο «' + book.title + '»;')) return;
  button.disabled = true;
  try {
    const result = await api('delete_book.php', { body: { book_id: book.id } });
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
