<?php
session_start();

// Reservierungen initialisieren, falls noch keine vorhanden sind
if (!isset($_SESSION['reservations'])) {
    $_SESSION['reservations'] = [];
}

// Daten aus dem Formular verarbeiten, falls es abgeschickt wurde
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $checkin = $_POST['checkin_date'];
    $checkout = $_POST['checkout_date'];
    $roomType = $_POST['room_type'];
    $breakfast = isset($_POST['breakfast']) ? 'Ja' : 'Nein';
    $parking = isset($_POST['parking']) ? 'Ja' : 'Nein';
    $pets = isset($_POST['pets']) ? 'Ja' : 'Nein';

    // Neue Reservierung erstellen
    $newReservation = [
        'id' => count($_SESSION['reservations']) + 1,
        'checkin_date' => $checkin,
        'checkout_date' => $checkout,
        'room_type' => $roomType,
        'breakfast' => $breakfast,
        'parking' => $parking,
        'pets' => $pets,
        'status' => 'Neu'
    ];

    // Zur Session hinzufügen
    $_SESSION['reservations'][] = $newReservation;

    // Erfolgsnachricht setzen
    $successMessage = "Reservierung erfolgreich angelegt!";
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservierung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navigationsleiste -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <!-- Logo und Seitentitel -->
            <a class="navbar-brand" href="Startseite_Pinar_Yalcin_Fazlioska_Enesa.html">
                <img src="84e03a8d-420c-439f-b282-caad07eed349.webp" alt="Logo" style="height: 40px; margin-right: 10px;">
            </a>
    
            <!-- Burger-Menü für mobile Geräte -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
    
            <!-- Navigationslinks -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- Link-Liste linksbündig -->
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="HilfeSeite_Pinar_Yalcin_Fazlioska_Enesa.html">
                            <i class="fas fa-question-circle"></i> Hilfe
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="Impressum_Pinar_Yalcin_Enesa_Fazlioska.html">
                            <i class="fas fa-info-circle"></i> Impressum
                        </a>
                    </li>
                </ul>
                <!-- Link-Liste rechtsbündig -->
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="registration_Pinar_Yalcin_Fazlioska_Enesa.html">
                            <i class="fas fa-user-plus"></i> Registrierung
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="login_Pinar_Yalcin_Fazlioska_Enesa.html">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Inhalt -->
    <div class="container mt-5">
        <h1>Zimmer reservieren</h1>

        <!-- Erfolgsnachricht anzeigen -->
        <?php if (!empty($successMessage)): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($successMessage); ?>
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
                    <option value="Luxus Suite">Luxus Suite</option>
                    <option value="Doppelzimmer">Doppelzimmer</option>
                    <option value="Einzelzimmer">Einzelzimmer</option>
                </select>
            </div>
            <div class="form-check">
                <input type="checkbox" id="breakfast" name="breakfast" class="form-check-input">
                <label for="breakfast" class="form-check-label">Mit Frühstück</label>
            </div>
            <div class="form-check">
                <input type="checkbox" id="parking" name="parking" class="form-check-input">
                <label for="parking" class="form-check-label">Mit Parkplatz</label>
            </div>
            <div class="form-check">
                <input type="checkbox" id="pets" name="pets" class="form-check-input">
                <label for="pets" class="form-check-label">Mit Haustieren</label>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Reservieren</button>
        </form>

        <hr>

        <!-- Liste der Reservierungen -->
        <h2>Ihre Reservierungen</h2>
        <?php if (empty($_SESSION['reservations'])): ?>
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
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION['reservations'] as $reservation): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($reservation['id']); ?></td>
                            <td><?php echo htmlspecialchars($reservation['checkin_date']); ?></td>
                            <td><?php echo htmlspecialchars($reservation['checkout_date']); ?></td>
                            <td><?php echo htmlspecialchars($reservation['room_type']); ?></td>
                            <td><?php echo htmlspecialchars($reservation['breakfast']); ?></td>
                            <td><?php echo htmlspecialchars($reservation['parking']); ?></td>
                            <td><?php echo htmlspecialchars($reservation['pets']); ?></td>
                            <td><?php echo htmlspecialchars($reservation['status']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
