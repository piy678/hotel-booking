<?php
session_start();

$title = "Startseite";
$email = isset($_SESSION['email']) ? $_SESSION['email'] : "Gast"; // Standardwert, falls nicht eingeloggt
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Startseite</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body {
            margin: 0;
            padding: 0;
            height: 100%; /* Gesamte Bildschirmhöhe */
            display: flex;
            flex-direction: column; /* Vertikale Anordnung */
        }

        main {
            flex: 1; /* Verfügbaren Platz einnehmen */
            display: flex;
            justify-content: center; /* Horizontale Zentrierung */
            align-items: center; /* Vertikale Zentrierung */
            text-align: center; /* Text zentrieren */
        }

        footer {
            background-color: #333333ca;
            color: white;
            text-align: center;
            padding: 10px 0;
            width: 100%;
        }

        nav {
            background-color: rgba(141, 109, 29, 0.8);
            padding: 10px 0;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <img src="logo.webp" alt="Logo" style="height: 40px; margin-right: 10px;">
            </a>
        </div>
    </nav>

    <main>
        <div>
            <h1>Willkommen!</h1>
            <?php if (isset($_SESSION['login_message'])): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($_SESSION['login_message']); ?>
                </div>
                <?php unset($_SESSION['login_message']); ?>
            <?php endif; ?>
            <p><?php echo htmlspecialchars($email); ?>, schön, dass Sie wieder da sind.</p>
            <a href="reservations.php" class="btn btn-primary btn-lg">Reservierung</a>
            <a href="logout.php" class="btn btn-danger btn-lg">Logout</a>
        </div>
    </main>

    <footer>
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
