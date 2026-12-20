<?php
include 'header.php';
include 'navigation.php';
include 'footer.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Daten aus dem Formular abrufen
    $checkin = htmlspecialchars($_POST['checkin-date']);
    $checkout = htmlspecialchars($_POST['checkout-date']);
    $breakfast = isset($_POST['breakfast']) ? "Ja" : "Nein";
    $parking = isset($_POST['parking']) ? "Ja" : "Nein";
    $pets = ($_POST['pets'] === "yes") ? "Ja" : "Nein";

    // Validierung der Daten
    if (strtotime($checkout) <= strtotime($checkin)) {
        echo "Das Abreisedatum muss nach dem Anreisedatum liegen.";
        exit;
    }

    // Reservierungsdaten speichern (optional)
    // (Hier später Datenbankeinbindung hinzufügen)

    // Bestätigungsnachricht ausgeben
    echo "<h3>Bestätigung Ihrer Reservierung</h3>";
    echo "<ul>
            <li><strong>Anreisedatum:</strong> $checkin</li>
            <li><strong>Abreisedatum:</strong> $checkout</li>
            <li><strong>Frühstück:</strong> $breakfast</li>
            <li><strong>Parkplatz:</strong> $parking</li>
            <li><strong>Haustiere:</strong> $pets</li>
          </ul>";
}
?>
