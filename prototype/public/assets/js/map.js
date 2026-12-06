'use strict';
/* Χάρτης Leaflet με marker στη θέση της βιβλιοθήκης.
   Οι συντεταγμένες έρχονται από την PHP μέσω των data-attributes του #library-map. */
window.addEventListener('DOMContentLoaded', () => {
  const mapElement = document.getElementById('library-map');
  // Αν η Leaflet δεν φορτώθηκε (π.χ. χωρίς internet), εμφανίζουμε μήνυμα αντί για χάρτη
  if (typeof L === 'undefined') {
    mapElement.textContent = 'Ο χάρτης δεν είναι διαθέσιμος αυτή τη στιγμή.';
    return;
  }
  const lat = Number(mapElement.dataset.lat);
  const lng = Number(mapElement.dataset.lng);

  const map = L.map(mapElement).setView([lat, lng], 16);
  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
  }).addTo(map);

  // Το popup φτιάχνεται με textContent (όχι HTML από κείμενο)
  const popup = document.createElement('div');
  popup.textContent = mapElement.dataset.name;
  L.marker([lat, lng]).addTo(map).bindPopup(popup).openPopup();
});
