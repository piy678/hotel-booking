<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Startseite</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }

        .image-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
            width: 100%;
            padding: 20px 0;
        }

        .image-wrapper img {
            width: 100%;
            max-width: 1200px;
            height: auto;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 1s ease, transform 1s ease;
        }

        .image-wrapper img.fade-in-visible {
            opacity: 1;
            transform: translateY(0);
        }

        header,
        nav {
            width: 100%;
            background-color: #74726d;
            color: white;
        }

        header h1 {
            font-size: 4em;
            margin: 0;
            padding: 5px;
            text-align: center;
            font-family: Georgia, 'Times New Roman', Times, serif;
        }

        main {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            width: 100%;
        }

        footer {
            background-color: #74726d;
            color: white;
            text-align: center;
            padding: 10px 0;
        }

        .navbar-nav .nav-link {
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: #ffcc00;
        }
        .welcome-text {
            font-size: 1.5em;
            font-weight: bold;
            text-align: center;
            margin-bottom: 10px;
        }

        .welcome-line {
            width: 100%;
            max-width: 600px;
            height: 2px;
            background-color: #8d6d1d;
            margin: 10px auto;
        }
    
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }

        .image-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
            width: 100%;
            padding: 20px 0;
        }

        .image-wrapper {
            position: relative;
            width: 100%;
            max-width: 1200px;
            height: auto;
        }

        .image-wrapper img {
            width: 100%;
            height: auto;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 1s ease, transform 1s ease;
        }

        .image-wrapper img.fade-in-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .image-text {
            position: absolute;
            bottom: 10%;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0, 0, 0, 0.7);
            color: white;
            text-align: center;
            padding: 10px 20px;
            border-radius: 8px;
        }

        .image-text h3 {
            margin: 0;
            font-size: 1.5rem;
        }

        .image-text a {
            color: #ffcc00;
            text-decoration: none;
            margin-top: 10px;
            display: inline-block;
        }

        .image-text a:hover {
            color: #ffd633;
        }

        header,
        nav {
            width: 100%;
            background-color: #74726d;
            color: white;
        }

        header h1 {
            font-size: 4em;
            margin: 0;
            padding: 5px;
            text-align: center;
            font-family: Georgia, 'Times New Roman', Times, serif;
        }

        main {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            width: 100%;
        }

        footer {
            background-color: #74726d;
            color: white;
            text-align: center;
            padding: 10px 0;
        }
        .hidden {
            display: none;}
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <img src="logo.webp" alt="Logo" style="height: 40px; margin-right: 10px;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarToggleContent"
                aria-controls="navbarToggleContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarToggleContent">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="registration_Pinar_Yalcin_Fazlioska_Enesa.html" class="nav-link">Registrierung</a>
                    </li>
                    <li class="nav-item">
                        <a href="login_Pinar_Yalcin_Fazlioska_Enesa.html" class="nav-link">Login</a>
                    </li>
                    <li id="profile-link" class="hidden"><a href="profil.php">Profil</a></li>

                    <li id="logout-link" class="hidden"><a href="logout.php" onclick="logout()">Logout</a></li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <header>
        <h1>ViennaLux</h1>
    </header>

    <!-- Main Content -->
    <main>
        <div class="welcome-text">Willkommen!</div>
        <div class="welcome-line"></div>
        <p>Erleben Sie den Luxus und Komfort, den ViennaLux bietet. 
            Stöbern Sie durch unsere Angebote und entdecken Sie Ihre nächste unvergessliche Reise.</p>
            <div class="image-container">
                <div class="image-wrapper">
                    <img src="zimmer-standard-07-h2-hotel-wien-schoenbrunn-2400x1349.jpg" alt="Zimmer" class="fade-in">
                    <div class="image-text">
                        <h3>Elegante Zimmer</h3>
                        <a href="news.php">Mehr erfahren</a>
                    </div>
                </div>
                <div class="image-wrapper">
                    <img src="_lobby-hoxton-jp-immobilien.jpg" alt="Lobby" class="fade-in">
                    <div class="image-text">
                        <h3>Willkommen in unserer Lobby</h3>
                        <a href="reservations.php">Jetzt buchen</a>
                    </div>
                </div>
                <div class="image-wrapper">
                    <img src="fruehstueck.jpg" alt="Frühstück" class="fade-in">
                    <div class="image-text">
                        <h3>Ein köstlicher Start in den Tag</h3>
                        <a href="news.php">Mehr erfahren</a>
                    </div>
                </div>
            </div>
        <section class="reservation-section text-center my-5">
            <h2>Planen Sie Ihren Aufenthalt bei uns!</h2>
            <p>
                Erleben Sie unvergesslichen Komfort und außergewöhnlichen Service in unserem Hotel.  
                Mit nur wenigen Klicks können Sie Ihre Reservierung abschließen und sich auf eine wundervolle Zeit freuen.
            </p>
            <p>
                Egal, ob Sie eine Geschäftsreise, einen romantischen Urlaub oder einen Familienausflug planen – wir haben die perfekte Unterkunft für Sie.  
                <strong>Sichern Sie sich jetzt Ihr Zimmer und machen Sie Ihren Aufenthalt unvergesslich!</strong>
            </p>
            <a href="reservations.php" class="btn btn-primary btn-lg mt-3">Jetzt reservieren</a>
        </section>
    </main>

    <!-- Footer -->
    <footer>
        <p>
            <a href="HilfeSeite_Pinar_Yalcin_Fazlioska_Enesa.html" class="text-white">Hilfe</a> |
            <a href="Impressum_Pinar_Yalcin_Enesa_Fazlioska.html" class="text-white">Impressum</a> |
            <a href="news.php" class="text-white">News</a>
        </p>
        <p>&copy; 2025 ViennaLux GmbH. Alle Rechte vorbehalten.</p>
    </footer>

    <!-- JavaScript -->
    <script>
        // Fade-in Effect on Scroll
        function revealOnScroll() {
            const images = document.querySelectorAll('.fade-in');
            const windowHeight = window.innerHeight;

            images.forEach(image => {
                const imageTop = image.getBoundingClientRect().top;
                const imageVisible = 100;

                if (imageTop < windowHeight - imageVisible) {
                    image.classList.add('fade-in-visible');
                }
            });
        }

        window.addEventListener('scroll', revealOnScroll);
        revealOnScroll();
    </script>
   <script>
    document.addEventListener("DOMContentLoaded", () => {
        fetch("status.php")
            .then(response => response.json())
            .then(data => {
                const nav = document.querySelector("nav .navbar-nav");
                nav.innerHTML = ""; // Bestehende Navigation löschen
    
                if (data.loggedIn) {
                    // Benutzer ist eingeloggt
                    nav.innerHTML = `
                        <li class="nav-item">
                            <a class="nav-link" href="profil.php">Profil (${data.username})</a>
                        </li>
                         <li class="nav-item">
                                <a class="nav-link" href="reservations.php">Reservieren</a>
                            </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    `;
                } else {
                    // Benutzer ist nicht eingeloggt
                    nav.innerHTML = `
                        <li class="nav-item">
                            <a class="nav-link" href="login_Pinar_Yalcin_Fazlioska_Enesa.html">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="registration_Pinar_Yalcin_Fazlioska_Enesa.html">Registrierung</a>
                        </li>
                    `;
                }
            });
    });
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
