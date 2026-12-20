<?php
session_start();
require 'dbaccess.php'; // Verbindung zur Datenbank

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    try {
        // Benutzer anhand der E-Mail suchen
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            // Überprüfen, ob der Benutzer aktiv ist
            if ($user['is_active'] != 1) {
                $error = "Ihr Konto ist deaktiviert. Bitte wenden Sie sich an einen Administrator.";
            } elseif (password_verify($password, $user['password'])) {
                // Benutzer ist aktiv und Passwort ist korrekt
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['is_admin'] = $user['is_admin'];

                // Weiterleitung basierend auf Admin-Status
                if ($user['is_admin']) {
                    header('Location: admin-dashboard.php');
                } else {
                    header('Location: user-dashboard.php');
                }
                exit();
            } else {
                $error = "Ungültige E-Mail-Adresse oder Passwort.";
            }
        } else {
            $error = "Ungültige E-Mail-Adresse oder Passwort.";
        }
    } catch (PDOException $e) {
        die("Datenbankfehler: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
     <!-- Bootstrap CSS -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    

<style>
     /* Navigation Styling */
     header{
    font-size: 10px;
}

nav {
            background-color:  rgba(141, 109, 29, 0.8); /* Dunkler Hintergrund */
            padding: 10px 0; /* Abstand um die Links */
            text-align: center; /* Zentrierte Links */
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


        html, body {
           
    margin: 0;
    padding: 0;
    height: 100%; /* Höhe des Fensters einnehmen */
    display: flex;
    flex-direction: column; /* Inhalt vertikal anordnen */


            margin-top: 0;
    padding-top: 0;
    width: 100%;
}

        form {
background-color: rgba(255, 255, 255, 0.218);
box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
opacity: 0.8; /* 80% Deckkraft */
    padding: 20px;
    border-radius: 10px; /* Abgerundete Ecken */
    width: 50%; /* Breite auf 50% der Seitenbreite setzen */
    max-width: 500px; /* Maximale Breite, um es auf großen Bildschirmen einzuschränken */
    min-width: 300px;
    text-align: left;
        }

        label {/*Das <label>-Tag ist ein HTML-Tag, das verwendet wird, um eine Beschriftung für ein Formular-Steuerelement bereitzustellen, 
            insbesondere für Eingabeelemente wie Textfelder, Kontrollkästchen, Radiobuttons usw.*/
            font-size: 16px;
            color: #333;
        }

        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[type="submit"] {
            background-color: #333;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            width: 100%;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover {
            background-color: #ffcc00;
        }
        header{
    font-size: 10px;
    background-color: rgba(141, 109, 29, 0.8);

}
main {
    flex: 1; /* Nimmt den verbleibenden Platz zwischen Header und Footer ein */
    padding: 20px;
    display: flex;
    justify-content: center; /* Zentriert den Inhalt horizontal */
    align-items: center; /* Zentriert den Inhalt vertikal */
}
</style>
</head>
<body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: rgba(141, 109, 29, 0.8);">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <img src="logo.webp" alt="Logo" style="height: 40px; margin-right: 10px;">
        </a>
        <ul class="navbar-nav ms-auto">
            <?php if (isset($_SESSION['username'])): ?>
                <!-- Zeigt den Namen des eingeloggten Benutzers an -->
                <li class="nav-item">
                    <span class="nav-link">Hallo, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                </li>
                <li class="nav-item">
                                <a class="nav-link" href="reservations.php">Reservieren</a>
                            </li>
                <!-- Logout-Button -->
                <li class="nav-item">
                    <form action="logout.php" method="post" class="d-inline">
                        <button type="submit" class="btn btn-secondary">Logout</button>
                    </form>
                </li>
            <?php else: ?>
                <!-- Login- und Registrierungslinks -->
                <li class="nav-item">
                    <a class="nav-link active" href="login.php">Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="registration_Pinar_Yalcin_Fazlioska_Enesa.html">Registrierung</a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</nav>


    <header>
        <h1>Login</h1>
    </header>

    <main>
        <form action="login.php" method="post">
            <div class="form-group row">
                <label for="email" class="col-sm-2 col-form-label">Email</label>
                <div class="col-sm-10">
                    <!-- Eingabefeld für E-Mail-Adresse -->
                    <input type="email" class="form-control" id="email" name="email" placeholder="E-Mail eingeben">
                </div>
            </div>
            <div class="form-group row">
                <label for="inputPassword" class="col-sm-2 col-form-label">Password</label>
                <div class="col-sm-10">
                    <!-- Eingabefeld für Passwort -->
                    <input type="password" class="form-control" id="inputPassword" name="password" placeholder="Passwort">
                </div>
            </div>
            <!-- Submit-Button -->
            <div class="form-group row">
                <div class="col-sm-10">
                    <button type="submit" class="btn btn-primary">Einloggen</button>
                </div>
            </div>
        </form>
    </main>
    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>


        <?php if (!empty($error)): ?>
            <div class="alert alert-danger mt-3">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
<?php
#
// Statische Daten
#$valid_username = "demo_user";
#$valid_password = "password123";

#if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 #   $username = $_POST['username'] ?? '';
  #  $password = $_POST['password'] ?? '';

   # if ($user['is_admin']) {
   #     echo "Admin erkannt! Weiterleitung zum Admin-Dashboard...";
    #    header('Location: admin-dashboard.php');
    #    exit();
   # } else {
   #     echo "Normaler Benutzer. Weiterleitung zum Profil...";
   #     header('Location: profil.php');
   #     exit();
   # }
    
//}
?>
<?php include 'footer.php'; ?>