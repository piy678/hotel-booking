<?php
require 'dbaccess.php';
include 'navigation.php';

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    die("Zugriff verweigert.");
}

if (!isset($_GET['id'])) {
    die("Ungültige Reservierung.");
}

$reservationId = $_GET['id'];
$stmt = $pdo->prepare("
    SELECT r.id, r.checkin_date, r.checkout_date, r.room_type, r.total_price, r.breakfast, r.parking, r.pets, r.status, r.created_at,
           u.username, u.email
    FROM reservations r
    INNER JOIN users u ON r.user_id = u.id
    WHERE r.id = ?
");
$stmt->execute([$reservationId]);
$reservation = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$reservation) {
    die("Reservierung nicht gefunden.");
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Reservierungsdetails</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1>Reservierungsdetails</h1>
    <table class="table">
        <tr>
            <th>ID</th>
            <td><?php echo htmlspecialchars($reservation['id']); ?></td>
        </tr>
        <tr>
            <th>Benutzername</th>
            <td><?php echo htmlspecialchars($reservation['username']); ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?php echo htmlspecialchars($reservation['email']); ?></td>
        </tr>
        <tr>
            <th>Anreisedatum</th>
            <td><?php echo htmlspecialchars($reservation['checkin_date']); ?></td>
        </tr>
        <tr>
            <th>Abreisedatum</th>
            <td><?php echo htmlspecialchars($reservation['checkout_date']); ?></td>
        </tr>
        <tr>
            <th>Zimmerkategorie</th>
            <td><?php echo htmlspecialchars($reservation['room_type']); ?></td>
        </tr>
        <tr>
            <th>Frühstück</th>
            <td><?php echo $reservation['breakfast'] ? 'Ja' : 'Nein'; ?></td>
        </tr>
        <tr>
            <th>Parkplatz</th>
            <td><?php echo $reservation['parking'] ? 'Ja' : 'Nein'; ?></td>
        </tr>
        <tr>
            <th>Haustiere</th>
            <td><?php echo $reservation['pets'] ? 'Ja' : 'Nein'; ?></td>
        </tr>
        <tr>
            <th>Gesamtpreis</th>
            <td>€<?php echo number_format($reservation['total_price'], 2); ?></td>
        </tr>
        <tr>
            <th>Status</th>
            <td><?php echo htmlspecialchars($reservation['status']); ?></td>
        </tr>
        <tr>
            <th>Erstellt am</th>
            <td><?php echo htmlspecialchars($reservation['created_at']); ?></td>
        </tr>
    </table>
    <a href="admin-dashboard.php" class="btn btn-secondary">Zurück</a>
</div>
</body>
</html>
