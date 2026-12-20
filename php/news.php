<?php
require 'dbaccess.php'; // Verbindung zur Datenbank
include 'navigation.php';
try {
    // Beiträge und ihre Bilder abrufen
    $stmt = $pdo->query("SELECT * FROM news ORDER BY created_at DESC");
    $news = $stmt->fetchAll();

    $imagesStmt = $pdo->prepare("SELECT * FROM news_images WHERE news_id = ?");
} catch (PDOException $e) {
    die("Datenbankfehler: " . $e->getMessage());
}
function createThumbnail($source, $destination, $thumbWidth, $thumbHeight) {
    $imageInfo = getimagesize($source); // Bildinformationen abrufen
    $sourceWidth = $imageInfo[0];
    $sourceHeight = $imageInfo[1];
    $sourceType = $imageInfo[2];

    // Quelle-Bildressource erstellen basierend auf dem Typ (JPEG, PNG, GIF)
    switch ($sourceType) {
        case IMAGETYPE_JPEG:
            $sourceImage = imagecreatefromjpeg($source);
            break;
        case IMAGETYPE_PNG:
            $sourceImage = imagecreatefrompng($source);
            break;
        case IMAGETYPE_GIF:
            $sourceImage = imagecreatefromgif($source);
            break;
        default:
            return false; // Wenn der Bildtyp nicht unterstützt wird
    }

    // Neue, leere Thumbnail-Ressource erstellen
    $thumbnail = imagecreatetruecolor($thumbWidth, $thumbHeight);

    // Bild skalieren und zuschneiden
    imagecopyresampled(
        $thumbnail,
        $sourceImage,
        0, 0, 0, 0,
        $thumbWidth, $thumbHeight,
        $sourceWidth, $sourceHeight
    );

    // Verkleinertes Bild speichern
    switch ($sourceType) {
        case IMAGETYPE_JPEG:
            imagejpeg($thumbnail, $destination); // Thumbnail als JPEG speichern
            break;
        case IMAGETYPE_PNG:
            imagepng($thumbnail, $destination); // Thumbnail als PNG speichern
            break;
        case IMAGETYPE_GIF:
            imagegif($thumbnail, $destination); // Thumbnail als GIF speichern
            break;
    }

    // Ressourcen freigeben
    imagedestroy($sourceImage);
    imagedestroy($thumbnail);

    return true; // Erfolgreiches Erstellen des Thumbnails
}

?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>News-Beiträge</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
            text-align: center; /* Zentriert den gesamten Inhalt im Body */
        }
    
        .container {
            margin-top: 20px;
        }
    
        .news-section {
            background-color: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            display: flex; /* Ermöglicht Flexbox */
            flex-direction: column; /* Ordnet Inhalt vertikal */
            justify-content: center; /* Zentriert vertikal */
            align-items: center; /* Zentriert horizontal */
            text-align: center; /* Zentriert Text */
        }
    
        .news-header {
            margin-bottom: 30px;
        }
    
        .news-header h1 {
            font-size: 2.5rem;
            color: #8d6d1d;
        }
    
        .news-image {
            margin: 20px auto; /* Automatischer Abstand horizontal */
            display: block; /* Sorgt dafür, dass das Bild als Block behandelt wird */
        }
    
        .carousel-inner img {
        width: 100%; /* Passt die Breite des Bildes an die Karussell-Breite an */
        height: 400px; /* Setzt eine feste Höhe für alle Bilder */
        object-fit: cover; /* Schneidet Bilder gleichmäßig zu, ohne Verzerrung */
        border-radius: 8px; /* Optional: Abgerundete Ecken */
    }

    .carousel {
        margin: 0 auto; /* Zentriert das Karussell */
        max-width: 600px; /* Begrenzung der Breite */
        position: relative; /* Damit die Steuerelemente korrekt angezeigt werden */
    }
    .button-link {
    display: inline-block; /* Damit der Button wie ein Blockelement behandelt wird */
    background-color: #007BFF; /* Hintergrundfarbe */
    color: white; /* Textfarbe */
    padding: 10px 20px; /* Innenabstände */
    border: 2px solid #0056b3; /* Rahmen */
    border-radius: 8px; /* Abgerundete Ecken */
    text-decoration: none; /* Entfernt Unterstreichung */
    font-size: 16px; /* Schriftgröße */
    font-weight: bold; /* Fettschrift */
    text-align: center; /* Zentriert den Text */
    transition: all 0.3s ease; /* Animationsübergang */
}

.button-link:hover {
    background-color: white; /* Hintergrundfarbe ändern */
    color: #007BFF; /* Textfarbe ändern */
    border-color: #007BFF; /* Rahmenfarbe ändern */
    transform: scale(1.05); /* Vergrößerung beim Hover */
}

        footer {
            background-color: #333333ca;
            color: white;
            text-align: center;
            padding: 10px 0;
            width: 100%;
            box-sizing: border-box;
            position: relative;
        }
    
        .navbar {
            background-color: rgba(141, 109, 29, 0.8);
        }
    </style>
</head>
<body>
    <header>
   
    </header>
    <main class="container">
        <div class="news-header">
            <h1>Was wir bieten</h1>
            <p>Entdecken Sie unsere luxuriösen Zimmer und exklusive Dienstleistungen.</p>
        </div>
</main>
    <div class="container">
        <?php foreach ($news as $item): ?>
            <div class="news-section border p-3 mb-4">
                <h2><?php echo htmlspecialchars($item['title']); ?></h2>
                <p><?php echo nl2br(htmlspecialchars($item['content'])); ?></p>

                <?php
                // Bilder für diesen Beitrag abrufen
                $imagesStmt->execute([$item['id']]);
                $images = $imagesStmt->fetchAll();
                ?>

<?php if ($images): ?>
    <!-- Karussell -->
    <div id="carousel-<?php echo $item['id']; ?>" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <?php foreach ($images as $index => $image): ?>
                <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                    <!-- Thumbnail anzeigen -->
                    <img src="news/<?php echo htmlspecialchars($image['thumbnail'] ?: $image['image']); ?>" class="d-block w-100" alt="Bild">
                </div>
            <?php endforeach; ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carousel-<?php echo $item['id']; ?>" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Vorherige</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carousel-<?php echo $item['id']; ?>" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Nächste</span>
        </button>
    </div>
<?php endif; ?>


                <!-- Veröffentlichungsdatum -->
                <small class="text-muted">Veröffentlicht am: <?php echo htmlspecialchars($item['created_at']); ?></small>
                
                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1): ?>
                        <form method="post" action="delete.php" style="margin-top: 10px;">
                            <input type="hidden" name="news_id" value="<?php echo $item['id']; ?>">
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Möchten Sie diesen Beitrag wirklich löschen?')">Beitrag löschen</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1): ?>
                <a href="file-upload.php" class="button-link">Hinzufügen</a>
            <?php endif; ?>
    </div>
    <footer class="bg-secondary text-white text-center p-3">
        <p>
        <a href="HilfeSeite_Pinar_Yalcin_Fazlioska_Enesa.html" class="text-white">Hilfe</a> |
        <a href="Impressum_Pinar_Yalcin_Enesa_Fazlioska.html" class="text-white">Impressum</a> |
        <a href="news.php" class="text-white">News</a>
                </p>
            <p>&copy; 2025 ViennaLux GmbH. Alle Rechte vorbehalten.</p>
        </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
