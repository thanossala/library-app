<?php
// Κοινό <head> όλων των σελίδων. Η κάθε σελίδα ορίζει πριν το require:
//   $page_title (string)      τίτλος σελίδας
//   $css_path   (string)      διαδρομή προς το δικό μας CSS
//   $js_files   (array)       διαδρομές προς τα JavaScript της σελίδας (φορτώνονται με τη σειρά)
//   $use_leaflet (bool)       true αν η σελίδα χρειάζεται χάρτη Leaflet
?>
<!doctype html>
<html lang="el">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($page_title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
  <?php if (!empty($use_leaflet)): ?>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin="" defer></script>
  <?php endif; ?>
  <?php
  if (!empty($css_path)) {
    echo '<link rel="stylesheet" href="' . htmlspecialchars($css_path, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '">';
  }
  foreach (($js_files ?? []) as $js) {
    echo '<script src="' . htmlspecialchars($js, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '" defer></script>';
  }
  ?>
</head>

<body>
