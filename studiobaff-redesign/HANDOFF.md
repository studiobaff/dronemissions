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
- Prüfformular-Antworten 17.12. übernommen: 17 Projekte (4 bestätigt); Nationalpark-Karte → S1 Lobau, Pottendorfer Zeitraffer → Ebreichsdorf (setup.php `weitere`), Gossensass nicht zeigen; neu: IVB-Panoramatour, Netz-NÖ-Fotomontagen; Bahnhof Hall in setup.php.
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
- Statement neu (Florian, 17.12.): „Wir schaffen Bilder für Neues, Spezielles und schwer Fassbares – und machen es verständlich.“ EN: „We create images for the new, the special and the hard to grasp – and make it understandable.“ (Prototyp + setup.php) Auch im Plugin studiobaff-startseite 1.1.0 (h1, title, og:title).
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
