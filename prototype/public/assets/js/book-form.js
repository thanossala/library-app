'use strict';
/* Φόρμα προσθήκης/επεξεργασίας βιβλίου. Στέλνεται στο api/save_book.php. Βασίζεται στο app.js. */
const bookForm = document.getElementById('book-form');
const bookFields = ['title', 'author', 'category', 'pub_year'];

/** Γράφει τα μηνύματα σφάλματος κάτω από τα πεδία (και καθαρίζει τα παλιά). */
function showBookErrors(errors) {
  for (const name of bookFields) {
    document.getElementById('err-' + name).textContent = errors[name] || '';
  }
}

bookForm.addEventListener('submit', async (event) => {
  event.preventDefault();
  const button = document.getElementById('save-button');
  const data = Object.fromEntries(new FormData(bookForm));
  data.id = Number(bookForm.dataset.id); // 0 = νέο βιβλίο, αλλιώς επεξεργασία

  // Έλεγχος στον browser (ο server ελέγχει ξανά)
  const errors = {};
  if (data.title.trim() === '') errors.title = 'Ο τίτλος είναι υποχρεωτικός.';
  if (data.author.trim() === '') errors.author = 'Ο συγγραφέας είναι υποχρεωτικός.';
  if (data.pub_year.trim() !== '' && !/^\d{4}$/.test(data.pub_year.trim())) errors.pub_year = 'Γράψε έγκυρο έτος, π.χ. 1999.';
  showBookErrors(errors);
  if (Object.keys(errors).length > 0) return;

  button.disabled = true;
  try {
    const result = await api('save_book.php', { body: data });
    showNotice(result.message, true);
    window.setTimeout(() => { window.location.href = 'books.php'; }, 800);
  } catch (error) {
    showBookErrors(error.errors || {});
    showNotice(error.message, false);
    button.disabled = false;
  }
});
