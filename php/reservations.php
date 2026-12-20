<?php
require 'dbaccess.php';
include 'navigation.php';

// Benutzer-Login-Überprüfung
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$successMessage = "";
$errorMessage = "";

// Zimmerpreise und Extras
$roomPrices = ['Luxus Suite' => 200, 'Doppelzimmer' => 100, 'Einzelzimmer' => 80];
$extraPrices = ['breakfast' => 15, 'parking' => 10, 'pets' => 20];

// Reservierung speichern
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $checkin = $_POST['checkin_date'];
    $checkout = $_POST['checkout_date'];
    $roomType = $_POST['room_type'];
    $breakfast = isset($_POST['breakfast']) ? 'Ja' : 'Nein';
    $parking = isset($_POST['parking']) ? 'Ja' : 'Nein';
    $pets = isset($_POST['pets']) ? 'Ja' : 'Nein';

    // Nächte berechnen
    $checkinDate = new DateTime($checkin);
    $checkoutDate = new DateTime($checkout);
    $nights = $checkinDate->diff($checkoutDate)->days;

    if (strtotime($checkout) <= strtotime($checkin)) {
        $errorMessage = "Das Abreisedatum muss nach dem Anreisedatum liegen.";
    } else {
        // Verfügbarkeit prüfen
        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM reservations 
            WHERE room_type = ? 
            AND (
                (checkin_date <= ? AND checkout_date > ?) OR
                (checkin_date < ? AND checkout_date >= ?) OR
                (checkin_date >= ? AND checkout_date <= ?)
            )
        ");
        $stmt->execute([
            $roomType, $checkout, $checkin, 
            $checkin, $checkout, 
            $checkin, $checkout
        ]);

        $conflicts = $stmt->fetchColumn();

        if ($conflicts > 0) {
            $errorMessage = "Das gewählte Zimmer ist im gewünschten Zeitraum bereits reserviert.";
        } else {
            // Wenn keine Konflikte, Reservierung speichern
            $basePrice = $roomPrices[$roomType] * $nights;
            $extraPrice = 0;
            if ($breakfast === 'Ja') $extraPrice += $extraPrices['breakfast'] * $nights;
            if ($parking === 'Ja') $extraPrice += $extraPrices['parking'] * $nights;
            if ($pets === 'Ja') $extraPrice += $extraPrices['pets'] * $nights;

            $totalPrice = $basePrice + $extraPrice;

            try {
                $stmt = $pdo->prepare("
                    INSERT INTO reservations (user_id, checkin_date, checkout_date, room_type, total_price, status, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, NOW())
                ");
                $stmt->execute([
                    $_SESSION['user_id'],
                    $checkin,
                    $checkout,
                    $roomType,
                    $totalPrice,
                    'neu'
                ]);

                $successMessage = "Reservierung erfolgreich angelegt! Gesamtpreis: €" . number_format($totalPrice, 2);
            } catch (PDOException $e) {
                $errorMessage = "Fehler beim Speichern der Reservierung: " . $e->getMessage();
            }
        }
    }
}
// Reservierungen aus der Datenbank abrufen
$reservations = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM reservations WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $errorMessage = "Fehler beim Abrufen der Reservierungen: " . $e->getMessage();
}
?>


<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservierung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .nav-link {
            color: rgb(20, 17, 7) !important;
        }

        .nav-link:hover {
            color: #ffcc00 !important;
        }

        .nav-link.active {
            color: rgb(22, 17, 6) !important;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h1>Zimmer reservieren</h1>

    <!-- Erfolgsnachricht anzeigen -->
    <?php if (!empty($successMessage)): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($successMessage); ?>
        </div>
    <?php endif; ?>

    <!-- Fehlernachricht anzeigen -->
    <?php if (!empty($errorMessage)): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($errorMessage); ?>
        </div>
    <?php endif; ?>

    <!-- Reservierungsformular -->
    <form action="" method="POST">
        <div class="mb-3">
            <label for="checkin_date" class="form-label">Anreisedatum</label>
            <input type="date" id="checkin_date" name="checkin_date" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="checkout_date" class="form-label">Abreisedatum</label>
            <input type="date" id="checkout_date" name="checkout_date" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="room_type" class="form-label">Zimmerkategorie</label>
            <select id="room_type" name="room_type" class="form-select" required>
                <option value="Luxus Suite">Luxus Suite (€200/Nacht)</option>
                <option value="Doppelzimmer">Doppelzimmer (€100/Nacht)</option>
                <option value="Einzelzimmer">Einzelzimmer (€80/Nacht)</option>
            </select>
        </div>
        <div class="form-check">
            <input type="checkbox" id="breakfast" name="breakfast" class="form-check-input">
            <label for="breakfast" class="form-check-label">Mit Frühstück (€15/Nacht)</label>
        </div>
        <div class="form-check">
            <input type="checkbox" id="parking" name="parking" class="form-check-input">
            <label for="parking" class="form-check-label">Mit Parkplatz (€10/Nacht)</label>
        </div>
        <div class="form-check">
            <input type="checkbox" id="pets" name="pets" class="form-check-input">
            <label for="pets" class="form-check-label">Mit Haustieren (€20/Nacht)</label>
        </div>
        <button type="submit" class="btn btn-primary mt-3">Reservieren</button>
    </form>

    <hr>

    <!-- Liste der Reservierungen -->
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
                        <td><?php echo htmlspecialchars($reservation['breakfast']); ?></td>
                        <td><?php echo htmlspecialchars($reservation['parking']); ?></td>
                        <td><?php echo htmlspecialchars($reservation['pets']); ?></td>
                        <td>€<?php echo number_format($reservation['total_price'], 2); ?></td>
                        <td><?php echo htmlspecialchars($reservation['created_at']); ?></td>
                        <td><?php echo htmlspecialchars($reservation['status']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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
