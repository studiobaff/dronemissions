# Anleitung: Sprachdatei für studiobaff.com erstellen

Ziel: eine Datei `studiobaff-child/lang/<code>.json` (im Repo /home/user/dronemissions) für die genannte Sprache.
Muster und Struktur: `studiobaff-child/lang/en.json` (fertige englische Fassung).
Deutsche Quelle (maßgeblich für die Bedeutung): `studiobaff-redesign/i18n-de-quelle.json`.
Übersetze aus dem Deutschen; nutze Englisch nur als Hilfe. Schreibe keine Dateien außer deiner Sprachdatei(en). Kein git.

## Kopfdaten (exakt so)
| code | locale | name | flag | order | short |
|---|---|---|---|---|---|
| cs | cs_CZ | Čeština | cz | 2 | CS |
| hu | hu_HU | Magyar | hu | 3 | HU |
| it | it_IT | Italiano | it | 4 | IT |
| sk | sk_SK | Slovenčina | sk | 5 | SK |
| fr | fr_FR | Français | fr | 6 | FR |
| ja | ja | 日本語 | jp | 7 | JA |
| no | nb_NO | Norsk | no | 8 | NO |
| nl | nl_NL | Nederlands | nl | 9 | NL |
| es | es_ES | Español | es | 10 | ES |
| pt | pt_PT | Português | pt | 11 | PT |

## Regeln
1. **Gleiche Schlüssel wie en.json**: `strings` (alle deutschen Schlüssel übernehmen, nur Werte übersetzen), `footer`, `menu`, `terms`, `pages` (gleiche Seiten-IDs), `projects` (gleiche Projekt-Schlüssel).
2. **Shortcodes unverändert**: in `pages.*.content` dieselbe Shortcode-Struktur und dieselben Attribute wie in en.json (`bild="3156"`, `ton=…`, `anzahl=…`, Bild-IDs nach `|` bei sb_services, `adresse="ja"`, `telefon=…`). Übersetzt werden nur Texte (Attributwerte wie titel/lead/info/intro/label/button/rechts/name und die Inhalte). Platzhalter `{page:3397}`, `{clients:3398}`, `{clients:3401}`, `{imprint}`, `{privacy}`, `{contact}` exakt übernehmen. Keine doppelten Anführungszeichen `"` innerhalb von Attributwerten (typografische Anführungszeichen sind ok). `<em>…</em>` und `<br>` an den sinngemäß passenden Stellen behalten.
3. **Nichts erfinden**: nur übersetzen, keine neuen Aussagen, Zahlen, Kunden oder Jahre. Eigennamen bleiben (ÖBB Infra, ASFINAG, STRABAG, ostertag ARCHITECTS, Art-O-Mat Plus, Weltapotheke, Apotheke im Auhofcenter, Hussl ST6N, ATV+, Schauspielhaus, Pottendorfer Linie → gängige Form ok, Ortsnamen wie Ebreichsdorf/Lustenau/Lienz bleiben). Firmenbuch/UID im Impressum bleiben, nur Bezeichnungen übersetzen. Adresse: „Gentzgasse 6/17, 1180 Wien“ – Stadtname in der Zielsprache ok (Vienne, Viena, Vídeň, Bécs, ウィーン …), Land „Austria/Österreich“ übersetzen.
4. **Ton**: knapp, sachlich, professionell, wie eine Studio-Website (Fotografie, 3D-Visualisierung, Film, Drohne, Spatial Capture, Web für Infrastruktur/Architektur). Fachbegriffe korrekt (Gaussian Splat, Photogrammetrie, UVP = Umweltverträglichkeitsprüfung, Park-and-Ride, Tübbinge, Schildvortrieb, Vereisung bei Querschlägen). Anrede so, wie es auf B2B-Websites der Sprache üblich ist (Französisch „vous“, Deutsch-Sie-Äquivalent; Niederländisch/Norwegisch/Schwedisch-typisch eher du/je – üblich wählen).
5. **Fußzeile**: Datenschutz und AGB als „(auf Deutsch)“ in der Zielsprache kennzeichnen, wie in en.json.
6. **Menü**: `menu.name` = "Main menu – <SHORT> 2026", items: dieselben Seiten-IDs 3397, 3398, 3399, 3400 mit übersetzten Labels.
7. **Slugs** (`pages.*.slug`): nur Kleinbuchstaben a–z, Ziffern, Bindestrich, ohne Akzente. Landessprachliches Wort, IMMER mit Suffix `-<code>`, z. B. `sluzby-cs`, `projekty-cs`, `kontakt-cs`, `home-cs` (Startseite immer `home-<code>`). Japanisch: englische Wörter + `-ja` (`services-ja`).
8. **Japanisch zusätzlich**: jedes Projekt bekommt ein Feld `"s"` = ASCII-Slug (englisch/romaji) mit Suffix `-ja`, z. B. `"s": "lustenau-station-ja"`. Andere Sprachen brauchen kein "s".
9. **Projektfelder**: `t` Titel, `l` Leistung, `x` Beschreibung, `c` Claim, `k` Kunde. Nur Felder angeben, die es in der deutschen Quelle gibt (bzw. in en.json). `k` nur für `freie-zeitraffer` („frei“ = freie Arbeit) und `anschlussstelle-stockerau-mitte` („ASFINAG und ÖBB Infra“).
10. **strings**: auch Bildunterschriften/Credits übersetzen (z. B. „Fotografie: studiobaff“). „Projekte“ und „Kunden“ stehen hinter einer Zahl („36 projects“), daher klein/als Zählwort wie in en.json. „Bereiche“ ebenso („7 fields“).
11. Am Ende prüfen: `python3 -m json.tool <datei>` fehlerfrei; alle Schlüssel aus en.json vorhanden: 
    `python3 -c "import json,sys;a=json.load(open('studiobaff-child/lang/en.json'));b=json.load(open(sys.argv[1]));[print('FEHLT',k,x) for k in ['strings','terms','pages','projects'] for x in a[k] if x not in b[k]]" studiobaff-child/lang/<code>.json`
    und in `pages.*.content` dieselbe Anzahl `[` wie in en.json.

Antworte am Ende knapp: Datei(en) geschrieben, Prüfung ok, Unsicherheiten bei einzelnen Begriffen (max. 5 Zeilen pro Sprache).
