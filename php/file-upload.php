<?php
require 'dbaccess.php'; // Verbindung zur Datenbank
include 'navigation.php';

$error = "";
$success = "";

// Funktion zur Thumbnail-Erstellung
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $uploadDir = 'news/';
    $thumbnailDir = $uploadDir . 'thumbnails/';

    // Verzeichnisse erstellen, falls sie nicht existieren
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    if (!is_dir($thumbnailDir)) {
        mkdir($thumbnailDir, 0777, true);
    }

    try {
        // Beitrag in der Tabelle "news" speichern
        $stmt = $pdo->prepare("INSERT INTO news (title, content) VALUES (?, ?)");
        $stmt->execute([$title, $content]);
        $news_id = $pdo->lastInsertId();

        // Bilder hochladen und in der Tabelle "news_images" speichern
        if (!empty($_FILES['images']['name'][0])) {
            foreach ($_FILES['images']['tmp_name'] as $index => $tmpName) {
                if ($_FILES['images']['error'][$index] === UPLOAD_ERR_OK && file_exists($tmpName)) {
                    $fileType = mime_content_type($tmpName);
                    $fileExtension = pathinfo($_FILES['images']['name'][$index], PATHINFO_EXTENSION);
                    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

                    if (in_array($fileType, ['image/jpeg', 'image/png', 'image/gif']) && in_array(strtolower($fileExtension), $allowedExtensions)) {
                        $fileName = time() . "_" . basename($_FILES['images']['name'][$index]);
                        $targetFile = $uploadDir . $fileName;
                        $thumbnailFile = $thumbnailDir . $fileName;

                        // Originalbild speichern
                        if (move_uploaded_file($tmpName, $targetFile)) {
                            // Thumbnail erstellen
                            $thumbnailFile = 'thumbnails/' . $fileName;
                            if (createThumbnail($targetFile, $thumbnailDir . $fileName, 200, 200)) {
                                // Originalbild und Thumbnail in die Datenbank speichern
                                $stmt = $pdo->prepare("INSERT INTO news_images (news_id, image, thumbnail) VALUES (?, ?, ?)");
                                $stmt->execute([$news_id, $fileName, $thumbnailFile]);
                            }
                        }
                        
                    } else {
                        $error = "Nur Bilddateien (JPEG, PNG, GIF) sind erlaubt.";
                    }
                } else {
                    $error = "Fehler beim Hochladen der Datei.";
                }
            }
        }

        $success = "Beitrag erfolgreich erstellt!";
    } catch (PDOException $e) {
        $error = "Fehler: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    
    <title>Beitrag erstellen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<style>
         main {
        margin-bottom: 50px; /* Abstand zum Footer */
    }
    footer {
        background-color: #6c757d;
        color: white !important;
        text-align: center;
        padding: 10px 0;
       
    }

    body {
        margin: 0;
        padding: 0;
    }
        form {
            max-width: 500px;
            margin: 0 auto;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        input, textarea, button {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
        }
        button {
            background-color: #007BFF;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
      
    /* Standardfarbe der Links */
    .nav-link {
        color:rgb(20, 17, 7) !important; /* Weiß für alle Links */
    }

    /* Farbe beim Hover */
    .nav-link:hover {
        color: #ffcc00 !important; /* Gelb beim Hover */
    }

    /* Farbe für den aktiven Link */
    .nav-link.active {
        color:rgb(22, 17, 6) !important; /* Orange für den aktiven Link */
        font-weight: bold; /* Fett für bessere Sichtbarkeit */
    }
  
        .footer-link {
    color: black; /* Linkfarbe auf Schwarz setzen */
    text-decoration: none; /* Unterstreichung entfernen */
}

.footer-link:hover {
    color: gray; /* Grau beim Hover */
    text-decoration: underline; /* Unterstreichung beim Hover */
}

html, body {
    margin: 0;
    padding: 0;
    height: 100%; /* Vollbildhöhe */
}

</style>

<body>
    <!-- Header -->
    <header>

    </header>

    <!-- Main Content -->
    <main>
        <h1>Neuen Beitrag erstellen</h1>
        <?php if ($success): ?>
            <p style="color: green;"><?php echo htmlspecialchars($success); ?></p>
        <?php endif; ?>
        <?php if ($error): ?>
            <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <label for="title">Titel:</label>
            <input type="text" name="title" id="title" required>
            
            <label for="content">Inhalt:</label>
            <textarea name="content" id="content" rows="5" required></textarea>
            
            <label for="images">Bilder hochladen:</label>
            <input type="file" name="images[]" id="images" accept="image/*" multiple>
            
            <button type="submit">Beitrag speichern</button>
        </form>
    </main>

    <!-- Footer -->
    <footer>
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