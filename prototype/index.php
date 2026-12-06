<?php
// Βοηθητικό αρχείο: αν ο φάκελος ανοιχτεί απευθείας (π.χ. http://localhost/library/),
// μεταφέρει στον φάκελο public/, που είναι το πραγματικό web root της εφαρμογής.
header('Location: public/');
exit;
