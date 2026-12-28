# Vimeo: Einbetten freischalten

**Erledigt am 2026-12-28** über den Vimeo-Connector (MCP): Bei allen 18 Videos steht Einbetten jetzt auf „Bestimmte Domains“ (`privacy.embed = whitelist`), freigegeben ist `studiobaff.com`. Die Sichtbarkeit (`privacy.view`) wurde nicht geändert.

Vorher war Einbetten gesperrt (`privacy.embed = private`), deshalb kam die Meldung „Aufgrund seiner eigenen Datenschutzeinstellungen kann dieses Video nicht hier gespielt werden“.

Prüfung je Video:
- Vimeo-API: `privacy.embed = whitelist`, Domainliste = `studiobaff.com`, `privacy.view` wie in der Tabelle.
- Player (`player.vimeo.com/video/<ID>`) mit Referer `https://www.studiobaff.com/` und `https://studiobaff.com/`: spielt. Mit fremder Domain (`example.org`): gesperrt.
- `www.studiobaff.com` wurde ebenfalls eingetragen. Vimeo führt es nicht als eigenen Eintrag, deckt es aber über `studiobaff.com` mit ab (Player-Test oben).

Neue Videos: Einbetten in Vimeo unter Einstellungen → Datenschutz → Einbetten → „Bestimmte Domains“ → `studiobaff.com`.

| ID | Titel in Vimeo | Sichtbarkeit | Einstellungen | Einbetten (2026-12-28) |
|---|---|---|---|---|
| 158902480 | Asfinag S 1  Tunnel Donau Lobau ( Ohne Untergrunderkundung) | anybody | https://vimeo.com/manage/videos/158902480/privacy | ✅ whitelist: studiobaff.com |
| 159046924 | AthesiaIC-0-Intro | unlisted | https://vimeo.com/manage/videos/159046924/privacy | ✅ whitelist: studiobaff.com |
| 159049459 | AthesiaIC-1-Athesia Venture I | unlisted | https://vimeo.com/manage/videos/159049459/privacy | ✅ whitelist: studiobaff.com |
| 159050841 | AthesiaIC-2-Athesia Digital | unlisted | https://vimeo.com/manage/videos/159050841/privacy | ✅ whitelist: studiobaff.com |
| 159062797 | AthesiaIC-10-Award Ceremony | anybody | https://vimeo.com/manage/videos/159062797/privacy | ✅ whitelist: studiobaff.com |
| 160916857 | S1 Tunnel Donau-Lobau | anybody | https://vimeo.com/manage/videos/160916857/privacy | ✅ whitelist: studiobaff.com |
| 334322140 | Der Neue Bahnhof Lienz | anybody | https://vimeo.com/manage/videos/334322140/privacy | ✅ whitelist: studiobaff.com |
| 484194571 | Öbb Infobox Pottendorferlinie Timelapse v21 080p branded | anybody | https://vimeo.com/manage/videos/484194571/privacy | ✅ whitelist: studiobaff.com |
| 585838698 | Linz Timelapse | anybody | https://vimeo.com/manage/videos/585838698/privacy | ✅ whitelist: studiobaff.com |
| 586717325 | Timelapse Zentralraum OÖ | anybody | https://vimeo.com/manage/videos/586717325/privacy | ✅ whitelist: studiobaff.com |
| 598905445 | APG Footage Collection | anybody | https://vimeo.com/manage/videos/598905445/privacy | ✅ whitelist: studiobaff.com |
| 625159795 | Baustelleneinrichtung | anybody | https://vimeo.com/manage/videos/625159795/privacy | ✅ whitelist: studiobaff.com |
| 626618431 | ASFINAG OEGG Nationalpark Map | anybody | https://vimeo.com/manage/videos/626618431/privacy | ✅ whitelist: studiobaff.com |
| 627477471 | ASFINAG OEGG Nationalpark  Karte | anybody | https://vimeo.com/manage/videos/627477471/privacy | ✅ whitelist: studiobaff.com |
| 652586727 | APG_ZR_OÖ_rev6.5 | anybody | https://vimeo.com/manage/videos/652586727/privacy | ✅ whitelist: studiobaff.com |
| 736902942 | AST Stockerau Mitte | anybody | https://vimeo.com/manage/videos/736902942/privacy | ✅ whitelist: studiobaff.com |
| 836466072 | Ebreichsdorf_FPV_Vertikal_HD | anybody | https://vimeo.com/manage/videos/836466072/privacy | ✅ whitelist: studiobaff.com |
| 836466744 | Explore the new Ebreichsdorf trainstation | anybody | https://vimeo.com/manage/videos/836466744/privacy | ✅ whitelist: studiobaff.com |
