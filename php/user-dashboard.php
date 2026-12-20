<?php
#session_start();
require 'dbaccess.php';
include 'navigation.php';

// Überprüfen, ob der Benutzer eingeloggt ist
if (!isset($_SESSION['user_id'])) {
    die("Zugriff verweigert. Bitte loggen Sie sich ein.");
}

?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Benutzer-Dashboard</title>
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
    <main>
        <h1>Willkommen, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
        <p>Hier können Sie Ihr Profil verwalten oder wichtige Aktionen ausführen.</p>

        <!-- Profil bearbeiten Link -->
        <a href="profil.php" class="btn btn-primary mt-3">Profil bearbeiten</a>

        <!-- Admin-Dashboard-Link (nur für Admins sichtbar) -->
        <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1): ?>
            <a href="admin-dashboard.php" class="btn btn-warning mt-3">Zum Admin-Dashboard</a>
        <?php endif; ?>
    </main>
    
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
