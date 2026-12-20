<?php
session_start();
$success_message = $_SESSION['success'] ?? 'Registrierung erfolgreich!';
session_unset();
session_destroy();

include 'header.php';
include 'navigation.php';
include 'footer.php';

?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erfolg</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="alert alert-success text-center">
            <h2>Registrierung erfolgreich!</h2>
            <p><?php echo htmlspecialchars($success_message); ?></p>
            <p>Sie werden in wenigen Sekunden weitergeleitet...</p>
        </div>
        <div class="text-center mt-4">
            <a href="login_Pinar_Yalcin_Fazlioska_Enesa.html" class="btn btn-primary btn-lg">Zum Login</a>
        </div>
    </div>
    <script>
        setTimeout(function() {
            window.location.href = "login_Pinar_Yalcin_Fazlioska_Enesa.html";
        }, 5000);
    </script>
    <?php include 'footer.php'; ?>
</body>
</html>

