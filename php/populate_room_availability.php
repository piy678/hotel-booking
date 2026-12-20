<?php
require 'dbaccess.php'; // Include your database connection file

$startDate = new DateTime('2024-01-01'); // Start date for availability
$endDate = new DateTime('2024-12-31');   // End date for availability
$roomTypes = ['Luxus Suite', 'Doppelzimmer', 'Einzelzimmer']; // Room types to populate

try {
    $pdo->beginTransaction(); // Start a transaction
    foreach ($roomTypes as $roomType) {
        $date = clone $startDate;
        while ($date <= $endDate) {
            $stmt = $pdo->prepare("
                INSERT INTO room_availability (room_type, available_date, status)
                VALUES (?, ?, 'Verfügbar')
            ");
            $stmt->execute([$roomType, $date->format('Y-m-d')]);
            $date->modify('+1 day'); // Increment date by one day
        }
    }
    $pdo->commit(); // Commit the transaction
    echo "Room availability data successfully populated.";
} catch (Exception $e) {
    $pdo->rollBack(); // Rollback in case of an error
    die("Error populating availability data: " . $e->getMessage());
}
?>
