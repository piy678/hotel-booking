<?php
require 'dbaccess.php'; // Verbindet sich mit der Datenbank über db.php

// Testabfrage, um alle Benutzer aus der Tabelle 'users' abzurufen
try {
    $stmt = $pdo->query("SELECT * FROM users");
    while ($row = $stmt->fetch()) {
        echo "Benutzer: " . $row['username'] . " - E-Mail: " . $row['email'] . "<br>";
    }
} catch (PDOException $e) {
    echo "Fehler bei der Abfrage: " . $e->getMessage();
}
?>
