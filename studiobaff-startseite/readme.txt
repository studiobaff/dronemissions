=== studiobaff – Startseite (erstes Kapitel) ===

Zeigt auf www.studiobaff.com/ nur das erste Kapitel des neuen Auftritts:
Logo, „Wir machen Komplexes sichtbar.“, Einleitung, Bild, Fußzeile – ohne Menü.

- Alle anderen Seiten (Projekte, Impressum, Datenschutz …) bleiben, wie sie sind.
- Kein Theme-Wechsel nötig, Salient bleibt aktiv.
- Die Seite lädt keine Tracking- oder Cookie-Skripte und keine Google-Schriften
  (Schriften liegen im Plugin), daher erscheint dort auch kein Cookie-Banner.
- Angemeldet kann man die alte Startseite weiter ansehen: www.studiobaff.com/?alt
- Rückgängig: Plugin deaktivieren – die alte Startseite ist sofort wieder da.

Installation: Plugins → Installieren → Plugin hochladen → studiobaff-startseite.zip → Aktivieren.
Falls ein Cache-Plugin oder Server-Cache aktiv ist: danach Cache leeren.

Ab Version 1.1.0 – Aktualisieren ohne Zip:
Inhalt und Gestaltung lassen sich über die WordPress-Schnittstelle ändern
(POST /wp-json/wp/v2/settings, nur mit Administratorrechten, z. B. per Anwendungspasswort):
- sb_startseite_title  Seitentitel
- sb_startseite_desc   Kurzbeschreibung
- sb_startseite_css    CSS
- sb_startseite_body   HTML zwischen <body> und </body>
  Platzhalter: {{home}}, {{assets}}, {{v}}, {{email}}
Leerer Wert = eingebaute Fassung. Zurücksetzen: alle vier Werte leer speichern.
Ab 1.1.1: Falls der Server den Header „Authorization“ nicht an PHP weitergibt, wird ersatzweise
„X-Sb-Auth: benutzer:anwendungspasswort“ (nur REST) akzeptiert.
Das Anwendungspasswort kann jederzeit unter Benutzer → Profil → Anwendungspasswörter widerrufen werden.
Ab 1.1.2: Logo auch unter Windows dünn (Ersatzschrift Inter Tight Light, liegt im Plugin).

Ab 1.2.0 – Einrichtung des Child Themes ohne Serverzugang:
POST /wp-json/sb-startseite/v1/setup  {"args":[]} = Probelauf, {"args":["schreiben"]} = speichern.
Führt themes/studiobaff-child/tools/setup.php aus und gibt das Protokoll zurück. Nur Administratoren.
