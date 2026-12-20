<?php
session_start();
include 'navigation.php';

// Statische Benutzerdaten
$user_data = [
    'username' => 'demo_user',
    'email' => 'demo_user@example.com',
    'password' => 'password123' // Für eine echte Anwendung muss das Passwort gehasht werden!
];

// Überprüfen, ob der Benutzer eingeloggt ist
if (!isset($_SESSION['username']) || $_SESSION['username'] !== $user_data['username']) {
    header('Location: login.php'); // Umleitung zur Login-Seite
    exit();
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Profil aktualisieren
    if (isset($_POST['update_profile'])) {
        $user_data['email'] = $_POST['email'];
        $message = "Profil erfolgreich aktualisiert.";
    }

    // Passwort ändern
    if (isset($_POST['change_password'])) {
        $old_password = $_POST['old_password'];
        $new_password = $_POST['new_password'];

        if ($old_password === $user_data['password']) {
            $user_data['password'] = $new_password;
            $message = "Passwort erfolgreich geändert.";
        } else {
            $message = "Altes Passwort ist falsch.";
        }
    }
}
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $email = $_POST['email'];
        $stmt = $pdo->prepare("UPDATE users SET email = ? WHERE id = ?");
        $stmt->execute([$email, $_SESSION['user_id']]);
        echo "E-Mail erfolgreich aktualisiert.";
    } elseif (isset($_POST['change_password'])) {
        $old_password = $_POST['old_password'];
        $new_password = $_POST['new_password'];
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();

        if ($user && password_verify($old_password, $user['password'])) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashed_password, $_SESSION['user_id']]);
            echo "Passwort erfolgreich geändert.";
        } else {
            echo "Altes Passwort ist falsch.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profilverwaltung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" href="startseite.php">Startseite</a>
    </nav>

    <div class="container mt-5">
        <h1>Profilverwaltung</h1>
        <p>Benutzername: <?php echo htmlspecialchars($user_data['username']); ?></p>

        <!-- Formular zur Bearbeitung der Stammdaten -->
        <form method="post" action="">
            <h3>Stammdaten bearbeiten</h3>
            <div class="mb-3">
                <label for="email" class="form-label">E-Mail</label>
                <input type="email" name="email" class="form-control" id="email" value="<?php echo htmlspecialchars($user_data['email']); ?>" required>
            </div>
            <button type="submit" name="update_profile" class="btn btn-primary">Profil aktualisieren</button>
        </form>

        <!-- Formular zur Passwortänderung -->
        <form method="post" action="" class="mt-4">
            <h3>Passwort ändern</h3>
            <div class="mb-3">
                <label for="old_password" class="form-label">Altes Passwort</label>
                <input type="password" name="old_password" class="form-control" id="old_password" required>
            </div>
            <div class="mb-3">
                <label for="new_password" class="form-label">Neues Passwort</label>
                <input type="password" name="new_password" class="form-control" id="new_password" required>
            </div>
            <button type="submit" name="change_password" class="btn btn-primary">Passwort ändern</button>
        </form>

        <?php if ($message): ?>
            <div class="alert alert-info mt-3"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
    </div>

    <footer class="text-center bg-dark text-white py-3">
        <p>
    <a href="HilfeSeite_Pinar_Yalcin_Fazlioska_Enesa.html" class="text-white">Hilfe</a> |
        <a href="Impressum_Pinar_Yalcin_Enesa_Fazlioska.html" class="text-white">Impressum</a> |
        <a href="news.php" class="text-white">News</a>
        </p>
        <p>&copy; 2024 ViennaLux GmbH. Alle Rechte vorbehalten.</p>

    </footer>
</body>
</html>
