<?php
require 'dbaccess.php';
include 'navigation.php';

// Admin-Check
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    die("Zugriff verweigert. Sie haben keine Berechtigung, diese Seite zu sehen.");
}
// Statusfilter verarbeiten
$statusFilter = isset($_GET['status']) ? $_GET['status'] : '';
$error = $success = "";
// Statusänderung verarbeiten
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_status'])) {
    $reservationId = $_POST['reservation_id'];
    $newStatus = $_POST['new_status'];

    try {
        $stmt = $pdo->prepare("UPDATE reservations SET status = ? WHERE id = ?");
        $stmt->execute([$newStatus, $reservationId]);
        $success = "Reservierungsstatus erfolgreich geändert.";
    } catch (PDOException $e) {
        $error = "Fehler beim Aktualisieren des Status: " . $e->getMessage();
    }
}

// Passwortänderung verarbeiten
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $userId = $_POST['user_id'];
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];

    if ($newPassword !== $confirmPassword) {
        $error = "Die Passwörter stimmen nicht überein.";
    } elseif (strlen($newPassword) < 8) {
        $error = "Das Passwort muss mindestens 8 Zeichen lang sein.";
    } else {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$hashedPassword, $userId]);
        $success = "Passwort erfolgreich geändert.";
    }
}

// Alle Reservierungen abrufen, optional gefiltert
$reservations = [];
try {
    if ($statusFilter) {
        $stmt = $pdo->prepare("
            SELECT r.id, r.checkin_date, r.checkout_date, r.room_type, r.total_price, r.status, r.created_at,
                   u.username, u.email
            FROM reservations r
            INNER JOIN users u ON r.user_id = u.id
            WHERE r.status = ?
            ORDER BY r.created_at DESC
        ");
        $stmt->execute([$statusFilter]);
    } else {
        $stmt = $pdo->query("
            SELECT r.id, r.checkin_date, r.checkout_date, r.room_type, r.total_price, r.status, r.created_at,
                   u.username, u.email
            FROM reservations r
            INNER JOIN users u ON r.user_id = u.id
            ORDER BY r.created_at DESC
        ");
    }
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Fehler beim Abrufen der Reservierungen: " . $e->getMessage());
}



?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Admin-Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        body {
            background-color: #f8f9fa;
        }
        main {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        footer {
            background-color: #6c757d;
            color: white;
            text-align: center;
            padding: 10px 0;
            width: 100%;
        }
    </style>
</head>
<body>
<main class="container mt-5">
    <h1>Willkommen im Admin-Dashboard</h1>
    <p>Hier können Sie administrative Aufgaben ausführen.</p>

    <!-- Fehler- und Erfolgsmeldungen -->
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <h2>Liste aller Benutzer</h2>
    <table class="table">
        <thead>
        <tr>
            <th>ID</th>
            <th>Benutzername</th>
            <th>Email</th>
            <th>Status</th>
            <th>Aktionen</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $stmt = $pdo->query("SELECT id, username, email, is_active FROM users");
        while ($user = $stmt->fetch()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($user['id']) . "</td>";
            echo "<td>" . htmlspecialchars($user['username']) . "</td>";
            echo "<td>" . htmlspecialchars($user['email']) . "</td>";
            echo "<td>" . ($user['is_active'] ? 'Aktiv' : 'Inaktiv') . "</td>";
            echo "<td>
                <form method='post' style='display:inline-block;'>
                    <input type='hidden' name='user_id' value='" . $user['id'] . "'>
                    <input type='password' name='new_password' placeholder='Neues Passwort' required>
                    <input type='password' name='confirm_password' placeholder='Passwort bestätigen' required>
                    <button type='submit' name='change_password' class='btn btn-primary btn-sm'>Passwort ändern</button>
                </form>
                <a href='edit-user.php?id=" . htmlspecialchars($user['id']) . "' class='btn btn-warning btn-sm'>Bearbeiten</a>
        </td>";
            
            echo "</tr>";
        }
        ?>
        </tbody>
    </table>
  <!-- Filterformular -->
  <form method="GET" class="mb-4">
    <label for="status" class="form-label">Nach Status filtern:</label>
    <select name="status" id="status" class="form-select" onchange="this.form.submit()">
        <option value="" <?php echo $statusFilter === '' ? 'selected' : ''; ?>>Alle</option>
        <option value="neu" <?php echo $statusFilter === 'neu' ? 'selected' : ''; ?>>Neu</option>
        <option value="bestätigt" <?php echo $statusFilter === 'bestätigt' ? 'selected' : ''; ?>>Bestätigt</option>
        <option value="storniert" <?php echo $statusFilter === 'storniert' ? 'selected' : ''; ?>>Storniert</option>
    </select>
</form>

    <h2>Alle Reservierungen</h2>
    <?php if (empty($reservations)): ?>
        <div class="alert alert-info">Es gibt derzeit keine Reservierungen.</div>
    <?php else: ?>
        <table class="table table-striped">
            <thead>
            <tr>
                <th>#</th>
                <th>Benutzername</th>
                <th>Email</th>
                <th>Anreise</th>
                <th>Abreise</th>
                <th>Zimmerkategorie</th>
                <th>Gesamtpreis (€)</th>
                <th>Status</th>
                <th>Erstellt am</th>
                <th>Aktionen</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($reservations as $reservation): ?>
                <tr>
                    <td><?php echo htmlspecialchars($reservation['id']); ?></td>
                    <td><?php echo htmlspecialchars($reservation['username']); ?></td>
                    <td><?php echo htmlspecialchars($reservation['email']); ?></td>
                    <td><?php echo htmlspecialchars($reservation['checkin_date']); ?></td>
                    <td><?php echo htmlspecialchars($reservation['checkout_date']); ?></td>
                    <td><?php echo htmlspecialchars($reservation['room_type']); ?></td>
                    <td><?php echo htmlspecialchars(number_format($reservation['total_price'], 2)); ?></td>
                    <td><?php echo htmlspecialchars($reservation['status']); ?></td>
                    <td><?php echo htmlspecialchars($reservation['created_at']); ?></td>
                    <td>
                        <a href="reservation-details.php?id=<?php echo htmlspecialchars($reservation['id']); ?>" class="btn btn-info btn-sm">Details</a>
                        <!-- Formular zur Statusänderung -->
                        <form method="POST" style="display: inline-block;">
    <input type="hidden" name="reservation_id" value="<?php echo htmlspecialchars($reservation['id']); ?>">
    <select name="new_status" class="form-select form-select-sm" required>
        <option value="neu" <?php echo $reservation['status'] === 'neu' ? 'selected' : ''; ?>>Neu</option>
        <option value="bestätigt" <?php echo $reservation['status'] === 'bestätigt' ? 'selected' : ''; ?>>Bestätigt</option>
        <option value="storniert" <?php echo $reservation['status'] === 'storniert' ? 'selected' : ''; ?>>Storniert</option>
    </select>
    <button type="submit" name="change_status" class="btn btn-primary btn-sm mt-2">Status ändern</button>
</form>

                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
     <!-- News bearbeiten Button -->
     <div class="text-center mt-5">
        <a href="news.php" class="btn btn-success btn-lg">News bearbeiten</a>
    </div>
   
</main>
<footer class="bg-secondary text-white text-center p-3">
    <p>
    <a href="HilfeSeite_Pinar_Yalcin_Fazlioska_Enesa.html" class="text-white">Hilfe</a> |
        <a href="Impressum_Pinar_Yalcin_Enesa_Fazlioska.html" class="text-white">Impressum</a> |
        <a href="news.php" class="text-white">News</a>
    </p>
    <p>&copy; <?php echo date('Y'); ?> ViennaLux GmbH. Alle Rechte vorbehalten.</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
