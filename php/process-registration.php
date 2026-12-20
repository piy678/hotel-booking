<?php
// Datenbankverbindung einfügen
include 'dbaccess.php'; // Datei mit der PDO-Verbindung

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Eingaben auslesen
    $anrede = $_POST['anrede'] ?? '';
    $vorname = trim($_POST['vorname'] ?? '');
    $nachname = trim($_POST['nachname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // **Validierungen**
    // Anrede prüfen
    if (empty($anrede)) {
        $errors[] = "Bitte wählen Sie eine Anrede.";
    }

    // Name prüfen
    if (empty($vorname)) {
        $errors[] = "Vorname darf nicht leer sein.";
    }
    if (empty($nachname)) {
        $errors[] = "Nachname darf nicht leer sein.";
    }

    // E-Mail prüfen
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Bitte geben Sie eine gültige E-Mail-Adresse ein.";
    }

    // Benutzername prüfen
    if (empty($username)) {
        $errors[] = "Benutzername darf nicht leer sein.";
    } else {
        // Prüfen, ob Benutzername bereits existiert
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->rowCount() > 0) {
            $errors[] = "Benutzername ist bereits vergeben.";
        }
    }

    // Passwort prüfen
    if (empty($password) || empty($confirm_password)) {
        $errors[] = "Beide Passwortfelder müssen ausgefüllt werden.";
    } elseif ($password !== $confirm_password) {
        $errors[] = "Die Passwörter stimmen nicht überein.";
    } elseif (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/\d/', $password)) {
        $errors[] = "Das Passwort muss mindestens 8 Zeichen lang sein, eine Zahl und einen Großbuchstaben enthalten.";
    }

    // **Speichern, falls keine Fehler vorliegen**
    if (empty($errors)) {
        // Passwort hashen
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Benutzer speichern
        $stmt = $pdo->prepare("INSERT INTO users (anrede, vorname, nachname, email, username, password) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$anrede, $vorname, $nachname, $email, $username, $hashed_password]);

        // Erfolgsmeldung und Weiterleitung
        $_SESSION['success'] = "Registrierung erfolgreich! Willkommen, $username.";
        header('Location: login.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrierung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1>Registrierung</h1>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <form method="post" action="">
        <div class="mb-3">
            <label for="anrede" class="form-label">Anrede</label>
            <input type="text" id="anrede" name="anrede" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="vorname" class="form-label">Vorname</label>
            <input type="text" id="vorname" name="vorname" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="nachname" class="form-label">Nachname</label>
            <input type="text" id="nachname" name="nachname" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">E-Mail-Adresse</label>
            <input type="email" id="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="username" class="form-label">Benutzername</label>
            <input type="text" id="username" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Passwort</label>
            <input type="password" id="password" name="password" class="form-control" minlength="8" required>
        </div>
        <div class="mb-3">
            <label for="confirm_password" class="form-label">Passwort bestätigen</label>
            <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Registrieren</button>
    </form>
    <footer class="bg-secondary text-white text-center p-3">
<p>
<a href="HilfeSeite_Pinar_Yalcin_Fazlioska_Enesa.html" class="text-white">Hilfe</a> |
        <a href="Impressum_Pinar_Yalcin_Enesa_Fazlioska.html" class="text-white">Impressum</a> |
        <a href="news.php" class="text-white">News</a>
        </p>
    <p>&copy; <?php echo date('Y'); ?> ViennaLux GmbH. Alle Rechte vorbehalten.</p>
</footer>
</div>
</body>
</html>

