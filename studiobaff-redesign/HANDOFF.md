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
- **Offen: Farbe.** Florian mag das Blau nicht. Varianten in `farbvarianten.png` (Schwarz, Signalorange, Tannengrün, Sand). Bei Sand: Hover-Farbe der Leistungsliste und aktiver Kapitelpunkt brauchen eine dunklere Ersatzfarbe.
