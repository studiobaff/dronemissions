# Handoff: studiobaff.com Redesign (Stand 16.12.2026)

## Ergebnis
- Klickbarer Entwurf: `index.html` + `img/` (in diesem Ordner), veröffentlicht als Artifact
  https://claude.ai/artifact/3WDGaiB6NfKhz7XnNDnBRk (privat)
- Konzept: große Typografie (Instrument Serif + Inter Tight), Weiß/Schwarz + ein Blau-Akzent,
  wenige starke Bilder, Projektverzeichnis (Jahr · Projekt · Kunde · Leistung) mit Filter,
  aufklappbaren Bildstreifen und Bildvorschau beim Darüberfahren.
- Aufbau Startseite: Headline → Hero-Bild → Statement (schwarz) → 7 Leistungen →
  4 ausgewählte Arbeiten → Projektverzeichnis → Kunden → Profil (25+) → Kontakt.
- Bilder: alle aus studiobaff.com (Projektseiten/Medienbibliothek), verkleinert.
- Kunden/Jahre: aus den „Client/Created“-Angaben der bestehenden Projektseiten.

## Stand 16.12. nachmittags
- Projektansicht (#p-…): Überblick Jahr/Kunde/Leistung/Bereich/Bilder, Vor/Zurück-Buttons + Pfeiltasten,
  Bilder randabfallend, Bildunterschrift klein darunter, Credit vertikal im Bild.
- DE/EN-Umschalter (Wörterbuch `EN` im Script; in WordPress später per Polylang/WPML).
- Logo Helvetica Regular.
- Projekte müssen inhaltlich neu aufgearbeitet werden: Verzeichnis zeigt nur Bestand von studiobaff.com
  (meist 2013–2023). Neue Projekte (SmugMug, Vimeo, Panoramen, Splats) fehlen noch – Liste vom Kunden nötig.

## Platzhalter / offen
- Art-O-Mat Plus (Museum der Moderne, 2026) und SuperSplat-Szene Ebenfurth ergänzt; Logo in Helvetica.
- Splat-Titel auf superspl.at lautet „ÖBB Ebenfruth Erstzbrücke v2.2“ – Schreibweise klären.
- Weitere Quellen noch nicht eingebunden: SmugMug (photoservice.studiobaff.com, Login),
  Vimeo (vimeo.com/user/4672990), Panoramatouren, SuperSplat-Profil.
  In der Cloud-Umgebung sind diese Hosts noch nicht freigegeben; SuperSplat-URL fehlt.
- Leistung „Grafik & Typografie“ neu ergänzt (Wunsch Dez. 2026) – 7 statt 6 Bereiche.

## Technischer Ist-Stand (live gelesen am 16.12.2026)
- WordPress 7.0.9, Salient 18.2.1, WPBakery (Salient) 8.7.3, Nectar Slider 1.7.8
- Portfolio-CPT nicht in der REST-API; 18 Einträge auf /projekte/ (Kategorien: architektur,
  design, photo, health, infrastruktur)
- `/wp-content/themes/salient-child/style.css` → 404 (Child-Theme evtl. anders benannt oder nicht vorhanden)

## Vorschlag Umsetzung in Salient
1. Vollbackup (Dateien + DB) beim Hoster, Salient/WPBakery aktualisieren, PHP-Stand prüfen.
2. Child-Theme mit eigenem CSS (Schriften, Farben, Abstände) – kein Theme-Wechsel nötig.
3. Portfolio-Kategorien neu: Infrastruktur, Fotografie & Drohne, 360° & Spatial, 3D & Animation,
   Web & Apps, Grafik & Design. Feld „Kunde“ + „Jahr“ als Projekt-Attribute.
4. Projektverzeichnis als kleiner Shortcode im Child-Theme (WP_Query auf `portfolio`),
   neue Projekte erscheinen automatisch. „Startseite“-Kategorie/Tag für kuratierte Auswahl.
5. Startseite mit WPBakery-Zeilen nachbauen (Nectar Slider entfällt), Entwurfsseite 3356 nutzen.

## Child-Theme (16.12.2026)
- Ordner `studiobaff-child/`, fertiges ZIP `studiobaff-child.zip` (Installation: siehe `studiobaff-child/README.md`).
- Lokal getestet (WP 7.3-alpha, PHP 8.3, Salient-Platzhalter): keine PHP-Fehler, Startseite, Verzeichnis-Filter,
  Projektansicht, Pfeiltasten, REST-Anlage von Projekten (201) funktionieren; Desktop + 390 px ohne Querscrollen.
- Nicht getestet: echtes Salient 18.2.1 (kommerziell, nicht verfügbar) → Live-Vorschau vor Aktivierung.
- `tools/setup.php` (WP-CLI, Probelauf ohne Argument, speichern mit `schreiben`): Felder, Galerien, Credits,
  neue Projekte als Entwurf, Startseite 3356 als Entwurf.

## 16.12.2026 abends
- Entwurf: Startseite in 5 Kapiteln als bildschirmfüllende Slides (Einrasten, Punkte-Navigation rechts),
  Unterseiten #leistungen, #projekte, #profil, #kontakt statt einer langen Seite.
- Teaser (schwarz, nur Logo/Headline/Footer): `teaser.html`, Artifact https://claude.ai/artifact/1ZYD6TnZ5yZjpmcyu5afqW,
  im Child-Theme als Vorlage `templates/page-teaser.php`.
- Offen: Kapitel-/Unterseitenstruktur ins Child-Theme übertragen (aktuell dort noch eine lange Startseite).

## 16.12.2026 spätabends – Kapitel im Child-Theme (v1.1.0)

- Neu: `[sb_slide]` (WPBakery-Container „Kapitel (Slide)“), `[sb_teaser]`, `[sb_pagetitle]`, `[sb_contact ton="akzent" adresse="ja"]`.
- Kapitelpunkte + Einrasten per JS (`assets/js/studiobaff.js`), `scroll-padding-top` = Salient-Headerhöhe.
- `tools/setup.php` legt Startseite (5 Kapitel) und vier Unterseiten-Entwürfe an (Merkmal `_sb_setup`), bestehende Seiten bleiben unberührt.
- Akzentfarbe im Customizer (`sb_accent`), Textfarbe darauf automatisch.
- Lokal getestet: 1440 und 390 px, keine JS-/PHP-Fehler, kein seitliches Scrollen.
- **Farbe entschieden: Schwarz/Weiß** (16.12.). Standard-Akzent #111111, Hover in Grau (`--sb-hl`), Vorschau und Theme 1.1.1 umgestellt. Varianten-Bild `farbvarianten.png` bleibt zum Vergleich.

## Projektsammlung (16.12.2026 abends)
- `projekte-sammlung.md` – Prüftabelle: 18 neue Projekte aus Vimeo (gruppiert, Doppel/Rohmaterial markiert),
  Ergänzungen zu bestehenden Projekten, offene Fragen pro Projekt.
- `studiobaff-child/tools/projekte-neu.json` – ein Objekt pro Zeile (slug, titel, jahr, kunde, leistung, kategorien,
  beschreibung, video, videos_weitere, embed, link, featured, bestaetigt, quelle, offen, thumbnail).
  Alle Einträge stehen auf `"bestaetigt": false`, bis Florian die Tabelle geprüft hat.
- `tools/setup.php` Schritt 4b: legt bestätigte JSON-Einträge als Entwurf an (`alle` = auch unbestätigte),
  füllt nur leere Felder, setzt Vimeo-Vorschaubild als Beitragsbild. Neue Kategorie `event` (Event & Livestream).
  Weitere Videos landen in `_sb_videos_weitere` (wird im Theme noch nicht angezeigt).
- Kunde-Schreibweise: „Endkunde / Partner“ mit kurzen Anzeigenamen (ÖBB-Infrastruktur / Geoconsult, ÖBB-Infrastruktur / ostertag ARCHITECTS). Geoconsult = Geoconsult Wien ZT Ges.m.b.H., meist Partner für ASFINAG, ÖBB-Infrastruktur, APG. Kundenliste „Für“ in setup.php aktualisiert. Schritt 4c überschreibt alte Kundennamen im Feld `_sb_kunde` aller Projekte (Probelauf zeigt alt → neu); alte Namen im Seiteninhalt werden nur gemeldet.
- Regel: Kunde/Jahr nur aus Quelle; Jahr = Vimeo-Upload-Jahr (ÖSGI: Event 25.6.2011 laut Beschreibung).
- SmugMug: photoservice.studiobaff.com ist erreichbar, zeigt öffentlich aber keine Galerien. Login wird nicht
  über Claude gemacht (keine Passwörter). Offen: Galerieliste von Florian (Export/Screenshot von Organize oder Share-Links).
- Bahnhof Hall (`oebb-bahnhof-hall`) existiert online, fehlt aber in `setup.php`.
- Prüfformular mit Häkchen/Dropdowns: `projekte-pruefen.html`, als Artifact https://claude.ai/artifact/9sPfkaXLs9C2W5kdsG6qNH (privat); Antworten per „kopieren“ in den Chat. Checkliste: `projekte-checkliste.md`. Firmennamen geprüft (Sammlung Abschnitt F, IBV → IVB).
- `kunden-alte-seite.md`: 121 Kunden aus „Unsere Kunden“ der alten Startseite (Bio Wipptal = Kunde, ÖSGI = Soka Gakkai, Geoconsult Wien bestätigt).
- Kunden: Startseite zeigt Auswahl mit Link „Alle Kunden →“ (/kunden/); neue Seite „Kunden“ (setup.php Schritt 5b, Entwurf) mit 123 Namen alphabetisch, kleinere Schrift (`[sb_clients alle="1"]`). Schreibweisen-Vorschlag alt → neu in `kunden-alte-seite.md`, unsichere Namen dort markiert.
- Prüfformular-Antworten 17.12. übernommen: 17 Projekte (12 bestätigt); Nationalpark-Karte → S1 Lobau, Pottendorfer Zeitraffer → Ebreichsdorf (setup.php `weitere`), Gossensass nicht zeigen; neu: IVB-Panoramatour, Netz-NÖ-Fotomontagen; Bahnhof Hall in setup.php.
- Noch offen: Panoramatouren, weitere SuperSplat-Szenen, Projekte 2024–2026 ohne Online-Medien.

## 17.12.2026 – Projekte übernommen, Startseite „erstes Kapitel“
- Branch `claude/beautiful-euler-nfjrq2` (Projektsammlung) in diesen Branch gemergt. In `projekte-neu.json` die 8 Projekte mit „alles beantwortet – Häkchen fehlt“ auf `bestaetigt: true` gesetzt (jetzt 12 bestätigt). Offen bleiben: Lauterach (Video 2023?), Athesia (Kurztext), freie Zeitraffer (zeigen?), IVB, Netz NÖ; Stockerau ohne Leistung.
- Vorschau: 27 Projekte (11 neue mit Vimeo-Film und Vorschaubild `img/v-*.jpg`), Filter „Event & Livestream“, Sortierung nach Endjahr, Kundennamen vereinheitlicht. Englische Texte der neuen Projekte fehlen noch.
- Neu: Plugin `studiobaff-startseite/` (+ ZIP). Ersetzt nur die Startseite durch das erste Kapitel ohne Menü, ohne Theme-Wechsel, ohne Tracking-Skripte. Deaktivieren = alte Startseite zurück. Lokal getestet (1440/390, keine Fehler). Vorschau-Artifact „studiobaff – Startseite (erstes Kapitel)“.
- Online: noch nicht. Kein Zugang zur Live-Seite; Installation muss Florian machen (Plugin hochladen und aktivieren, vorher Backup).

## 17.12.2026 vormittags – Vorschaubilder aus den Filmen (erledigt)
- ÖSGI: nur Standbild, kein Video (Vorschau + projekte-neu.json erledigt).
- Vimeo-Token liegt als Network secret für api.vimeo.com in der Umgebung (nicht im Repo). Damit Download-Links der eigenen Videos lesbar.
- Vorgehen: pro Film 12 Bilder per ffmpeg (Seek in der 1080p-Datei, kein Komplettdownload) → Kontaktbogen → Florian wählt → `img/v-*.jpg` ersetzen, Thumbnail-URLs in projekte-neu.json.
- Erledigt: Kontaktbögen je Film (A–L) in `studiobaff-redesign/auswahl/`, gewählt: Spange J, Lienz B, Lustenau J, Lobau E, APG t=32s (ohne Untertitel), Stockerau A (Balken entfernt), GZWS H, Mafraq C, Hennersdorf K, ÖSGI D (nur 360p vorhanden, Original-Quelle bei Vimeo nicht abrufbar). Wipptal, For Forest, Ebreichsdorf, Wampersdorf unverändert.
- Theme: `tools/vorschaubilder/<slug>.jpg` – setup.php nimmt diese zuerst als Beitragsbild.

## 17.12.2026 – Lauterach dazu, freie Zeitraffer weg (erledigt)

- `haltestelle-lauterach`: bestätigt, Jahr 2013–23, Leistung „3D-Animation, Drohne“. Film 2013 (vimeo 63314440) + Luftaufnahmen 2023 (vimeo 813141102, in `videos_weitere`).
- Bilder: `img/lauterach.jpg` (Standbild aus Film 2023) und `img/v-lauterach.jpg` (Rendering aus Film 2013); Vorschaubild für WP: `tools/vorschaubilder/haltestelle-lauterach.jpg`. Kontaktbögen: `auswahl/lauterach.jpg`, `auswahl/lauterach23.jpg`.
- `freie-zeitraffer`: bleibt unbestätigt, offen = „Nicht zeigen“ → setup.php legt es nicht an.
- Prototyp: 28 Projekte, EN-Texte ergänzt.
- Statement neu (Florian, 17.12.): „Wir schaffen Bilder für Neues, Spezielles und schwer Fassbares – und machen es verständlich.“ EN: „We create images for the new, the special and the hard to grasp – and make it understandable.“ (Prototyp + setup.php)
- Nachtrag: Lauterach auf Wunsch getrennt → `haltestelle-lauterach` (2013, 3D-Animation, Film 63314440) und `haltestelle-lauterach-luft` (2023, Drohne/Fotografie, Film 813141102). Kunde des Luft-Projekts: ÖBB-Infrastruktur (bestätigt). Prototyp: 29 Projekte.

## 17.12.2026 – Showreel 2026 (in Arbeit, Branch `claude/adoring-meitner-rqybum`)
- Florian: „Verbindungsbahn“ = **VBB** (Vimeo-Ordner VBB_2025, Bürgerinfo-Filme 2025/26, privat/unlisted), nicht Wientalquerung 2018.
  Auswahl „Reel 2026“, 30 s, Video bevorzugt (Galerie evtl. zusätzlich), zusätzlich eine Fassung mit Musik (Musik liefert Florian).
- Vimeo-Konto hat 280 Videos (viele unlisted): u. a. VBB_2025, Ersatzbrücke Ebenfurth Okt 2026, Ebenfurth Feb 2026, Wunderlgasse W15 (Dez 2026).
- Arbeitsordner: `studiobaff-redesign/reel/` (Schnittliste `schnitt.json`, Skript `reel.sh`).
- **v1 fertig**: 30,4 s, 13 Einstellungen à 2,8 s, Überblendung 0,5 s, stumm, ohne Text, kein Rohmaterial.
  Reihenfolge: Ersatzbrücke Ebenfurth 2026 → VBB → Ebenfurth Nacht → VBB → Brückenverschub 2026 → Zeitraffer Feb 2026 →
  Wunderlgasse (von Florian freigegeben 17.12.) → Flughafenspange 2023 → Ebreichsdorf FPV 2023 → Lauterach Luft 2023 →
  Stockerau 2022 (Balken weggeschnitten) → APG 2021 (Footage Collection, ohne Untertitel) → Ebenfurth Abendlicht.
  Fenster so gelegt, dass keine Einblendungen/harten Schnitte drin sind (scdet geprüft).
- Dateien: `studiobaff-startseite/assets/reel-1080.mp4` (7,2 MB, 2-pass 1,9 Mbit/s, faststart), `reel-720.mp4` (5,4 MB), `reel-poster.jpg`.
  Neu bauen: `reel/reel.sh <arbeitsordner> [ohne=6]` (z. B. ohne Wunderlgasse), danach Web-Kodierung wie in `reel/README.md`.
- Einbettung: Plugin studiobaff-startseite **1.2.0** (Video statt hero.jpg, Quelle per JS: ≤900 px → 720p; bei
  prefers-reduced-motion/Save-Data nur Poster; Pause-Knopf). Child-Theme **1.2.0**: `[sb_hero video="ID/URL" video_mobil="…" poster="…"]`.
  ZIPs neu gebaut. Lokal getestet (Playwright 1440/390): Video spielt, keine JS-Fehler, kein Querscrollen.
- Vorschau-Artifact „studiobaff – Showreel 2026 (Vorschau)“: https://claude.ai/artifact/BYvmxaezmdcfWHZSb7CGGX (privat),
  Seite `reel/vorschau.html` (+ Galerie-Alternative als Wischleiste, Bilder in `reel/galerie/`).
- **Abgenommen**: Reel v1 von Florian freigegeben (Stand im Branch = finale stumme Fassung für die Startseite).
- Offen: Musikfassung (Track von Florian, lizenziert – nicht Artlist aus den Filmen);
  Bildschirmaufnahmen Art-O-Mat/Splat für das Reel.

## 28.12.2026 – Galerie als Shortcode (Child-Theme 1.3.0)
- `[sb_galerie ids="…" titel="…" rechts="…" link="…" ton="weiss|schwarz|grau"]`, WPBakery-Element „Galerie (Wischleiste)“ (attach_images).
  Wischleiste mit Scroll-Snap, Pfeil-Knöpfe (am Rand deaktiviert) + Pfeiltasten (blockieren dabei die Projekt-Pfeilnavigation nicht global),
  Bildunterschrift/Credit aus der Mediathek, ab Bild 3 lazy. Ungültige IDs werden übersprungen.
- Außerdem: sb_hero-Felder video / video_mobil / poster jetzt auch im WPBakery-Element.
- Getestet mit PHP-Stubs + Playwright (1440/390): blättern per Klick/Taste, keine JS-Fehler, kein Querscrollen. Nicht in echtem WordPress getestet.
- Noch nicht auf einer Seite eingesetzt: Bilder (z. B. `reel/galerie/r00–r05.jpg`) in die Mediathek laden, IDs in den Shortcode.

## 28.12.2026 – Galerie unter dem Reel (Plugin studiobaff-startseite 1.3.0)
- Unter dem Showreel: Abschnitt „Aktuelle Arbeiten“ als Wischleiste mit 10 Bildern (Ebenfurth 2026, VBB 2026, Brückenverschub 2026,
  Art-O-Mat Plus 2026, Flughafenspange 2023, Ebreichsdorf 2023, Lauterach 2023, Stockerau 2022, APG 2021), Bildunterschrift „Projekt · Jahr“.
  Bilder in `studiobaff-startseite/assets/galerie/` (max. 1440 px), Liste `$gal` im Plugin. Eigenständig, braucht das Child-Theme nicht.
- Erster Bildschirm bleibt Headline + Reel (main min-height 100svh − Header), Galerie folgt beim Scrollen, danach Fußzeile.
- Getestet (PHP-Stubs + Playwright 1440/390): Video läuft, Blättern per Klick/Taste, keine 404/JS-Fehler, kein Querscrollen. ZIP neu.

## 28.12.2026 – Reel v2 in Vorbereitung (offen)
- Wünsche Florian: APG andere Einstellungen; Wunderlgasse mehr Details (2–3 Einstellungen); „Park&Ride der Zukunft“ dazu.
- „Park&Ride der Zukunft“ = 3D-Film im Vimeo-Ordner „stockerau“: 748758884 (Sept. 2022), 768173030 „²“ (Nov. 2022, 6:55),
  860969942 „P&R Stockerau_2023.1“ (47 s). Gehört zu `anschlussstelle-stockerau-mitte`. Untertitel unten links → nur Stellen ohne Text (z. B. 2:40, 4:30, 6:35 in 768173030).
- Wunderlgasse: Homepage-Fassung 1251745891 hat „WUNDERDORF“-Logo im Bild (Nacht nur dort) → nicht nehmen ohne logofreie Quelle.
- Auswahl-Artifact „Showreel – Einstellungen wählen“: https://claude.ai/artifact/MxQy4ajxF6mrHd8GRufRjE (Kürzel P0–P3, A0–A3, W0–W5).
- Problem 28.12.: api.vimeo.com antwortet 401, obwohl das Network secret in der Umgebung steht → Token neu speichern lassen.
  Standbilder gehen über den Vimeo-Connector (get_video_frame), Video-Downloads dafür aber nicht.
- Auswahl Florian 28.12.: P0, P2, P3 · A0, A2, A3 · W0, W2, W3, W5 → `reel/schnitt-v2.json` (20 Einstellungen à 2,0 s, Überblendung 0,4 s ≈ 32 s).
  W5 (Nacht) nur aus der Homepage-Fassung mit Logo → Bildausschnitt so gewählt, dass das Logo oben links wegfällt (≈ 13 % Zoom); prüfen.
  Bauen: `SCHNITT=reel/schnitt-v2.json XF=0.4 reel/reel.sh <ordner>`.
- (erledigt 28.12.) Blocker: Proxy meldet „upstream auth failed: connection Vimeo API Token (mit Edit)“ → gespeicherter Token wird von Vimeo abgelehnt
  (auch nach Neuspeichern über das Formular). Neuer Token nötig (developer.vimeo.com → App → Token mit Scopes public, private, video_files).
- **Reel v2 geschnitten** (28.12.): 32,4 s, 20 Einstellungen, alle ohne Einblendung/harten Schnitt geprüft (W5 auf 40,64 s, A3 auf 67,0 s verschoben).
  Dateien `reel/v2/reel-1080.mp4` (7,6 MB), `reel-720.mp4` (5,8 MB), `reel-poster.jpg`; Vorschau-Artifact aktualisiert (Version „Reel v2“).
  Plugin enthält noch **v1** – nach Abnahme die drei Dateien nach `studiobaff-startseite/assets/` kopieren, Version 1.3.1, ZIP neu.
- Vimeo-Token: Florian hat einen Token in den Chat kopiert – nicht verwendet; ihm geraten, ihn zu widerrufen. Danach funktionierte der Zugang über das Formular.
- **Reel v3** (28.12.): Wünsche Florian umgesetzt – Flughafenspange länger (3,6 s, Grundwasser-Pfeile statt abgebrochener Spundwand-Bewegung),
  neu P4 Überkopfanzeige (860969942 @22,4 s, „ab 7:02 · 721 Frei · 10 Frei“, A22-Schild weggeschnitten),
  Schluss = Kran am Abend im Sonnenuntergang (Footage Collection 1246854151 @286,6 s, 3 s). 21 Einstellungen, 37,4 s, 7,9 / 6,6 MB.
  Dateien in `reel/v2/` (Name bleibt), Schnittliste `reel/schnitt-v2.json`, Vorschau-Artifact Version „Reel v3“. Plugin weiter v1 bis zur Abnahme.
- Footage Collection Ebenfurth Okt. 2026 (1246854151, 6 min, ohne Texte) ist die beste Quelle für weitere Ebenfurth-Motive (Ballast laden ca. 86–100 s).
- Material auf Florians Rechner (G:\ÖBB\Ebenfurth\Video\delivery\…) ist aus der Cloud nicht erreichbar; Aufgabe „Ebenfurth-Kranmaterial von G: fürs Showreel aufbereiten“
  als lokale Sitzung vorgeschlagen (legt Clips in `reel/lokal/`). Nachricht an lokale Sitzung 0e3633c2-… nicht zustellbar (lokale Sitzungen von hier nicht adressierbar).
- **28.12. Reel v3 abgenommen** (Florian). Plugin `studiobaff-startseite` **1.3.1**: assets/reel-1080.mp4 (7,9 MB), reel-720.mp4 (6,6 MB), reel-poster.jpg = v3;
  readme ergänzt, ZIP neu (~17 MB). Getestet mit PHP-Stubs + Playwright (1440/390: Video spielt, Galerie direkt darunter, keine Fehler).
  Installation durch Florian (vorher Backup; Cache leeren – Dateien tragen ?v=1.3.1).
- Offen: Musikfassung (lizenzierter Track von Florian), Bildschirmaufnahmen Art-O-Mat/Splat, Kranmaterial von G: (lokale Sitzung, `reel/lokal/`),
  im Chat gezeigten Vimeo-Token widerrufen.
- **Reel v3.1** (28.12.): neu Einstellung 7 „Kranaufbau“ (Footage Collection 1246854151 @86,4 s, 2,4 s, Eisele-Kran + Ballast-Lkw von oben, ohne Text).
  22 Einstellungen, 39,4 s, 8,3 / 7,0 MB in `reel/v2/`, Vorschau „Reel v3.1“. → abgenommen, **Plugin 1.3.2** enthält v3.1 (ZIP ~18 MB, getestet 1440/390, keine Fehler). Installation durch Florian, danach Cache leeren.
- 28.12.: **Plugin 1.3.2 live** auf studiobaff.com (sb-deploy/v1/status), Startseite liefert reel-1080.mp4?v=1.3.2 mit 8 297 680 Bytes = v3.1. Deploy künftig: `./deploy.sh plugin studiobaff-startseite` (Skript auf Branch claude/beautiful-euler-nfjrq2).
## 17.12.2026 mittags – Vimeo-Gesamtbestand, Antworten Florian (Branch claude/beautiful-euler-nfjrq2)
- Branch `claude/amazing-gauss-dawesj` hier hineingemergt (dort ist der Hauptstand). Art-O-Mat-Screenshot neu (alle Bilder geladen, ohne schwarze Lücke, ohne heikles Archivmotiv), auch im Artifact „studiobaff – Entwurf 2026“ ersetzt.
- Vimeo-API (Token als Network secret) liefert **280 Videos** (51 öffentlich, 136 nicht gelistet, 64 nur ich …): `vimeo-bestand-alle.md` mit automatischer Zuordnung. Florian: „nicht gelistet“ darf gezeigt werden.
  Neue Projektkandidaten: Verbindungsbahn Bürgerinfo 2025–26 (26 Videos), Ebenfurth Ersatzbrücke 2026 (20, zum Splat-Projekt), Abbruch Brücke Werkskanal 2026, Park-and-Ride der Zukunft 2022–23 (Stockerau), APG 380-kV-Ersatzneubau 2017, Semmering-Basistunnel 2015, Donaubrücke Mauthausen 2022, ÖBB B60 Unterführung 2021, MAMUZ 2019, Mestiachala 360° 2018; unklar: W15 (Dez 2026), HFG „NS – Warum“, GA WVZ, Zeitraffer OA/NZ. Private Videos (Schule/Familie/Konzerte, SGI intern) markiert.
- Antworten Florian eingetragen: Stockerau = Lokalaugenschein/Drohne als Vorleistung für Park-and-Ride der Zukunft; Lauterach + Fotodoku auf SmugMug (3D vs. Realität); AthesiaIC = Impulsworkshop (bestätigt); freie Zeitraffer zeigen, mit Ortsangabe (bestätigt); IVB = Panoramatour zur Linie nach Rum (Ort prüfen); Netz NÖ = Fotomontagen Strommasten für Anrainer, UVP-Vorbereitung. 16 von 18 bestätigt.
- SmugMug: nur über lokale Sitzung mit Florians angemeldetem Browser (Vorschlag „SmugMug-Archiv durchgehen“); Showreel als eigene Sitzung vorgeschlagen.
- Startseiten-Plugin: Überschrift wieder „Wir machen Komplexes sichtbar.“ (Florian: erster Satz war besser). Der neue Satz „Wir schaffen Bilder …“ bleibt nur als zweites Kapitel (Statement) im Prototyp/Theme. Plugin-Version 1.0.1.
- Lead-Text: „räumliche Erfassung“ → „Spatial Capture“ auch auf Deutsch (Prototyp, setup.php, Plugin 1.0.2).
- „Handel“ aus der Zeile „Infrastruktur · Architektur · Kultur“ entfernt (DE/EN, Prototyp, setup.php, Plugin).

## 17.12.2026 mittags – Startseiten-Plugin ist live

- Florian hat `studiobaff-startseite` 1.0.2 auf www.studiobaff.com installiert und aktiviert.
- Geprüft (Desktop 1440 + Handy 390): neue Startseite wird ausgeliefert, kein Menü, Schriften laden, keine Fehler, keine 4xx, kein seitliches Scrollen.
- Impressum `/impressum/` → 200. Datenschutz `/datenschutzerklaerung/` → 301 auf `/about-2/datenschutzerklaerung/` (funktioniert, Link könnte direkt gesetzt werden).
- Rückweg: Plugin deaktivieren.

## 17.12.2026 nachmittags – offene Projekte recherchiert (Vimeo)

- Stockerau: Film 736902942 ist eine reine 4K-Drohnenaufnahme (29 s) → Leistung „Drohne, Luftaufnahmen“ als Vorschlag eingetragen (JSON + Prototyp). Bestätigung offen.
- Athesia: Serie „AthesiaIC“ 0–10 (11 Filme, 15.03.2016). Intro-Titel: „Final Pitch Presentation – Athesia Digital Innovation Camp“, Logo „what a VENTURE“ im Bild. Titel/Text als Vorschlag, bleibt unbestätigt; Ort fehlt.
- IVB und Netz NÖ: auf Vimeo nichts gefunden (Suche IVB, Innsbruck, Netz, EVN, Umspannwerk, Geoconsult, panorama). Braucht Angaben von Florian.
- Logo: font-weight 300 (Helvetica Neue Light auf Mac/iOS) + antialiased, überall (Prototyp, Teaser, Plugin 1.0.3, Child Theme). Wo keine Light-Variante existiert (Windows/Arial), bleibt Regular.

## 17.12.2026 – Abgleich der beiden Sitzungen (Branch claude/beautiful-euler-nfjrq2)
- `claude/amazing-gauss-dawesj` (inkl. Logo Light, Plugin 1.0.3) hier hineingemergt. In `projekte-neu.json` gelten Florians direkte Antworten vor den Vimeo-Vorschlägen; Athesia = Titel „Athesia Digital Innovation Camp“ (aus Intro-Film) + Florians Beschreibung „Impulsworkshop“ + 11 Filme, bestätigt; Stockerau = Lokalaugenschein/Drohne als Vorleistung für „Park-and-Ride der Zukunft“, Kategorien infrastruktur+photo; freie Zeitraffer bestätigt (mit Ort).
- **Für die andere Sitzung:** bitte diesen Branch (`claude/beautiful-euler-nfjrq2`) vor der nächsten Änderung an `projekte-neu.json` hineinmergen – sonst gehen Florians Antworten von 17.12. mittags verloren.
- Logo unter Windows: Helvetica Light fehlt dort (Arial Regular). Getesteter Vorschlag, nicht übernommen: Fallback `"Inter Tight"` mit Gewicht 300 vor Arial (Google-Font-Link um 300 erweitern; Plugin-Schriftdatei deckt nur 400–600 ab).
- Haus-Symbol (Linien-Icon, 22 px) vor dem Logo: Prototyp, Teaser, Plugin, Child Theme (Salient-Header per CSS-Maske `#header-outer #logo::before`). Florian wollte es ausdrücklich.
- Fußzeile kleiner: 12 px, Padding 12/14 px (Plugin 1.0.4, Teaser, Prototyp).

## 17.12.2026 – Startseiten-Plugin 1.1.0: Update über REST

- Live lief nach Florians Upload noch 1.0.2 (auch ungecacht) → Upload hat die Version nicht ersetzt.
- 1.1.0: CSS und Body als eingebaute Fassung + Einstellungen `sb_startseite_title|desc|css|body` (show_in_rest, nur manage_options). Leer = eingebaut. Platzhalter {{home}} {{assets}} {{v}} {{email}}. Meta `generator` zeigt die Version.
- Lokal getestet: Standard-Ausgabe = 1.0.4 (Haus-Symbol, Light-Logo, kleine Fußzeile); REST-Update mit Anwendungspasswort ändert Titel/CSS/Body; Zurücksetzen auf leer funktioniert; ohne Login 401.
- Nächster Schritt: Florian installiert 1.1.0 (Version ersetzen!), legt Anwendungspasswort an, hinterlegt es per sicherem Formular für Host www.studiobaff.com (Basic Auth). Danach spielt Claude Änderungen selbst ein.
- SSH/SFTP (studiobaff.com:22, FTP 21) ist aus dieser Umgebung nicht erreichbar (connection refused); Zugangsdaten dafür lassen sich hier auch nicht sicher hinterlegen.
- Live-Test: Anmeldung per Anwendungspasswort scheitert – auch absichtlich falsche Basic-Auth-Daten ergeben `rest_not_logged_in` statt `invalid_username` → der Server (nginx/PHP) gibt den Header „Authorization“ nicht an WordPress weiter.
- 1.1.1: Ersatz-Header `X-Sb-Auth: benutzer:anwendungspasswort` (auch „Basic <base64>“), nur für REST-Anfragen, geprüft mit `wp_authenticate_application_password`. Lokal getestet: richtig → Zugriff, falsch/ohne → 401.
- Danach Zugangsdaten neu im sicheren Formular hinterlegen: Host www.studiobaff.com, Header `X-Sb-Auth`, ohne Präfix, Wert `benutzer:anwendungspasswort`.
- 17.12.: Zugang über X-Sb-Auth funktioniert live (GET /wp/v2/settings liefert sb_startseite_*). Alle vier Werte leer = eingebaute Fassung 1.1.1.

## 17.12.2026 – Einrichtung der ganzen Website vorbereitet

- Plan (Florian: „Ja vorbereiten“): Backup + Updates → Florian lädt `studiobaff-child.zip` (NICHT aktivieren) und `studiobaff-startseite.zip` 1.2.0 hoch → Claude Probelauf → nach OK „schreiben“ (alles Entwurf) → Florian prüft in Live-Vorschau → Theme aktivieren, Plugin zurücknehmen.
- Plugin 1.2.0: REST-Route `POST /wp-json/sb-startseite/v1/setup` (`args`: schreiben, alle) führt `tools/setup.php` des Child Themes aus; WP-CLI-Ersatz in `includes/wp-cli-shim.php` sammelt das Protokoll. Lokal getestet (Probelauf 82 Zeilen, ohne Login 401).
- Risiko: Schreiblauf lädt Vorschaubilder → bei kurzem PHP/nginx-Timeout ggf. mehrmals ausführen (setup.php überspringt Vorhandenes).

## 17.12.2026 nachmittags – Schreiblauf live ausgeführt

- Florian: „Ohne Backup starten“. Schreiblauf über `POST /wp-json/sb-startseite/v1/setup` mit `schreiben`: 37 s, ohne Fehler. Protokoll: `schreiblauf-live-2026-12-17.txt`.
- Angelegt: 4 Kategorien (2 umbenannt), 16 Projekte als Entwurf, Seiten-Entwürfe 3356 (Home), 3397 Leistungen, 3398 Projekte, 3399 Profil, 3400 Kontakt – Neu 2026, 3401 Kunden.
- Achtung: Es gab schon ältere Entwürfe „Leistungen – Neu 2026“ (3357) und „Profil – Neu 2026“ (3358) ohne `_sb_setup`-Markierung → jetzt doppelt. Nicht gelöscht; Florian entscheiden lassen.
- Danach Florian: „ÖBB Infra nicht länger“ → Kundenname überall „ÖBB Infra“ statt „ÖBB-Infrastruktur“ (setup.php inkl. Umbenennungsregel 4c, JSON, Shortcode-Doku, Prototyp, Sammlung, Checkliste). Live braucht das: Theme-Zip neu hochladen (ersetzen) + Schreiblauf nochmal.
- Offen aus dem Lauf: alter Kundenname im Text von 7 Projekten (IDs 3324, 3255, 3341, 3299, 3306, 3142, 2771); Hussl-Bild „ST6N_Familie_HIRES_snow0032“ fehlt.
## 2026-12-17 – Logo auch unter Windows dünn (Branch claude/beautiful-euler-nfjrq2)
- Logo-Schrift jetzt `"Helvetica Neue",Helvetica,"Inter Tight",Arial,sans-serif`, Stärke 300. Ohne Helvetica (Windows, Android) greift Inter Tight Light.
- Die vorhandene `InterTight.woff2` ist die variable Google-Datei (byte-gleich), deckt also 300–600 ab; nur die `@font-face`-Angaben wurden auf `300 600` erweitert (fonts.css, Plugin).
- Geändert: index.html, teaser.html, studiobaff-child (fonts.css, studiobaff.css `--sb-logo`, page-teaser.php), Plugin studiobaff-startseite.php.
- Versionen: Plugin 1.1.2, Child-Theme 1.1.2; beide ZIPs neu gebaut. **Live erst nach Plugin-Update** (ZIP hochladen; oder sb_startseite_css per REST, falls eigenes CSS gesetzt ist – dann dort `.logo`-Schrift und `@font-face` ebenso anpassen).
- Entwurf-Artifact (3WDGaiB6NfKhz7XnNDnBRk) ebenfalls aktualisiert.
- Andere Sitzung (claude/amazing-gauss-dawesj): bitte diesen Branch mergen, bevor Logo/Plugin weiter geändert werden.

## 17.12.2026 – Merge mit claude/beautiful-euler-nfjrq2

- Projektdaten aus der anderen Sitzung übernommen (Florians spätere Antworten: freie Zeitraffer jetzt bestätigt „benannt nach dem Ort“, Athesia bestätigt, IVB Rum, Netz NÖ Strommasten, Stockerau „Lokalaugenschein, Drohnenaufnahmen“), danach überall „ÖBB Infra“.
- Plugin 1.2.1 = 1.2.0 (REST-Setup) + 1.1.2 (Logo Inter Tight Light). Child Theme 1.1.3 = 1.1.2 + ÖBB Infra.
- Hinweis: Projekte, die im Schreiblauf schon angelegt wurden, behalten ihre Felder (setup.php überschreibt nur den Kundennamen). Geänderte Texte/Leistungen (z. B. Stockerau) müssen dort nachgezogen werden.
- Zweiter Schreiblauf (Theme 1.1.3, Plugin 1.2.1): 50 s, ohne Fehler. Neu: Athesia, Zeitraffer – Terenten, Neusiedler See, Peking. Alle Kundennamen auf „ÖBB Infra …“ umgestellt (live auch bei veröffentlichten Projekten). Kunden-Seite 3401 aktualisiert. Protokoll: `schreiblauf2-live-2026-12-17.txt`.
- Kategorie-Zeilen „X → X“ sind wirkungslos (HTML-Entity-Vergleich), unkritisch.
- Noch nicht nachgezogen (setup.php lässt Felder bestehender Projekte stehen): Stockerau Leistung/Text, Lauterach Leistung, IVB/Netz NÖ (unbestätigt).
- Alte Entwürfe 3357 (Leistungen – Neu 2026) und 3358 (Profil – Neu 2026, beide vom 22.07.2026, WPBakery) auf Florians Wunsch in den Papierkorb verschoben (30 Tage wiederherstellbar).

## 17.12.2026 – Check nach Updates (WordPress 7.2)

- WordPress 7.2, Salient 18.5.0, WPBakery 9.0.1.1, alle Plugins aktiv. Startseite (Plugin 1.2.1), /projekte/, /contact/, /impressum/, Datenschutz: 200, keine JS-Fehler, keine 4xx, kein seitliches Scrollen (1440/390). REST-Zugang ok.
- Bestehend, nicht durch Update verursacht: Borlabs blockiert Google Fonts (Source Sans Pro, Open Sans) bis zur Einwilligung → ohne Einwilligung Ersatzschrift (Serif). Erledigt sich mit dem Child Theme (Schriften lokal).
- Neues inaktives Theme „ipsum“ 1.0 auf dem Server (nicht von uns).
- Schriften lokal (alte Salient-Seiten): Plugin „Local Google Fonts“ (wordpress.org, slug local-google-fonts, 0.25.0) – ersetzt die per wp_enqueue_style geladenen Google-Fonts durch lokale Kopien; Option „Auto Load“ (`local_google_fonts[auto_load]`) lädt neue Schriften automatisch. Installation per REST durch Claude wurde von der Sicherheitsprüfung blockiert → Florian installiert selbst, Claude prüft danach live (keine fonts.googleapis-Links mehr, Source Sans Pro geladen).
- Local Google Fonts aktiv (Auto Load): /projekte/ lädt Source Sans Pro und Open Sans aus wp-content/uploads/fonts/, keine Anfragen an Google mehr, Schrift auch ohne Cookie-Einwilligung korrekt (geprüft 17.12.).

## 17.12.2026 abends – Vorschau-Feedback, Menü, Umschalt-Plan

- Florian in der Theme-Vorschau: „sichtbar.“ in falscher Schrift → Salient setzt `body em, body i` auf Source Sans Pro 300 italic (dynamic styles). Theme 1.1.4: `html body :is(.sb,.sb-slide,.sb-hero,.sb-pg,.sb-ctpage,.sb-teaser) :is(em,i){font-family:inherit;font-weight:inherit}` – lokal mit simulierter Salient-Regel geprüft.
- Menü „Hauptmenü – Neu 2026“ (ID 151) per REST angelegt, NICHT zugewiesen: Leistungen /leistungen/, Projekte /projekte/, Profil /profil/, Kontakt /contact/ (Items 3415–3418, eigene Links auf die späteren Adressen).
- Umschalt-Plan (erst auf Florians Go, alles per REST außer Theme-Aktivierung):
  1. Florian aktiviert studiobaff-child (Design → Themes).
  2. Alte Seiten 2825 leistungen, 2748 projekte, 2922 profil, 2092 contact → Slug `-alt`, Status Entwurf.
  3. Neue Seiten 3397/3398/3399/3400 → Titel ohne „– Neu 2026“, Slugs leistungen/projekte/profil/contact, veröffentlichen; 3356 als Startseite (`page_on_front`), Kunden 3401 veröffentlichen.
  4. Menü 151 der Position top_nav zuweisen.
  5. Startseiten-Plugin deaktivieren lassen (Florian) bzw. Werte leeren.
  6. Projekte mit Florians neueren Angaben nachziehen (Meta per REST, sobald Theme aktiv).

## 17.12.2026 abends – UMGESCHALTET

- Florian hat studiobaff-child 1.1.4 aktiviert. Danach per REST: alte Seiten 2825/2748/2922/2092 → Entwurf, Slug `…-alt`; neue Seiten 3397 /leistungen/, 3398 /projekte/, 3399 /profil/, 3400 /contact/, 3401 /kunden/ veröffentlicht (Titel ohne „– Neu 2026“); 3356 „Home“ veröffentlicht (Slug home-2, weil „home“ belegt) und als Startseite gesetzt (vorher page_on_front 2129); Menü 151 → top_nav (vorher Menü 87).
- Geprüft 1440/390: alle Unterseiten 200, neues Menü, keine JS-Fehler, keine 4xx, kein seitliches Scrollen. Projektverzeichnis zeigt 19 veröffentlichte Projekte – die 18 neuen sind noch Entwürfe.
- Startseite wird weiterhin vom Plugin ausgeliefert, bis Florian es deaktiviert.
- Rückweg: Salient aktivieren, Seiten-Slugs/Status zurück (siehe oben), page_on_front 2129, Menü 87 → top_nav.
- Offen: neue Projekte veröffentlichen (Florian fragen), Logo-Text zeigt Website-Titel „studiobaff.com“.

## 17.12.2026 – nach der Umschaltung

- 17 neue Projekte veröffentlicht (live 36 Projekte, /projekte/ zeigt alle 36).
- Live-Titel zurückgesetzt: „Bio Wipptal Kräutergärten“ und „ÖSGI Jubiläum, Hofburg“ (JSON angepasst).
- Bereichszeile jetzt „Infrastruktur · Architektur · Kultur · Design · Web“ (Home 3356 live, Plugin, setup.php, Prototyp DE/EN).
- Telefon: Mobilnummer +43 699 1760 0606 (tel:+4369917600606) statt +43 1 952 1930.
  Live geändert: Kontakt 3400 (Attribut telefon im sb_contact), Impressum 3182 (Tel; Fax unverändert).
  Kopf/Fußzeile (Salient-Optionen) hatte schon die Mobilnummer.
- Neue Zips: Theme 1.1.5 (Telefon-Default, Teaser), Plugin 1.2.2 (Bereichszeile, Telefon).
- Offen: Startseiten-Plugin deaktivieren → neue Home 3356 erscheint; danach WP-Optimize-Cache leeren.
- Startseiten-Plugin deaktiviert (17.12.) → neue Home 3356 live, geprüft 1440/390, keine Fehler.
- Live entdeckt: In Salient ist „Boxed Layout“ aktiv (#boxed 90 % Breite, grauer Rand). Theme 1.1.6 neutralisiert das per CSS
  (randlos, weiß) und lässt die Bereichszeile nicht mehr umbrechen (.sb-info max-width:none). Alternativ in Salient → Layout „Boxed“ ausschalten.
- 18.12.: Theme 1.1.6 live, geprüft ohne Test-CSS: randlos, weiß, Bereichszeile einzeilig, kein Überlauf (Home, Projekte, Kontakt).
- Theme 1.1.7: nur screenshot.png (1200×900, Startseite) als Vorschaubild unter Design → Themes.
- Logo bleibt „studiobaff.com“ (Entscheidung Florian 18.12.).
- 18.12.: Schriftvergleich als Entwurf Seite 3455 (A Instrument Serif, B Cheltenham, C Recife, D Forma DJR, E Franklin, F Chelt.+Franklin).
  Cheltenham ist NICHT im Adobe-Fonts-Abo (nur Kauf, z. B. MyFonts). Entscheidung Florian: E · Franklin Gothic URW.
- Theme 1.1.8: Überschriften (--sb-serif) in Franklin Gothic URW über Adobe-Webprojekt eqg1ieu (use.typekit.net), Text bleibt Inter Tight.
  Zurück zu Instrument Serif: theme_mod sb_adobe_kit = '' setzen. Datenschutzerklärung + Borlabs um Adobe Fonts ergänzen.
- Datenschutz 3043: Abschnitt „Typekit“ → „Adobe Fonts“ (DPF statt Privacy Shield), „Google Fonts“ → „Lokal eingebundene Schriftarten“. Vorher-Stand: backup-datenschutz-3043-vor-2026-12-18.json.
- 18.12.: Theme 1.1.8 live geprüft: Franklin normal+kursiv lädt (auch vor Cookie-Zustimmung, Borlabs blockt nicht), kein Überlauf, keine JS-Fehler. Menü noch Salient/Source Sans Pro.
- Theme 1.1.9: Menü (Desktop + Mobil) in Franklin; Überschriften enger (letter-spacing -.03/-.035em, word-spacing -.04/-.07em), Florian: „sehr lose“.
- Theme 1.2.0: Handy-Menü (Salient Off-Canvas) schwarz #111, weiße Franklin 32–44px, weißes X.

## 18.12.2026 – Deploy ohne ZIP-Hochladen
- Neues Plugin `studiobaff-deploy` 1.0.0: REST-Route sb-deploy/v1/install (nur Admin, nur Slugs studiobaff-child, studiobaff-startseite, studiobaff-deploy),
  prüft ZIP-Pfade, installiert per Theme_/Plugin_Upgrader mit overwrite, aktiviert optional, leert WP-Optimize-Cache. Auch /status und /flush.
- `./deploy.sh theme` bzw. `./deploy.sh plugin studiobaff-startseite` im Repo-Root.
- Lokal getestet (Theme 0.9.9 → 1.2.0, Plugin, Ablehnung fremder Slugs, 401 ohne Anmeldung).
  ACHTUNG lokaler Test: Plugins/Themes in der Test-WP sind Symlinks ins Repo – Upgrader löscht durch den Link! Nur mit Kopien testen.
- SSH/SFTP (Port 22) ist von der Claude-Umgebung aus weiterhin „connection refused“.
- 18.12.: Deploy-Plugin live aktiv. Theme 1.2.0 erstmals selbst per ./deploy.sh eingespielt (37 s inkl. Cache leeren), live geprüft.
- 18.12.: Florian hat Franklin Gothic URW aus dem Adobe-Projekt entfernt → Theme 1.2.1 nutzt "franklin-gothic" (ATF Book 400/Italic), selbst deployt + geprüft.
- Theme 1.2.2: Überschriften + Menü in "franklin-gothic-condensed" (ATF, Book 400 + Italic), selbst deployt, geprüft 1440/390.
- Theme 1.2.3: kursive Wörter in Überschriften (em/i in h1–h3, z. B. „sichtbar.“) in Demi 600, Rest Book 400 – Florian: Variante B.
- Theme 1.2.4–1.2.6: Betonung (em) auch im Statement/Zitat (.sb-state p, .sb-cl p) in Demi 600; dort Buchstaben enger (-.03em), Wortabstand normal.

## 2026-12-18 – Statement „Neues, Spezielles und schwer Fassbares“ kursiv statt grau (live)
- Florian: gleiche Schriftfarbe, aber kursiv. Live direkt per REST geändert: Home 3356, im `[sb_statement]` `<span>` → `<em>` (Theme 1.1.9 setzt `.sb em` kursiv, Farbe erbt). Kein Theme-Upload nötig.
- Backup vorher: `backup-home-3356-vor-kursiv-2026-12-18.json`. Geprüft live: em kursiv, weiß wie der Rest.
- Quellen nachgezogen: setup.php (Slide Haltung) und Prototyp index.html nutzen `<em>`.
- EN (nur Prototyp/Entwurf-Artifact, live gibt es keine englische Seite): Wörterbuch-Eintrag ebenfalls mit `<em>` → „the new, the special and the hard to grasp“ kursiv, weiß. Geprüft mit EN-Umschalter.

## 2026-12-28 – Mehrsprachig mit Polylang: Englisch live (Theme 1.3.0)
- Polylang 3.9.3 per REST installiert. Polylang hatte beim Aktivieren selbst en_US als Standard angelegt (Deutsch unter /de/) –
  repariert: **Deutsch (de_AT) = Standard ohne Präfix**, Englisch en_GB unter **/en/**. `/de/` leitet auf `/` um.
- Live: /en/ (Home), /en/services/, /en/projects/, /en/profile/, /en/contact-us/, /en/clients/, /en/imprint/ + alle 36 Projekte
  (/en/portfolio/<englischer-slug>/), 10 englische Projektbereiche, Menü „Main menu – EN 2026“ (ID 266), Sprachumschalter (Dropdown „DE/EN“)
  in beiden Hauptmenüs, englische Fußzeile (Datenschutz + AGB verlinken bewusst auf die deutschen Fassungen – Rechtstexte nicht maschinell übersetzt).
- Mechanik:
  - `studiobaff-child/lang/<sprache>.json` = alle Texte einer Sprache (UI-Strings, Bildunterschriften/Credits, Seiten-Inhalte als Shortcodes,
    Projekt-Titel/Leistung/Beschreibung/Claim/Kunde, Bereiche, Menü, Fußzeile). Links: `{page:3397}`, Kundenliste: `{clients:3401}` (aus der DE-Seite).
  - `tools/polylang.php` gleicht ab, Aufruf `POST /wp-json/sb/v1/polylang` (Probelauf) bzw. `?schreiben=1` (`&sprache=xx` optional). Wiederholbar.
  - `inc/polylang.php`: Portfolio + project-type übersetzbar, Sync nur sprachneutraler Felder (Jahr, Galerie, Video, Link, Featured, Bild …),
    Fußzeile je Sprache, REST-Route. `sb_t()`/`sb_tx()` in helpers.php lesen lang/xx.json.
  - Polylang-Optionen: hide_default, force_lang=1 (Verzeichnis), redirect_lang=true (sonst /en/home-en/), browser=false, media_support=false.
- WICHTIG für Änderungen: Deutsche Seiten/Projekte ändern sich NICHT automatisch in den anderen Sprachen (außer Galerie/Jahr/Video usw.).
  Texte in lang/xx.json nachziehen und Abgleich laufen lassen. Neue DE-Projekte (setup.php-Import) bekommen beim nächsten Abgleich Sprache de
  + Übersetzung (ohne Eintrag in der JSON mit deutschem Text).
- Backup vorher: `studiobaff-redesign/backup-vor-polylang-2026-12-28/` (Seiten, Projekte, Menü, Bereiche).
- Panne beim ersten Lauf (Abbruch am Ende → zweiter Lauf legte Dubletten an): erste Garnitur (Seiten 3468–3474, Projekte 3482–3517) gelöscht,
  verknüpfte Garnitur (Seiten 3524–3530, Projekte 3538–3571) auf saubere Slugs umbenannt. Fehler werden jetzt im REST-Ergebnis gemeldet.
- **Nächster Schritt (Florian, 28.12.):** weitere Sprachen für Kunden in Europa/Norwegen/Japan – insgesamt 12:
  de, en + cs, hu, it, sk, fr, ja, no (Norwegisch Bokmål nb_NO, Pfad /no/), nl, es, pt. Pro Sprache eine lang/xx.json nach Muster en.json,
  dann `?schreiben=1&sprache=xx`. Übersetzungen vor dem Livegang von Muttersprachlern gegenlesen lassen. Japanisch: Franklin Gothic hat keine
  japanischen Zeichen → Systemschrift als Fallback prüfen.
- 28.12. **Alle 12 Sprachen live (Theme 1.3.1):** de (/), en, cs, hu, it, sk, fr, ja, no, nl, es, pt – je 7 Seiten, 36 Projekte, Bereiche, Menü, Fußzeile,
  Umschalter (Dropdown mit Kürzeln). Im Browser geprüft (Startseite, Verzeichnis 36 Zeilen, Projektseite, Fußzeile je Sprache).
  Übersetzt maschinell (Quelle i18n-de-quelle.json, Regeln i18n-anleitung.md); offene Begriffe für Muttersprachler: i18n-gegenlesen.md.
  Projekt-Slug optional per Feld "s" (Japanisch). Japanisch-CSS: keine Kursive, normale Laufweite, Umbruch nach Wortgruppen.
  Hinweis: Der Schreiblauf für eine ganze Sprache dauert lange; bricht die Antwort ab (nginx-Fehlerseite), einfach Probelauf prüfen und ggf. wiederholen.
- 28.12. **Gegenlese-Formular** (Artifact „Translation review – studiobaff.com“, https://claude.ai/artifact/HPcgj1vvWZdAgbCujvURpM, privat bis Florian teilt):
  Oberfläche englisch, pro Sprache 241 Texte (DE + EN-Referenz + Übersetzung), OK/Korrektur/Notiz, Entwurf bleibt im Browser.
  „Submit“ speichert in db-Sammlung `reviews` (nur wer Bearbeiten/Contributor-Recht hat – externe Gegenleser ggf. als Editor einladen),
  sonst „Copy result“ per Mail an office@. Übernahme: `python3 studiobaff-redesign/gegenlesen-formular/anwenden.py ergebnis.json`,
  dann deploy + Abgleich je Sprache. Quellen des Formulars: studiobaff-redesign/gegenlesen-formular/ (data-xx.json neu erzeugen, wenn lang/*.json sich ändert).

## 28.12.2026 – Reel im regulären Layout (Theme 1.3.2), Startseiten-Plugin aus
- Florian: Startseiten-Plugin ist deaktiviert, Reel gehört ins reguläre Layout. Plugin bleibt inaktiv (live „active:false“).
- Theme 1.3.1 (Sprachen, beautiful-euler) + Reel/Galerie-Shortcodes zusammengeführt → **Theme 1.3.2 live** (deploy.sh).
  Parallel hat eine andere Sitzung (amazing-gauss, 14:52) denselben Merge eingespielt; danach mein Stand drüber (identisch + Ergänzungen unten).
- Mediathek: 4169 = studiobaff-showreel-2026-1080.mp4, 4170 = …-720.mp4, 4171 = …-poster.jpg (Reel v3.1).
- Alle 12 Startseiten (3356 de, 3524 en, 3613 fr, 3668 nl, 3723 cs, 3778 hu, 3833 it, 3888 sk, 3943 ja, 3998 no, 4053 es, 4108 pt):
  `[sb_hero bild="3156" video="4169" video_mobil="4170" poster="4171" …]`. Backup vorher: `backup-vor-reel-2026-12-28/`.
  Ebenso in allen `lang/xx.json` (pages.3356), damit der Polylang-Abgleich das Reel nicht wieder entfernt.
- Video-Beschriftung (aria) und Credit über sb_t() übersetzbar; EN-Strings in en.json. Andere Sprachen: deutsch, bis Strings ergänzt sind.
- Live geprüft (1440/390, /, /en/, /ja/): Video spielt (Desktop 1080, Handy 720), keine Fehler, kein waagrechtes Scrollen.
- **Galerie „Aktuelle Arbeiten“ live (Theme 1.3.4)**: eigenes Kapitel direkt unter dem Startbild auf allen 12 Startseiten,
  `[sb_slide name="Galerie"][sb_galerie ids="4187,…,4196" titel="…"][/sb_slide]` (Mediathek 4187–4196, Beschriftung „Projekt · Jahr“ deutsch im Medienfeld).
  Übersetzungen (Titel, Bildunterschriften, Zurück/Weiter, Video-Beschriftung) in lang/xx.json → strings (maschinell, zum Gegenlesen).
  sb_galerie nutzt jetzt sb_t() statt sb_is_en(). Backups: backup-vor-reel-2026-12-28/home-*-vor-galerie.json.
  Theme 1.3.3 (andere Sitzung, amazing-gauss: Reel volle Höhe) vorher hereingemergt – nichts überschrieben.
  Live geprüft (/, /fr/ 1440, / + /ja/ 390): 10 Bilder, Blättern geht, Reel spielt, keine Fehler.
## 17.12.2026 – Showreel 2026 (in Arbeit, Branch `claude/adoring-meitner-rqybum`)
- Florian: „Verbindungsbahn“ = **VBB** (Vimeo-Ordner VBB_2025, Bürgerinfo-Filme 2025/26, privat/unlisted), nicht Wientalquerung 2018.
  Auswahl „Reel 2026“, 30 s, Video bevorzugt (Galerie evtl. zusätzlich), zusätzlich eine Fassung mit Musik (Musik liefert Florian).
- Vimeo-Konto hat 280 Videos (viele unlisted): u. a. VBB_2025, Ersatzbrücke Ebenfurth Okt 2026, Ebenfurth Feb 2026, Wunderlgasse W15 (Dez 2026).
- Arbeitsordner: `studiobaff-redesign/reel/` (Schnittliste `schnitt.json`, Skript `reel.sh`).
- **v1 fertig**: 30,4 s, 13 Einstellungen à 2,8 s, Überblendung 0,5 s, stumm, ohne Text, kein Rohmaterial.
  Reihenfolge: Ersatzbrücke Ebenfurth 2026 → VBB → Ebenfurth Nacht → VBB → Brückenverschub 2026 → Zeitraffer Feb 2026 →
  Wunderlgasse (von Florian freigegeben 17.12.) → Flughafenspange 2023 → Ebreichsdorf FPV 2023 → Lauterach Luft 2023 →
  Stockerau 2022 (Balken weggeschnitten) → APG 2021 (Footage Collection, ohne Untertitel) → Ebenfurth Abendlicht.
  Fenster so gelegt, dass keine Einblendungen/harten Schnitte drin sind (scdet geprüft).
- Dateien: `studiobaff-startseite/assets/reel-1080.mp4` (7,2 MB, 2-pass 1,9 Mbit/s, faststart), `reel-720.mp4` (5,4 MB), `reel-poster.jpg`.
  Neu bauen: `reel/reel.sh <arbeitsordner> [ohne=6]` (z. B. ohne Wunderlgasse), danach Web-Kodierung wie in `reel/README.md`.
- Einbettung: Plugin studiobaff-startseite **1.2.0** (Video statt hero.jpg, Quelle per JS: ≤900 px → 720p; bei
  prefers-reduced-motion/Save-Data nur Poster; Pause-Knopf). Child-Theme **1.2.0**: `[sb_hero video="ID/URL" video_mobil="…" poster="…"]`.
  ZIPs neu gebaut. Lokal getestet (Playwright 1440/390): Video spielt, keine JS-Fehler, kein Querscrollen.
- Vorschau-Artifact „studiobaff – Showreel 2026 (Vorschau)“: https://claude.ai/artifact/BYvmxaezmdcfWHZSb7CGGX (privat),
  Seite `reel/vorschau.html` (+ Galerie-Alternative als Wischleiste, Bilder in `reel/galerie/`).
- **Abgenommen**: Reel v1 von Florian freigegeben (Stand im Branch = finale stumme Fassung für die Startseite).
- Offen: Musikfassung (Track von Florian, lizenziert – nicht Artlist aus den Filmen);
  Bildschirmaufnahmen Art-O-Mat/Splat für das Reel.

## 28.12.2026 – Galerie als Shortcode (Child-Theme 1.3.0)
- `[sb_galerie ids="…" titel="…" rechts="…" link="…" ton="weiss|schwarz|grau"]`, WPBakery-Element „Galerie (Wischleiste)“ (attach_images).
  Wischleiste mit Scroll-Snap, Pfeil-Knöpfe (am Rand deaktiviert) + Pfeiltasten (blockieren dabei die Projekt-Pfeilnavigation nicht global),
  Bildunterschrift/Credit aus der Mediathek, ab Bild 3 lazy. Ungültige IDs werden übersprungen.
- Außerdem: sb_hero-Felder video / video_mobil / poster jetzt auch im WPBakery-Element.
- Getestet mit PHP-Stubs + Playwright (1440/390): blättern per Klick/Taste, keine JS-Fehler, kein Querscrollen. Nicht in echtem WordPress getestet.
- Noch nicht auf einer Seite eingesetzt: Bilder (z. B. `reel/galerie/r00–r05.jpg`) in die Mediathek laden, IDs in den Shortcode.

## 28.12.2026 – Galerie unter dem Reel (Plugin studiobaff-startseite 1.3.0)
- Unter dem Showreel: Abschnitt „Aktuelle Arbeiten“ als Wischleiste mit 10 Bildern (Ebenfurth 2026, VBB 2026, Brückenverschub 2026,
  Art-O-Mat Plus 2026, Flughafenspange 2023, Ebreichsdorf 2023, Lauterach 2023, Stockerau 2022, APG 2021), Bildunterschrift „Projekt · Jahr“.
  Bilder in `studiobaff-startseite/assets/galerie/` (max. 1440 px), Liste `$gal` im Plugin. Eigenständig, braucht das Child-Theme nicht.
- Erster Bildschirm bleibt Headline + Reel (main min-height 100svh − Header), Galerie folgt beim Scrollen, danach Fußzeile.
- Getestet (PHP-Stubs + Playwright 1440/390): Video läuft, Blättern per Klick/Taste, keine 404/JS-Fehler, kein Querscrollen. ZIP neu.

## 28.12.2026 – Reel v2 in Vorbereitung (offen)
- Wünsche Florian: APG andere Einstellungen; Wunderlgasse mehr Details (2–3 Einstellungen); „Park&Ride der Zukunft“ dazu.
- „Park&Ride der Zukunft“ = 3D-Film im Vimeo-Ordner „stockerau“: 748758884 (Sept. 2022), 768173030 „²“ (Nov. 2022, 6:55),
  860969942 „P&R Stockerau_2023.1“ (47 s). Gehört zu `anschlussstelle-stockerau-mitte`. Untertitel unten links → nur Stellen ohne Text (z. B. 2:40, 4:30, 6:35 in 768173030).
- Wunderlgasse: Homepage-Fassung 1251745891 hat „WUNDERDORF“-Logo im Bild (Nacht nur dort) → nicht nehmen ohne logofreie Quelle.
- Auswahl-Artifact „Showreel – Einstellungen wählen“: https://claude.ai/artifact/MxQy4ajxF6mrHd8GRufRjE (Kürzel P0–P3, A0–A3, W0–W5).
- Problem 28.12.: api.vimeo.com antwortet 401, obwohl das Network secret in der Umgebung steht → Token neu speichern lassen.
  Standbilder gehen über den Vimeo-Connector (get_video_frame), Video-Downloads dafür aber nicht.
- Auswahl Florian 28.12.: P0, P2, P3 · A0, A2, A3 · W0, W2, W3, W5 → `reel/schnitt-v2.json` (20 Einstellungen à 2,0 s, Überblendung 0,4 s ≈ 32 s).
  W5 (Nacht) nur aus der Homepage-Fassung mit Logo → Bildausschnitt so gewählt, dass das Logo oben links wegfällt (≈ 13 % Zoom); prüfen.
  Bauen: `SCHNITT=reel/schnitt-v2.json XF=0.4 reel/reel.sh <ordner>`.
- (erledigt 28.12.) Blocker: Proxy meldet „upstream auth failed: connection Vimeo API Token (mit Edit)“ → gespeicherter Token wird von Vimeo abgelehnt
  (auch nach Neuspeichern über das Formular). Neuer Token nötig (developer.vimeo.com → App → Token mit Scopes public, private, video_files).
- **Reel v2 geschnitten** (28.12.): 32,4 s, 20 Einstellungen, alle ohne Einblendung/harten Schnitt geprüft (W5 auf 40,64 s, A3 auf 67,0 s verschoben).
  Dateien `reel/v2/reel-1080.mp4` (7,6 MB), `reel-720.mp4` (5,8 MB), `reel-poster.jpg`; Vorschau-Artifact aktualisiert (Version „Reel v2“).
  Plugin enthält noch **v1** – nach Abnahme die drei Dateien nach `studiobaff-startseite/assets/` kopieren, Version 1.3.1, ZIP neu.
- Vimeo-Token: Florian hat einen Token in den Chat kopiert – nicht verwendet; ihm geraten, ihn zu widerrufen. Danach funktionierte der Zugang über das Formular.
- **Reel v3** (28.12.): Wünsche Florian umgesetzt – Flughafenspange länger (3,6 s, Grundwasser-Pfeile statt abgebrochener Spundwand-Bewegung),
  neu P4 Überkopfanzeige (860969942 @22,4 s, „ab 7:02 · 721 Frei · 10 Frei“, A22-Schild weggeschnitten),
  Schluss = Kran am Abend im Sonnenuntergang (Footage Collection 1246854151 @286,6 s, 3 s). 21 Einstellungen, 37,4 s, 7,9 / 6,6 MB.
  Dateien in `reel/v2/` (Name bleibt), Schnittliste `reel/schnitt-v2.json`, Vorschau-Artifact Version „Reel v3“. Plugin weiter v1 bis zur Abnahme.
- Footage Collection Ebenfurth Okt. 2026 (1246854151, 6 min, ohne Texte) ist die beste Quelle für weitere Ebenfurth-Motive (Ballast laden ca. 86–100 s).
- Material auf Florians Rechner (G:\ÖBB\Ebenfurth\Video\delivery\…) ist aus der Cloud nicht erreichbar; Aufgabe „Ebenfurth-Kranmaterial von G: fürs Showreel aufbereiten“
  als lokale Sitzung vorgeschlagen (legt Clips in `reel/lokal/`). Nachricht an lokale Sitzung 0e3633c2-… nicht zustellbar (lokale Sitzungen von hier nicht adressierbar).
- **28.12. Reel v3 abgenommen** (Florian). Plugin `studiobaff-startseite` **1.3.1**: assets/reel-1080.mp4 (7,9 MB), reel-720.mp4 (6,6 MB), reel-poster.jpg = v3;
  readme ergänzt, ZIP neu (~17 MB). Getestet mit PHP-Stubs + Playwright (1440/390: Video spielt, Galerie direkt darunter, keine Fehler).
  Installation durch Florian (vorher Backup; Cache leeren – Dateien tragen ?v=1.3.1).
- Offen: Musikfassung (lizenzierter Track von Florian), Bildschirmaufnahmen Art-O-Mat/Splat, Kranmaterial von G: (lokale Sitzung, `reel/lokal/`),
  im Chat gezeigten Vimeo-Token widerrufen.
- **Reel v3.1** (28.12.): neu Einstellung 7 „Kranaufbau“ (Footage Collection 1246854151 @86,4 s, 2,4 s, Eisele-Kran + Ballast-Lkw von oben, ohne Text).
  22 Einstellungen, 39,4 s, 8,3 / 7,0 MB in `reel/v2/`, Vorschau „Reel v3.1“. → abgenommen, **Plugin 1.3.2** enthält v3.1 (ZIP ~18 MB, getestet 1440/390, keine Fehler). Installation durch Florian, danach Cache leeren.
- 28.12.: **Plugin 1.3.2 live** auf studiobaff.com (sb-deploy/v1/status), Startseite liefert reel-1080.mp4?v=1.3.2 mit 8 297 680 Bytes = v3.1. Deploy künftig: `./deploy.sh plugin studiobaff-startseite` (Skript auf Branch claude/beautiful-euler-nfjrq2).

## 28.12.2026 – Merge, Reel-Höhe, Projektseiten-Prüfung (Sitzung amazing-gauss)
- Branches beautiful-euler (Theme 1.3.1) und adoring-meitner (Reel v3.1, Galerie, Plugin 1.3.2) in claude/amazing-gauss-dawesj gemergt → Theme 1.3.2 deployt.
- Reel v3.1 ist bereits auf Home 3356 (sb_hero video=4169 video_mobil=4170 poster=4171, identisch mit plugin-assets). Meine Doppel-Uploads 4172–4174 wieder gelöscht.
- Theme 1.3.3: Reel im Startbild volle 16:9-Höhe (max 86svh), Handy 62svh statt flachem Bildstreifen. Geprüft: spielt, 1440 → 774 px hoch, 390 → 523 px.
- Projektseiten: alle 36 DE geprüft (1440/390): 200, kein Überlauf, keine kaputten Bilder, Schrift Condensed, keine alten Kundennamen.
  Vimeo-Player meldet im Testbrowser 401 – Videos sind laut API öffentlich + einbettbar → Bot-Sperre der Testumgebung, kein Seitenfehler.
- Ohne Video: „Bahnhof Hennersdorf Film“ (3164) und „ÖSGI Jubiläum, Hofburg“ (3392). Kandidaten: 327951876 „BHf Hennersdorf“ (wird schon bei anderem Projekt genutzt),
  ÖSGI-Serie 2011 (z. B. 61815521 Finale, 61874164 „The beginning“). Florian fragen.
- „freie-zeitraffer“ (Zeitraffer Terenten/Neusiedler See/Peking) ist veröffentlicht + übersetzt, obwohl Florian am 17.12. „freie Zeitraffer weglassen“ sagte → klären.

## 28.12.2026 – Lokale Kran-Ausschnitte Ebenfurth (lokale Sitzung, Laufwerk G:)
- Abgelegt in `studiobaff-redesign/reel/lokal/`: 6 Clips, je 4 s, 1920×1080 25p, ohne Ton, alle unter 10 MB, kein Text im Bild:
  `kranaufbau_1–3` (Liebherr LTM 1650 Eisele: Aufrichten, Ballast laden, Luftbild in der Baugrube), `sonnenuntergang_1–2` (Kran im Abendlicht, 9.10.),
  `sonnenaufgang_1` (orangener Himmel, aber **Morgen** 9.10., nicht als Abend ausgeben). Quellen, Startzeiten und Befunde: `reel/lokal/README.md`.
- Rohmaterial Oktober liegt unter `G:\ÖBB\Ebenfurth\input` (nicht unter `Video`). Der Ballast-9:16-Clip hat durchgehend eine Terminal-Einblendung.
  Seine 16:9-Quelle ohne Text ist der Osmo-Zeitraffer `OsmoAction6A\DJI_002_A01\DJI_20261009153441_0004_D_A001.MP4`.
- Bestandsliste `reel/lokal/bestand.md`, Kontaktbögen `reel/lokal/ks_*.jpg`. In `schnitt-v2.json` ist noch nichts eingebaut.

## 30.12.2026 – Theme 1.3.5: Reel-Breite und Startknopf (lokale Sitzung)
- Florian: am Handy lädt das Video nicht, auf breiten Bildschirmen ist es links abgeschnitten/endet vor dem rechten Rand.
- Breite: `.sb-slide-hero .sb-reel .sb-pi` hatte `aspect-ratio:16/9; max-height:86svh` ohne Breite. Safari/Firefox übertragen max-height über das Seitenverhältnis
  auf die Breite → Video schmaler als der Bildschirm, klebt links. Chrome zeigt das nicht (dort live bei 2000/2560 px voll breit). Fix: `width:100%`, Video wird oben/unten beschnitten.
- Handy: Datei/Server geprüft (Range 206, moov vorn, H.264 High 3.1) – in Ordnung. Wahrscheinlich blockiertes Autoplay (iPhone-Stromsparmodus) bzw. „Bewegung reduzieren“:
  bisher blieb dann nur das Standbild ohne Knopf. Jetzt erscheint ▶ (auch bei reduzierter Bewegung/Datensparmodus, Video lädt erst beim Tippen). Live per eingespieltem Skript getestet.
- Nicht deployt aus der lokalen Sitzung (deploy.sh braucht den Auth-Header der Cloud-Umgebung): `./deploy.sh theme` aus der Cloud oder ZIP über WP hochladen.
- **Theme 1.3.6** (30.12., gleiche Sitzung): Steht das Video (Autoplay blockiert, reduzierte Bewegung, angehalten), Klasse `sb-still` am Reel: großer runder ▶ in der Mitte,
  Tipp irgendwo auf die Fläche startet (Anhalten nur über den Knopf). Salient setzte Buttons per !important auf 4 px Radius → überschrieben.
  Neues Poster `studiobaff-child/assets/img/reel-poster.jpg` (Kran im Abendlicht, Osmo-Zeitraffer 9.10. @89,5 s, 1920×1080, 167 kB); hat Vorrang vor poster="4171".
  Live per eingespieltem CSS/JS getestet (375 px, blockiertes Autoplay → ▶ → Tipp spielt → Knopf hält an). **Noch nicht deployt.**
- **Theme 1.3.7** (30.12.): Kapitel rasten wieder ein. Ursache: Salient setzt `body` und `#ajax-content-wrap` auf `overflow:hidden` → beide werden Scroll-Container,
  die Kapitel gehören nicht mehr zum Fenster, `html{scroll-snap-type}` griff nie (auch nicht mit mandatory). Fix: auf Seiten mit Kapiteln (`html.sb-snap`) beide `overflow:clip`.
  Desktop ab 901 px jetzt `mandatory` (vorher proximity), Handy `proximity` (vorher gar nicht). Live per eingespieltem CSS getestet: Desktop springt kapitelweise,
  Kapitelpunkte und fester Header ok, kein waagrechtes Scrollen; 375 px rastet nahe Kapitelanfängen ein. Safari nicht getestet. **Noch nicht deployt** (1.3.5–1.3.7 offen).
- **Theme 1.3.8** (30.12.): Effekte nach Reel-Vorlage (tame.creative.ai „7 details“):
  - Einblenden: Kapitel und Bausteine (Liste SB_RV in studiobaff.js = CSS `html.sb-anim :is(…)`) erscheinen gestaffelt (80 ms), sobald sie ins Bild kommen; ein eingerastetes Kapitel baut sich so nacheinander auf.
    `html.sb-anim` setzt ein Inline-Skript im <head> (nicht bei „Bewegung reduzieren“); Sicherung: ohne `sb-ready` nach 3 s wieder alles sichtbar.
    Galeriebilder nur Opacity (Verschiebung ließ die Wischleiste senkrecht überlaufen → sie fraß das Mausrad); `.sb-strip{overflow-y:hidden}`.
  - Parallax: Startbild-Video scale 1.12, verschiebt sich beim Scrollen um bis zu ±5 % (nur ≥ 901 px, nicht bei reduzierter Bewegung).
  - Projektverzeichnis-Vorschau: folgt weich (lerp), Bilder überblenden (zwei img), Einblenden mit scale, weicht am rechten/unteren Rand aus, Vorladen beim Überfahren, versteckt beim Scrollen.
  Live per eingespieltem Code getestet (Desktop 1186 px, Handy 375 px): alles wird sichtbar, kein waagrechtes Scrollen, Kapitel-Einrasten unverändert. **Noch nicht deployt.**
- **Theme 1.3.9** (30.12.): 1.3.8 ist live (per wp-admin hochgeladen), aber das Einblenden griff nicht: Salient/ein Plugin setzt im <head> `root.setAttribute("class","js")` und löschte `sb-anim`. Das Inline-Skript läuft jetzt mit Priorität PHP_INT_MAX ganz am Ende des <head>. In der Simulation geprüft: sb-anim bleibt, gestaffeltes Einblenden und Parallax laufen. **Live seit 30.12.** (functions.php + style.css per SFTP mit Schlüssel studiobaff_filezilla, alte Dateien in ~/sb-backup-1.3.8/ auf dem Server; WP-Optimize-Cache für alle Seiten geleert).
- **Theme 1.4.1** (30.12.): Eigener Cookie-Banner (`inc/consent.php`, `consent.js`, `consent.css`) ersetzt Borlabs: GA4 lädt erst nach Zustimmung, Vimeo und Einbettungen erst nach Klick, Widerruf über „Cookie-Einstellungen“ in der Fußzeile. Borlabs ist deaktiviert (nicht gelöscht), das Analytics-Feld in den Salient-Optionen geleert. Achtung: Dem Server-PHP fehlt `mbstring`, im Theme keine `mb_*`-Funktionen verwenden (Kundenseiten hatten deshalb kurz Fehler 500, behoben). **Live seit 30.12.**, alle 511 Seiten per HTTP geprüft, alte Dateien und Optionen in ~/sb-backup-1.3.9-consent/ auf dem Server. Offen: Datenschutzerklärung anpassen, Adobe Fonts lädt noch ohne Zustimmung.
- **Theme 1.4.3** (**live seit 31.12.2026**, Sicherung `~/sb-backup-1.4.2/`): Am Handy (bis 900 px) rasten die Kapitel nicht mehr ein, Desktop unverändert. Geändert: `studiobaff.css`, Versionsnummer in `functions.php` und `style.css`.
- **Theme 1.4.2** (**live seit 31.12.2026**, Branch `claude/projektansicht-titelbild`): Projektansicht zeigt das Titelbild sofort ganz oben (Beitragsbild aus der eigenen Mediathek, max. 68svh), bei Film/Einbettung als Startbild mit ▶ statt schwarzer Fläche. Vimeo/YouTube laden weiterhin erst nach Klick, der Klick startet den Film direkt (`autoplay=1`). Das Titelbild wird in der Galerie nicht wiederholt.
  Gesetzt in allen 12 Sprachen: APG (Anhänge 4240–4244) und S1 Tunnel Donau-Lobau (4245–4250), jeweils erstes Bild = Titel, Rest = Galerie. APG-Beschreibung nur auf Deutsch erweitert (Post 3382), Übersetzungen haben noch den kürzeren Satz.
  Sicherung: `~/sb-backup-1.4.1/` (Theme und `postmeta.json`). Kein `tools/setup.php` nötig, die Änderung lief über ein Einmal-Skript. Vor dem nächsten Deploy diesen Branch einmischen, sonst geht 1.4.2 verloren.
- 31.12.2026, zweiter Schritt, **live**: Titelbild und Galerie aus Florians Auswahl für zehn weitere Projekte gesetzt (Stockerau Mitte, Athesia, Lienz, Lustenau, Bio Wipptal, Lauterach Luft, Lauterach, Hall, For Forest, Wientalquerung; Anhänge 4251–4308, alle Sprachen). Sicherung `~/sb-backup-1.4.1/postmeta-17.json`.
  Offen: `ebenfurth-gaussian-splat` (Auswahl zeigt den Infopoint, nicht das 3D-Modell). Ohne Seite: S10 Nord B, Bahnhof Rum, Kapfenberg, Liezen, Netz NÖ, Pottendorfer Linie. Zwei Galerie-Videos von Lauterach sind nicht eingebaut.
