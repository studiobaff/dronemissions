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
- Statement neu (Florian, 17.12.): „Wir schaffen Bilder für Neues, Spezielles und schwer Fassbares – und machen es verständlich.“ EN: „We create images for the new, the special and the hard to grasp – and make it understandable.“ (Prototyp + setup.php) Auch im Plugin studiobaff-startseite 1.1.0 (h1, title, og:title).
- Nachtrag: Lauterach auf Wunsch getrennt → `haltestelle-lauterach` (2013, 3D-Animation, Film 63314440) und `haltestelle-lauterach-luft` (2023, Drohne/Fotografie, Film 813141102). Kunde des Luft-Projekts: ÖBB-Infrastruktur (bestätigt). Prototyp: 29 Projekte.

## 17.12.2026 mittags – Vimeo-Gesamtbestand, Antworten Florian (Branch claude/beautiful-euler-nfjrq2)
- Branch `claude/amazing-gauss-dawesj` hier hineingemergt (dort ist der Hauptstand). Art-O-Mat-Screenshot neu (alle Bilder geladen, ohne schwarze Lücke, ohne heikles Archivmotiv), auch im Artifact „studiobaff – Entwurf 2026“ ersetzt.
- Vimeo-API (Token als Network secret) liefert **280 Videos** (51 öffentlich, 136 nicht gelistet, 64 nur ich …): `vimeo-bestand-alle.md` mit automatischer Zuordnung. Florian: „nicht gelistet“ darf gezeigt werden.
  Neue Projektkandidaten: Verbindungsbahn Bürgerinfo 2025–26 (26 Videos), Ebenfurth Ersatzbrücke 2026 (20, zum Splat-Projekt), Abbruch Brücke Werkskanal 2026, Park-and-Ride der Zukunft 2022–23 (Stockerau), APG 380-kV-Ersatzneubau 2017, Semmering-Basistunnel 2015, Donaubrücke Mauthausen 2022, ÖBB B60 Unterführung 2021, MAMUZ 2019, Mestiachala 360° 2018; unklar: W15 (Dez 2026), HFG „NS – Warum“, GA WVZ, Zeitraffer OA/NZ. Private Videos (Schule/Familie/Konzerte, SGI intern) markiert.
- Antworten Florian eingetragen: Stockerau = Lokalaugenschein/Drohne als Vorleistung für Park-and-Ride der Zukunft; Lauterach + Fotodoku auf SmugMug (3D vs. Realität); AthesiaIC = Impulsworkshop (bestätigt); freie Zeitraffer zeigen, mit Ortsangabe (bestätigt); IVB = Panoramatour zur Linie nach Rum (Ort prüfen); Netz NÖ = Fotomontagen Strommasten für Anrainer, UVP-Vorbereitung. 16 von 18 bestätigt.
- SmugMug: nur über lokale Sitzung mit Florians angemeldetem Browser (Vorschlag „SmugMug-Archiv durchgehen“); Showreel als eigene Sitzung vorgeschlagen.

## 17.12.2026 – SmugMug-Archiv: blockiert (Cloud-Sitzung)
- Ziel: alle SmugMug-Galerien (auch nicht öffentliche) erfassen, Projekten zuordnen, 3–8 finale Bilder je Projekt vorschlagen.
- Vorlage angelegt: `smugmug-bestand.md` (Tabellen + offene Punkte Hall, Lauterach, Netz NÖ, IVB).
- Blockiert: Die Cloud-Sitzung kommt nicht an Florians Browser. Rechner „SAPO“, Ordner `dronemissions` ist in der
  Remote-Control-Liste, wird Cloud-Sitzungen aber nicht angeboten (Ursache unsicher: Ordner in verstecktem Verzeichnis
  unter Home/~/Library, Claude-App veraltet, oder Befehle aus Cloud-Sitzungen nicht erlaubt). Keine Browser-Tools verfügbar.
- Weiter: Aufgabe in einer **lokalen** Sitzung in der Claude-Desktop-App auf SAPO starten (Branch `claude/fervent-hamilton-tntbfc`),
  Florian meldet sich im integrierten Browser oder in Chrome selbst bei SmugMug an; Claude liest nur.
- 17.12.2026, 3. Cloud-Versuch: wieder blockiert (SAPO/`dronemissions` weiter „not_available“, keine Browser-Tools).
  Nichts erfasst, in SmugMug nichts geändert. Aufgabe als Vorschlagskarte für eine lokale Sitzung auf SAPO angelegt.
- 17.12.2026, 4. Cloud-Versuch: wieder blockiert (SAPO/`dronemissions` „not_available“, keine Browser-Tools in der
  Cloud-Sitzung). Nichts erfasst, in SmugMug nichts geändert. Diese Aufgabe nur noch **lokal auf SAPO** starten
  (in der Vorschlagskarte „auf diesem Rechner“ wählen, nicht „Cloud“). Alternative ohne Browser: Florian schickt
  Screenshots/Export der Organize-Ansicht oder Share-Links, dann kann auch eine Cloud-Sitzung zuordnen.

## 17.12.2026 nachmittags – SmugMug erfasst (lokale Sitzung auf SAPO)
- Erfasst über Florians angemeldeten Browser (Organize / SmugMug-API v2), **nur gelesen**, in SmugMug nichts geändert.
- `smugmug-bestand.md` gefüllt: 1.053 Knoten (155 Ordner, 898 Galerien). Portfolio-relevant gelistet: 563 Galerien / 21.706 Bilder,
  mit URL, Bildzahl, Datum, Sichtbarkeit, Projektvorschlag. Privat und nicht einzeln gelistet: iOS-Uploads (239), Friends/Family/Vivian (115).
- Datum in SmugMug = letzte Bildänderung (Umzüge 2022-09 und 2024-06), **nicht Projektjahr**.
- Ergebnisse zu den offenen Punkten: Netz NÖ = 2 Galerien 2025; Lauterach-Fotos 2023 (Ordner LUSTENAU-HARD-LAUTERACH); Hall = 22 Bilder, Jahr offen; IVB nur „Bhf Rum“, kein Tour-Link.
- Viele neue Kandidaten (Pottendorfer Linie Baudoku 2020–26, ASFINAG S 10 Nord B, VBB 2025, Bon Ton, Yachting …) → Florian entscheidet.
- Offen: Bildauswahl (Abschnitt 2) braucht wieder den angemeldeten Browser; `projekte-neu.json` noch nicht geändert.

## 17.12.2026 abends – Lokale Ablage gefunden (SAPO + NAS)
- `lokale-ablage.md` (Übersicht je Projekt) und `lokale-ablage.csv` (530 Treffer): Projektordner auf D:, E:, F:, G:, H:, I:, J:, P:, W:, X:, Y:, Z:, nur gelesen.
- Hauptablagen: Z:\projekte_f (NAS, Original), D:\projekte_f (Kopie 2021), Y:\001 Geoconsult (Geoconsult-Projekte mit Nummer), Z:\projekte_f\Ostertag bzw. OstertagArchitects (Bahnhöfe), I:\pottendorferlinie, J:\Pottendorfer_Linie, P:\ (Pottendorfer Baudoku), G:\ÖBB\Ebenfurth.
- Damit lassen sich fehlende Jahre (EXIF/Dateidaten) und Bilder für projekte-neu.json lokal nachschlagen.
- Jahre aus lokalen Dateien/EXIF ausgelesen (Tabelle in `lokale-ablage.md`): IVB = 2016 und Netz NÖ = 2025 in projekte-neu.json eingetragen (bleiben unbestätigt). Hall = 2019 (für setup.php). Abweichungen für Florian: APG Dateien 2019 vs. JSON 2021, Mafraq Dateien 2009 vs. JSON 2011.
- **Regel (Florian, 17.12.2026): Jahr = Veröffentlichungsjahr**, nicht Entstehungsjahr der Dateien. APG bleibt 2021, Mafraq bleibt 2011. Lokale Dateijahre nur, wenn keine Veröffentlichung bekannt ist (IVB 2016, Netz NÖ 2025, Hall 2019 vorläufig).
- Bildauswahl aus SmugMug vorgeschlagen (Abschnitt 2 in `smugmug-bestand.md`): 19 Projekte, je Titelbild + bis 5 weitere, mit Bild-Key und Galeriepfad. Noch von Florian zu bestätigen; danach Bilder in passender Größe für Prototyp/WordPress laden.
- Kontaktbögen der SmugMug-Auswahl: `auswahl/smugmug/<slug>.jpg` (18 Projekte, 400-px-Vorschauen; For Forest fehlt, Galerie gesperrt). Größere Bildgrößen gibt SmugMug nur angemeldet heraus.
- 30.12.2026: SmugMug-Auswahl überarbeitet. Netz NÖ jetzt mit EVN-Fotopaaren statt Google-Earth-Bildern; Wientalquerung mit Vorher/Nachher-Paaren; „Bhf Rum“ gehört zu ostertag ARCHITECTS, nicht zur IVB-Tour. Bestätigung durch Florian steht aus.
- 30.12.2026: **Florian hat die Bilder ausgewählt** (18 Projekte). Maßgeblich ist `auswahl/bildauswahl.json`: Titelbild, Galerie, Making-of, Schieber (Vorher/Nachher-Paare), je mit SmugMug-Link, Dateiname und Größe. Bögen in `auswahl/smugmug/` neu erzeugt.
- S1 Tunnel: SmugMug hat nur 1 Bild. Dazu 5 Galerie- und 2 Making-of-Bilder (1920×1080, ohne Logo) in `auswahl/smugmug/s1-stills/`, aus `Z:\projekte_f\Geoconsult\2510 S1\0031 Projekt 3D\500_Render_PRE_FINAL` (Ordner von Florian genannt). Von Florian bestätigt.
- Fürs Theme offen: Galerie, Making-of und Vorher-Nachher-Schieber auf der Projektseite einbauen; Originale lädt nur ein angemeldeter Browser. Einige Projekte haben mehr als 6 Bilder, von Florian so gewählt.
- 30.12.2026: Alle ausgewählten Bilder liegen als Dateien auf SAPO in `C:\Users\flori\Documents\dronemissions-bilder\<slug>\` (nicht im Repo), JPG sRGB, lange Seite max. 2560 px, dazu 2 Videos (Lauterach). Zuordnung im Feld `lokal` in `auswahl/bildauswahl.json`. Quelle: Originale von den Laufwerken bzw. SmugMug-Download, gegen die SmugMug-Vorschau geprüft.
