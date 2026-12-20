<?php
/*session_start();*/
require 'dbaccess.php'; // Verbindung zur Datenbank herstellen
include 'navigation.php';

$error = "";
$success = "";

// Überprüfen, ob der Benutzer eingeloggt ist
if (!isset($_SESSION['user_id'])) {
    die("Zugriff verweigert. Bitte loggen Sie sich ein.");
}

// Daten aus der Datenbank abrufen und in die Session laden
try {
    $stmt = $pdo->prepare("SELECT anrede, name, nachname, username, email FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['anrede'] = $user['anrede'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['nachname'] = $user['nachname'];
        $_SESSION['benutzername'] = $user['username'];
        $_SESSION['email'] = $user['email'];
    } else {
        die("Benutzer nicht gefunden.");
    }
} catch (PDOException $e) {
    die("Datenbankfehler: " . $e->getMessage());
}

// Verarbeitung der Änderungen
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $anrede = $_POST['anrede'] ?? $_SESSION['anrede'];
        $name = $_POST['name'] ?? $_SESSION['name'];
        $nachname = $_POST['nachname'] ?? $_SESSION['nachname'];
        $benutzername = $_POST['benutzername'] ?? $_SESSION['benutzername'];

        try {
            // Aktualisieren der Benutzerdaten in der Datenbank
            $stmt = $pdo->prepare("UPDATE users SET anrede = ?, name = ?, nachname = ?, username = ? WHERE id = ?");
            $stmt->execute([$anrede, $name, $nachname, $benutzername, $_SESSION['user_id']]);

            // Session-Daten aktualisieren
            $_SESSION['anrede'] = $anrede;
            $_SESSION['name'] = $name;
            $_SESSION['nachname'] = $nachname;
            $_SESSION['benutzername'] = $benutzername;

            $success = "Profil erfolgreich aktualisiert.";
        } catch (PDOException $e) {
            $error = "Fehler beim Aktualisieren des Profils: " . $e->getMessage();
        }
    } elseif (isset($_POST['update_password'])) {
        $old_password = $_POST['old_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if (password_verify($old_password, $_SESSION['password_hash'])) {
            if ($new_password === $confirm_password) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

                try {
                    // Aktualisieren des Passworts in der Datenbank
                    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $stmt->execute([$hashed_password, $_SESSION['user_id']]);

                    $_SESSION['password_hash'] = $hashed_password;
                    $success = "Passwort erfolgreich geändert.";
                } catch (PDOException $e) {
                    $error = "Fehler beim Aktualisieren des Passworts: " . $e->getMessage();
                }
            } else {
                $error = "Die neuen Passwörter stimmen nicht überein.";
            }
        } else {
            $error = "Das alte Passwort ist falsch.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Profil</h1>
        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="post">
            <h3>Profilinformationen</h3>
            <div class="mb-3">
                <label for="anrede" class="form-label">Anrede</label>
                <input type="text" id="anrede" name="anrede" class="form-control" value="<?php echo htmlspecialchars($_SESSION['anrede']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($_SESSION['name']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="nachname" class="form-label">Nachname</label>
                <input type="text" id="nachname" name="nachname" class="form-control" value="<?php echo htmlspecialchars($_SESSION['nachname']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="benutzername" class="form-label">Benutzername</label>
                <input type="text" id="benutzername" name="benutzername" class="form-control" value="<?php echo htmlspecialchars($_SESSION['benutzername']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">E-Mail</label>
                <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($_SESSION['email']); ?>" readonly>
            </div>
            <button type="submit" name="update_profile" class="btn btn-primary">Profil aktualisieren</button>
        </form>

        <h3 class="mt-5">Passwort ändern</h3>
        <form method="post">
            <div class="mb-3">
                <label for="old_password" class="form-label">Altes Passwort</label>
                <input type="password" id="old_password" name="old_password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="new_password" class="form-label">Neues Passwort</label>
                <input type="password" id="new_password" name="new_password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="confirm_password" class="form-label">Passwort bestätigen</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
            </div>
            <button type="submit" name="update_password" class="btn btn-primary">Passwort ändern</button>
            <br>
        </form>
        <!-- Reservierungen anzeigen -->
<!-- Reservierungen anzeigen -->
<?php if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1): ?>

    <?php
    try {
        $stmt = $pdo->prepare("
            SELECT r.id, r.checkin_date, r.checkout_date, r.total_price, r.status, r.created_at, r.room_type,
                   r.breakfast, r.parking, r.pets
            FROM reservations r
            WHERE r.user_id = ? 
            ORDER BY r.created_at DESC
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $reservations = $stmt->fetchAll();
    } catch (PDOException $e) {
        die("Datenbankfehler: " . $e->getMessage());
    }
    ?>

<h2>Ihre Reservierungen</h2>
    <?php if (empty($reservations)): ?>
        <div class="alert alert-info">Es gibt derzeit keine Reservierungen.</div>
    <?php else: ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Anreisedatum</th>
                    <th>Abreisedatum</th>
                    <th>Zimmerkategorie</th>
                    <th>Frühstück</th>
                    <th>Parkplatz</th>
                    <th>Haustiere</th>
                    <th>Gesamtpreis</th>
                    <th>Erstellt am</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservations as $reservation): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($reservation['id']); ?></td>
                        <td><?php echo htmlspecialchars($reservation['checkin_date']); ?></td>
                        <td><?php echo htmlspecialchars($reservation['checkout_date']); ?></td>
                        <td><?php echo htmlspecialchars($reservation['room_type']); ?></td>
                        <td><?php echo $reservation['breakfast'] ? 'Ja' : 'Nein'; ?></td>
<td><?php echo $reservation['parking'] ? 'Ja' : 'Nein'; ?></td>
<td><?php echo $reservation['pets'] ? 'Ja' : 'Nein'; ?></td>

                        <td>€<?php echo number_format($reservation['total_price'], 2); ?></td>
                        <td><?php echo htmlspecialchars($reservation['created_at']); ?></td>
                        <td><?php echo htmlspecialchars($reservation['status']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
<?php endif; ?>


          <!-- Admin-Dashboard-Link (nur für Admins sichtbar) -->
          <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1): ?>
            <div class="mt-4">
                <a href="admin-dashboard.php" class="btn btn-warning">Zum Admin-Dashboard</a>
            </div>
        <?php endif; ?>
    </div>
   
    <footer class="bg-secondary text-white text-center p-3">
<p>
<a href="HilfeSeite_Pinar_Yalcin_Fazlioska_Enesa.html" class="text-white">Hilfe</a> |
        <a href="Impressum_Pinar_Yalcin_Enesa_Fazlioska.html" class="text-white">Impressum</a> |
        <a href="news.php" class="text-white">News</a>
        </p>
    <p>&copy; <?php echo date('Y'); ?> ViennaLux GmbH. Alle Rechte vorbehalten.</p>
</footer>
   
</body>
</html>