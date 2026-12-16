# studiobaff – Salient Child Theme

Typografisches Layout für studiobaff.com auf Basis von Salient. Salient bleibt Eltern-Theme
(Header, Menü, Footer, Cookie-Banner, WPBakery funktionieren weiter); das Child-Theme ergänzt:

- **Projektansicht** (alle Portfolio-Einträge): Überblick Jahr · Kunde · Leistung · Bereich · Bilder,
  Bilder randabfallend, kleine Bildunterschrift, Credit vertikal im Bild, Vor/Zurück (auch Pfeiltasten),
  optional eingebettete Ansicht (iframe) für App, Panoramatour, Splat, Vimeo.
- **Projektfelder** im Portfolio-Editor: Kunde, Jahr, Leistung, Kurzbeschreibung, Link, Einbetten,
  Text-Kachel, „Auf der Startseite zeigen“, Bilder (sortierbar).
- **Credit-Feld** in der Mediathek (Bildunterschrift = WordPress-Feld „Beschriftung“).
- **Bausteine** für Seiten – als Shortcodes und als WPBakery-Elemente (Kategorie „studiobaff“):
  `[sb_hero]`, `[sb_statement]`, `[sb_services]`, `[sb_featured]`, `[sb_index]`, `[sb_clients]`,
  `[sb_profile]`, `[sb_contact]`, `[sb_head]` – Beispiele in `inc/shortcodes.php`.
- **Seitenvorlagen** „studiobaff – volle Breite“ und „studiobaff – Teaser (schwarz)“ (nur Logo, Headline, Footer – als Übergangs-Startseite: neue Seite mit dieser Vorlage anlegen und unter *Einstellungen → Lesen* als Startseite wählen).
- **REST-API**: Portfolio, Projekt-Kategorien und Felder sind freigegeben (`/wp-json/wp/v2/portfolio`),
  damit neue Projekte auch per App-Passwort angelegt werden können.
- **DE/EN**: Oberflächentexte sind für Polylang registriert (Gruppe „studiobaff“), englische Vorgaben eingebaut.
- Schriften selbst gehostet (Instrument Serif, Inter Tight – OFL), keine Verbindung zu Google.

## Installation

1. **Vollständiges Backup** (Dateien + Datenbank) beim Hoster. PHP-Version prüfen (mind. 8.0).
2. `studiobaff-child.zip` unter *Design → Themes → Theme hinzufügen → Theme hochladen* installieren.
   **Noch nicht aktivieren.**
3. Mit *Design → Themes → Live-Vorschau* beim Child-Theme prüfen. Salient-Einstellungen
   (Logo, Menü, Farben) übernimmt ein Child-Theme nicht automatisch: vor dem Aktivieren unter
   *Salient → Export* sichern und danach im Child-Theme importieren.
4. Aktivieren, dann einmalig das Einrichtungsskript (WP-CLI, z. B. per SSH beim Hoster):

   ```bash
   wp eval-file wp-content/themes/studiobaff-child/tools/setup.php
   ```

   Das ist ein Probelauf und zeigt nur an, was passieren würde. Speichern mit:

   ```bash
   wp eval-file wp-content/themes/studiobaff-child/tools/setup.php schreiben
   ```

   Es füllt die bestehenden Projekte (Kunde, Jahr, Leistung, Bilder, Unterschriften, Credits),
   legt Art-O-Mat Plus und den Gaussian Splat als **Entwurf** an und befüllt „Home – Neu 2026“
   (ID 3356) als **Entwurf**. Es löscht und veröffentlicht nichts; vorhandene Werte bleiben.
   Ohne WP-CLI: Felder im Portfolio-Editor von Hand ausfüllen.
5. „Home – Neu 2026“ in der Vorschau prüfen, dann unter *Einstellungen → Lesen* als Startseite wählen.

## Neues Projekt anlegen

*Portfolio → Neu hinzufügen*: Titel, Projekt-Kategorie, Beitragsbild, dann die Box
„studiobaff – Projektangaben“ ausfüllen und Bilder wählen. In der Mediathek bei jedem Bild
„Beschriftung“ (Bildunterschrift) und „Credit“ eintragen. Das Projekt erscheint sofort im
Verzeichnis, sortiert nach „Jahr“. Mit „Auf der Startseite zeigen“ kommt es unter „Ausgewählte Arbeiten“.

## Getestet

Lokal mit WordPress 7.3-alpha, PHP 8.3, einem Salient-Platzhalter (Header/Footer) und dem
Portfolio-Typ wie im Salient-Portfolio-Plugin. Nicht getestet mit dem echten Salient 18.2.1 –
die Abstände von Salient-Header und Container sind per CSS abgefangen, bitte in der Live-Vorschau prüfen.
