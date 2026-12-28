# Ebenfurth Kran: lokale Ausschnitte fürs Showreel

Projekt: Ersatzbrücke Ebenfurth, ÖBB-Infrastruktur, Oktober 2026. Alles studiobaff-Material, ohne Ton.
Gesichtet und exportiert am 28.12.2026 in der lokalen Sitzung (Laufwerk G:).

Alle Clips: 1920×1080, 25 fps, 4,0 s, H.264 yuv420p, ohne Ton, je unter 10 MB.
Export wie vorgegeben (`-ss <start> -i <quelle> -t 4 -an -vf "fps=25,scale=1920:1080:flags=lanczos,setsar=1,format=yuv420p" -c:v libx264 -preset slow`).
CRF 14, wo das unter 10 MB blieb, sonst 16 bzw. 18 (siehe Tabelle).
Schnittprüfung `select='gt(scene,0.2)'`: in keinem Clip ein Treffer, also kein harter Schnitt.
Alle Quellen sind 16:9, deshalb gibt es keine 9:16-Fassung.

## Clips

| Clip | Motiv | Quelldatei (voller Pfad) | Start | Dauer | Format/CRF | Auffälligkeiten |
|---|---|---|---|---|---|---|
| `kranaufbau_1.mp4` | Kranaufbau: Liebherr LTM 1650 (Eisele) richtet den Ausleger auf, daneben fährt der Ballast-Lkw vor | `G:\ÖBB\Ebenfurth\input\OsmoAction6A\DJI_002_A01\DJI_20261009153441_0004_D_A001.MP4` | 24,0 s | 4 s | Quelle 3840×2160 25p Zeitraffer, CRF 14 | Kein Text, kein Logo. Zeitraffer, Wolken ziehen schnell. Firmenschriftzug „EISELE“ am Kran (echt, keine Einblendung). |
| `kranaufbau_2.mp4` | Ballast laden: Kran hebt die Gegengewichtsplatten, Abendlicht beginnt | gleiche Datei wie oben | 60,0 s | 4 s | 3840×2160 25p, CRF 18 | Kein Text. Gleiche Kameraposition wie kranaufbau_1, im Reel also nicht direkt hintereinander setzen. |
| `kranaufbau_3.mp4` | Kranaufbau aus der Luft: gelber Liebherr in der Baugrube, Ausleger schräg aufgerichtet, blauer Himmel | `G:\ÖBB\Ebenfurth\Video\delivery\2026_10\OeBB_Ebenfurth_Okt2026_Footage_Collection_Vimeo.mp4` | 93,0 s (1:33) | 4 s | 3840×2160 25p, CRF 14 | Kein Text. Die Quelle ist ein Schnitt (Footage Collection), kein Rohclip. Schnitte bei 1:32 und 1:40, das Fenster liegt dazwischen. Dieselbe Einstellung trägt in der Kran-16:9-Fassung (ab 0:08) die Bauchbinde „Mittwoch – Aufbau mit 175 t Gegengewicht“. Den Rohclip habe ich nicht gefunden. |
| `sonnenuntergang_1.mp4` | Kran am Abend: Sonne knapp über dem Horizont hinter dem Kran, Ballast steht | `G:\ÖBB\Ebenfurth\input\OsmoAction6A\DJI_002_A01\DJI_20261009153441_0004_D_A001.MP4` | 80,0 s | 4 s | 3840×2160 25p, CRF 16 | Kein Text. Gegenlicht mit Sonnenstern links. Etwa 17:45 Uhr, geschätzt aus Start 15:34 und Dateiende 18:07. |
| `sonnenuntergang_2.mp4` | Kran am Abend: rosa Wolken, Haken hängt, Lkw-Rücklichter | gleiche Datei wie oben | 86,0 s | 4 s | 3840×2160 25p, CRF 16 | Kein Text. Letzte Sekunden des Zeitraffers (Datei endet bei 91,6 s). |
| `sonnenaufgang_1.mp4` | **Morgen statt Abend:** Kran und Turmdrehkran vor orangem Himmel | `G:\ÖBB\Ebenfurth\input\OsmoAction6A\DJI_002_A01\DJI_20261009065439_0003_D_A001.MP4` | 2,0 s | 4 s | 3840×2160 25p, CRF 16 | Kein Text. **Sonnenaufgang** am 9.10.2026, die Aufnahme beginnt um 06:54. Sieht wie ein Abendhimmel aus, ist aber keiner. Die Footage Collection zeigt ihn bei 3:04. |

## Herkunft und Befunde

- Die Kran-Rohclips vom Oktober liegen nicht unter `G:\ÖBB\Ebenfurth\Video`, sondern unter `G:\ÖBB\Ebenfurth\input`
  (Mavic 3 Cine `104MEDIA`, Osmo Action 6 A–D, 5.–11.10.2026). Der Ordner `Video` hat nur die fertigen Fassungen in `delivery`.
- `Kran_Ballast_Loading_9x16_Gelb_Liebherr_Eisele_v1.mp4` (1080×1920, 23,8 s) hat die ganze Zeit eine Terminal-Einblendung
  („Liebherr LTM 1650 / weight … 106 t / loading ballast … +175 t“) und einen Fortschrittsbalken. Für das Reel taugt er so nicht.
  Er stammt aus dem Querformat-Zeitraffer `OsmoAction6A\DJI_002_A01\DJI_20261009153441_0004_D_A001.MP4` (Freitag, 9.10., ab 15:34).
  Deshalb habe ich aus dieser 16:9-Datei ohne Text exportiert.
- Laut Bauchbinde der Kran-16:9-Fassung zeigt dieser Zeitraffer „Freitag Abend – zweiter Aufbau auf der Nordseite“, also nicht den ersten Aufbau vom Mittwoch.
- Die Mavic-Flüge vom 7.10. (0681–0694) zeigen den blauen Kran (Felbermayr), nicht den gelben. Die Flüge 0726/0727 vom 9.10. zeigen den gelben Kran eingefahren beim Umsetzen, ohne Aufbau.
- Echte Abendbilder des gelben Krans habe ich nur in diesem einen Zeitraffer gefunden. Die Nachtbilder (Einhub, 10./11.10.) sind keine Sonnenuntergänge.
- Die Kran-Fassungen in `delivery` (16:9 und 9:16) tragen alle gelbe Bauchbinden. Die Footage Collection hat keine Texte.

## Dateien in diesem Ordner

- `bestand.md`: alle Videodateien unter `G:\ÖBB\Ebenfurth\Video` mit Auflösung, fps, Codec, Dauer und Datum (ffprobe)
- `ks_Kran_Ballast_9x16_Gelb.jpg`, `ks_Kran_16x9_Gelb.jpg`, `ks_Footage_Collection_16x9.jpg`: Kontaktbögen der Lieferfassungen, ein Bild alle 2 s
- `ks_OsmoAction6A_20261009_1534_0004.jpg`, `ks_OsmoAction6A_20261009_0654_0003.jpg`: Kontaktbögen der beiden Rohzeitraffer (Keyframes, etwa alle 2 s)
