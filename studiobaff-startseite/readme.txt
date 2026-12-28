=== studiobaff – Startseite (erstes Kapitel) ===

Zeigt auf www.studiobaff.com/ nur das erste Kapitel des neuen Auftritts:
Logo, „Wir schaffen Bilder für Neues, Spezielles und schwer Fassbares – und machen es verständlich.“, Einleitung, Showreel, Galerie „Aktuelle Arbeiten“, Fußzeile – ohne Menü.

Showreel (ab 1.2.0, v3.1 ab 1.3.2): stumme Endlosschleife, 39 s, 22 Einstellungen, assets/reel-1080.mp4 (Desktop, ~8,3 MB)
und assets/reel-720.mp4 (Handy, ~7 MB), Standbild assets/reel-poster.jpg.
Lädt erst nach dem Seitenaufbau. Bei „Bewegung reduzieren“ (Betriebssystem) oder Datensparmodus
bleibt das Standbild stehen. Knopf unten links hält das Video an.
Neu schneiden: studiobaff-redesign/reel/reel.sh + schnitt-v2.json (Repo).

Galerie (ab 1.3.0): 10 Bilder in assets/galerie/ (je 80–290 KB, ab Bild 3 erst beim Blättern geladen),
Reihenfolge und Bildunterschriften in der Liste $gal oben in studiobaff-startseite.php.
Seitlich wischen, Pfeil-Knöpfe oder Pfeiltasten.

- Alle anderen Seiten (Projekte, Impressum, Datenschutz …) bleiben, wie sie sind.
- Kein Theme-Wechsel nötig, Salient bleibt aktiv.
- Die Seite lädt keine Tracking- oder Cookie-Skripte und keine Google-Schriften
  (Schriften liegen im Plugin), daher erscheint dort auch kein Cookie-Banner.
- Angemeldet kann man die alte Startseite weiter ansehen: www.studiobaff.com/?alt
- Rückgängig: Plugin deaktivieren – die alte Startseite ist sofort wieder da.

Installation: Plugins → Installieren → Plugin hochladen → studiobaff-startseite.zip → Aktivieren.
Falls ein Cache-Plugin oder Server-Cache aktiv ist: danach Cache leeren.
