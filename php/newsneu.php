<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
  <html>
  <head>
  <title>Auswerten</title>
  <link rel="stylesheet" href="css/main.css">
  </head>
  <body>
  <?php
error_reporting(E_ALL);
 # Wenn der Submit-Button nicht gedrückt wurde, wird man automatisch
 # auf die start.php weitergeleitet.
 if(!isset($_POST['submit']))
 {
   header('location: start.php');
   exit;
 }
          else
          {
            # Festlegung der Variablen aus dem POST-Formular
            $betreff = $_POST['betreff'];
            $betreff = htmlentities($betreff);
            $betreff = strtoupper($betreff);
            $text = $_POST['text'];
            $text = htmlentities($text);
            $text = str_replace("n", "<br>", $text);
           $verfasser = $_POST['verfasser'];
            $datum = date("d.m.Y");
            $zeit = date("H:i");
            # Die Variable $eintrag besteht aus den nachfolgenden Variablen
            $eintrag = "$betreff|$text|$verfasser|$datum|$zeit";
            if($text == "")
            {
              $datei = fopen("news.txt", "w+");
              fwrite($datei, $eintrag);
              fclose($datei);
              echo "<p id='phplink'>Der Inhalt wurde gelöscht.<br><a href='start.php' id='phpref'>Zurück zur Webseite!</a></p>";
            }
            else
            {
            # Die Datei, die als Datenbank dient, wird geöffnet
            # $eintrag wird geschrieben
              $datei = fopen("news.txt", "w+");
              fwrite($datei, $eintrag);
              fclose($datei);
              echo "<p id='phplink'>Der Eintrag wurde gespeichert.<br><a href='start.php' id='phpref'>Zurück zur Webseite!</a></p>";
            }
          }
 ?>
 </body>
 </html>