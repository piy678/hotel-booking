<?php
require 'dbaccess.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['news_id'])) {
    $news_id = $_POST['news_id'];

    try {
        // Bilder des Beitrags abrufen, um sie vom Server zu löschen
        $stmt = $pdo->prepare("SELECT image FROM news_images WHERE news_id = ?");
        $stmt->execute([$news_id]);
        $images = $stmt->fetchAll();
        
        // Bilder vom Server löschen
        foreach ($images as $image) {
            $filePath = 'news/' . $image['image'];
            if (file_exists($filePath)) {
                unlink($filePath); // Datei löschen
            }
        }

        // Beitrag und Bilder aus der Datenbank löschen
        $stmt = $pdo->prepare("DELETE FROM news WHERE id = ?");
        $stmt->execute([$news_id]);

        echo "Beitrag erfolgreich gelöscht!";
        header("Location: news.php"); // Zurück zur Übersicht
        exit();
    } catch (PDOException $e) {
        die("Fehler beim Löschen: " . $e->getMessage());
    }
} else {
    die("Ungültige Anfrage.");
}
?>
