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
