# Hotel-Buchungsplattform

Webseite eines Hotels mit Online-Reservierung. Gäste können sich registrieren, Zimmer buchen und ihre Reservierungen verwalten. Administratoren pflegen Nutzer, Reservierungen und News.

## Funktionen

**Gäste**
- Registrierung und Login mit gehashten Passwörtern (`password_hash`)
- Zimmerbuchung mit Check-in, Check-out und Zimmertyp (Einzelzimmer, Doppelzimmer, Luxus Suite)
- Zusatzleistungen: Frühstück, Parkplatz, Haustiere
- Übersicht und Details der eigenen Reservierungen
- Profil bearbeiten und Passwort ändern

**Administratoren**
- Benutzer bearbeiten, aktivieren oder deaktivieren, Passwort zurücksetzen
- Reservierungen einsehen und deren Status ändern (Neu, Bestätigt, Storniert)
- News mit Bildern anlegen und löschen (inkl. automatisch erstellter Vorschaubilder)
- Zimmerverfügbarkeit befüllen

## Technik

- PHP (PDO für die Datenbankzugriffe)
- MySQL / MariaDB
- HTML, CSS, Bootstrap 5
- GD-Erweiterung für die Vorschaubilder

## Projektstruktur

```
├── database/
│   └── schema.sql             Datenbankstruktur (ohne Daten)
├── php/                       Alle PHP-Seiten und Logik
│   ├── dbaccess.example.php   Vorlage für die Datenbank-Verbindung
│   └── …
├── pictures/                  Bilder der Startseite
├── news/                      Hochgeladene News-Bilder
├── prototypes/                HTML-Entwürfe der Oberflächen
└── style.css                  Styling
```

## Installation (lokal mit XAMPP)

1. Repository klonen oder herunterladen und in den Ordner `htdocs` legen.
2. XAMPP starten (Apache und MySQL).
3. In phpMyAdmin eine Datenbank namens `projekt` anlegen.
4. Die Datei `database/schema.sql` in dieser Datenbank importieren.
5. Im Ordner `php/` die Datei `dbaccess.example.php` nach `dbaccess.php` kopieren. Dort Benutzername und Passwort für deine MySQL-Installation eintragen. Standard bei XAMPP ist `root` ohne Passwort.
6. Im Browser `http://localhost/<ordnername>/php/index.php` öffnen.

### Admin-Zugang einrichten

Die Datenbank enthält keine Zugangsdaten. Lege zuerst einen Nutzer über die Registrierung an. Danach setzt du in phpMyAdmin in der Tabelle `users` bei diesem Nutzer die Spalte `is_admin` auf `1`.

## Hinweise

- Die Datei `dbaccess.php` mit den echten Zugangsdaten gehört nicht ins Repository und steht in der `.gitignore`.
- Die Hotelfotos sind Platzhalter aus dem Projekt. Für den produktiven Einsatz müssen eigene oder lizenzfreie Bilder verwendet werden.

## Team

Projekt im Rahmen des Studiums an der FH Technikum Wien

- [Name 1] – [Anteil]
- [Name 2] – [Anteil]
- [Name 3] – [Anteil]
