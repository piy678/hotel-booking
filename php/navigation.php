<?php
session_start();
$current_page = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg navbar-secondary bg-secondary">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <img src="logo.webp" alt="Logo" style="height: 40px; margin-right: 10px;">
        </a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto" style="font-size: 0.9rem;"> <!-- Schriftgröße für alle Links -->
                <!-- Zeige "Registrierung" und "Login" nur, wenn der User nicht eingeloggt ist -->
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <?php if ($current_page !== 'registration_Pinar_Yalcin_Fazlioska_Enesa.html'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="registration_Pinar_Yalcin_Fazlioska_Enesa.html">Registrierung</a>
                        </li>
                    <?php endif; ?>
                    <?php if ($current_page !== 'login.php'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>

                <!-- Zeige "Profil" (mit Benutzername) und "Logout", wenn der User eingeloggt ist -->
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($current_page !== 'profil.php'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="profil.php">
                                Profil (<?php echo htmlspecialchars($_SESSION['username']); ?>)
                            </a>
                        </li>
                        <li class="nav-item">
                                <a class="nav-link" href="reservations.php">Reservieren</a>
                            </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
