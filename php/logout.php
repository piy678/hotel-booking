<?php
session_start();
session_unset(); // Alle Session-Daten löschen
session_destroy(); // Die Session zerstören
header('Location: index.php'); // Zur Startseite weiterleiten
exit();
?>
