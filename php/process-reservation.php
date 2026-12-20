<?php
include 'navigation.php';
include 'footer.php';

session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    $breakfast = isset($_POST['breakfast']) ? 1 : 0;
    $parking = isset($_POST['parking']) ? 1 : 0;
    $pets = isset($_POST['pets']) ? 1 : 0;

    if (strtotime($checkout) <= strtotime($checkin)) {
        echo "Das Abreisedatum muss nach dem Anreisedatum liegen.";
        exit();
    }

    $stmt = $pdo->prepare("INSERT INTO reservations (user_id, checkin, checkout, breakfast, parking, pets, status) VALUES (?, ?, ?, ?, ?, ?, 'neu')");
    $stmt->execute([$_SESSION['user_id'], $checkin, $checkout, $breakfast, $parking, $pets]);
    echo "Reservierung erfolgreich!";
}
$stmt = $pdo->prepare("SELECT * FROM reservations WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$reservations = $stmt->fetchAll();

foreach ($reservations as $reservation) {
    echo "<tr>
        <td>{$reservation['checkin']}</td>
        <td>{$reservation['checkout']}</td>
        <td>{$reservation['status']}</td>
    </tr>";
}



// Beispielreservierungen (statische Daten)
$reservations = [
    [
        'checkin' => '2024-01-10',
        'checkout' => '2024-01-15',
        'breakfast' => true,
        'parking' => false,
        'pets' => true,
        'status' => 'bestätigt',
    ],
    [
        'checkin' => '2024-02-01',
        'checkout' => '2024-02-05',
        'breakfast' => false,
        'parking' => true,
        'pets' => false,
        'status' => 'neu',
    ],
];

// Neue Reservierung hinzufügen
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_reservation = [
        'checkin' => $_POST['checkin'],
        'checkout' => $_POST['checkout'],
        'breakfast' => isset($_POST['breakfast']),
        'parking' => isset($_POST['parking']),
        'pets' => isset($_POST['pets']),
        'status' => 'neu',
    ];
    $reservations[] = $new_reservation;
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zimmerreservierung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Zimmerreservierung</h1>
        <form action="reservations.php" method="post">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="checkin" class="form-label">Anreisedatum</label>
                    <input type="date" class="form-control" name="checkin" id="checkin" required>
                </div>
                <div class="col-md-6">
                    <label for="checkout" class="form-label">Abreisedatum</label>
                    <input type="date" class="form-control" name="checkout" id="checkout" required>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="breakfast" id="breakfast">
                        <label class="form-check-label" for="breakfast">Mit Frühstück</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="parking" id="parking">
                        <label class="form-check-label" for="parking">Mit Parkplatz</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="pets" id="pets">
                        <label class="form-check-label" for="pets">Mit Haustieren</label>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Reservierung anlegen</button>
        </form>

        <h2 class="mt-5">Ihre Reservierungen</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Anreisedatum</th>
                    <th>Abreisedatum</th>
                    <th>Mit Frühstück</th>
                    <th>Mit Parkplatz</th>
                    <th>Mit Haustieren</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservations as $reservation): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($reservation['checkin']); ?></td>
                        <td><?php echo htmlspecialchars($reservation['checkout']); ?></td>
                        <td><?php echo $reservation['breakfast'] ? 'Ja' : 'Nein'; ?></td>
                        <td><?php echo $reservation['parking'] ? 'Ja' : 'Nein'; ?></td>
                        <td><?php echo $reservation['pets'] ? 'Ja' : 'Nein'; ?></td>
                        <td><?php echo htmlspecialchars($reservation['status']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script>
        const form = document.querySelector('form');
        form.addEventListener('submit', function(event) {
            const checkin = new Date(document.getElementById('checkin').value);
            const checkout = new Date(document.getElementById('checkout').value);
            if (checkout <= checkin) {
                event.preventDefault();
                alert('Das Abreisedatum muss nach dem Anreisedatum liegen.');
            }
        });
    </script>
</body>
</html>
