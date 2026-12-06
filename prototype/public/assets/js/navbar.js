'use strict';
/* Navbar του dashboard: μενού-hamburger στο κινητό και αποσύνδεση. */
const navbar = document.querySelector('nav[data-csrf]');
const burger = navbar.querySelector('.navbar-burger');

// Άνοιγμα/κλείσιμο του μενού στο κινητό
burger.addEventListener('click', () => {
  const active = burger.classList.toggle('is-active');
  document.getElementById('main-menu').classList.toggle('is-active', active);
  burger.setAttribute('aria-expanded', String(active));
});

// Αποσύνδεση: POST με CSRF token, μετά επιστροφή στη δημόσια σελίδα
document.getElementById('logout').addEventListener('click', async () => {
  try {
    const response = await fetch(navbar.dataset.base + 'api/logout.php', {
      method: 'POST',
      headers: { 'X-CSRF-Token': navbar.dataset.csrf },
      credentials: 'same-origin'
    });
    if (!response.ok && response.status !== 401) throw new Error('Η αποσύνδεση απέτυχε.');
    window.location.href = navbar.dataset.base + 'index.php';
  } catch (error) {
    alert(error.message);
  }
});
