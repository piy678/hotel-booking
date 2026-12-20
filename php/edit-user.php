<?php
#session_start();
require 'dbaccess.php';



// Benutzerinformationen abrufen
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $user = $stmt->fetch();
}

// Benutzerinformationen aktualisieren
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $anrede = $_POST['anrede'];
    $name = $_POST['name'];
    $nachname = $_POST['nachname'];
    $username = $_POST['username'];
    $email = $_POST['email'];

    $stmt = $pdo->prepare("UPDATE users SET anrede = ?, name = ?, nachname = ?, username = ?, email = ? WHERE id = ?");
    $stmt->execute([$anrede, $name, $nachname, $username, $email, $id]);

    header("Location: admin-dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Benutzer bearbeiten</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Benutzer bearbeiten</h1>
        <form method="post">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($user['id']); ?>">

            <div class="mb-3">
                <label for="anrede" class="form-label">Anrede:</label>
                <input type="text" name="anrede" id="anrede" class="form-control" value="<?php echo htmlspecialchars($user['anrede']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="name" class="form-label">Vorname:</label>
                <input type="text" name="name" id="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="nachname" class="form-label">Nachname:</label>
                <input type="text" name="nachname" id="nachname" class="form-control" value="<?php echo htmlspecialchars($user['nachname']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="username" class="form-label">Benutzername:</label>
                <input type="text" name="username" id="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">E-Mail:</label>
                <input type="email" name="email" id="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>

            <button type="submit" class="btn btn-primary">Speichern</button>
        </form>
    </div>
</body>
</html>
