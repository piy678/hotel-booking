<?php
require 'dbaccess.php'; // Verbindung zur Datenbank herstellen
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sicherstellen, dass alle Felder existieren
    $anrede = isset($_POST['anrede']) ? trim($_POST['anrede']) : null;
    $name = isset($_POST['name']) ? trim($_POST['name']) : null;
    $nachname = isset($_POST['nachname']) ? trim($_POST['nachname']) : null;
    $benutzername = isset($_POST['benutzername']) ? trim($_POST['benutzername']) : null;
    $email = isset($_POST['email']) ? trim($_POST['email']) : null;
    $password = isset($_POST['password']) ? $_POST['password'] : null;
    $password_confirm = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : null;

    // Validierungen
    if (!$anrede || !$name || !$nachname || !$benutzername || !$email || !$password || !$password_confirm) {
        die("Bitte alle Felder ausfüllen.");
    }

    if ($password !== $password_confirm) {
        die("Die Passwörter stimmen nicht überein.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Ungültige E-Mail-Adresse.");
    }

    if (strlen($password) < 8) {
        die("Das Passwort muss mindestens 8 Zeichen lang sein.");
    }

    try {
        // Überprüfen, ob Benutzername oder E-Mail bereits existieren
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$benutzername, $email]);
        if ($stmt->rowCount() > 0) {
            die("Benutzername oder E-Mail ist bereits vergeben.");
        }

        // Passwort hashen
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        // Benutzer in die Datenbank einfügen
        $stmt = $pdo->prepare("INSERT INTO users (username, password, email, is_admin) VALUES (?, ?, ?, ?)");
        $stmt->execute([$benutzername, $hashed_password, $email, 0]);

        echo "Registrierung erfolgreich!";
        header('Location: login.php');
        exit();
    } catch (PDOException $e) {
        die("Fehler: " . $e->getMessage());
    }
}
?>
