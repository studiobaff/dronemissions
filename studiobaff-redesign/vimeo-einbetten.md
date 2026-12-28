# Vimeo: Einbetten freischalten

**Erledigt 2026-12-18** über den Vimeo-Connector: alle 18 Videos auf `embed = whitelist` mit den Domains `studiobaff.com` und `www.studiobaff.com`; Sichtbarkeit unverändert. Weitere im Code verlinkte Videos waren schon frei. Im Entwurf-Artifact (claude.ai) bleiben diese Videos gesperrt, das ist gewollt.

Stand 2026-12-18. Diese Videos verwendet die neue Seite, in Vimeo ist dort aber **Einbetten gesperrt** (`privacy.embed = private`). Darum erscheint „Aufgrund seiner eigenen Datenschutzeinstellungen kann dieses Video nicht hier gespielt werden“.

Der API-Zugang dieser Umgebung darf nur lesen (kein `edit`-Recht), daher bitte in Vimeo umstellen:

Video öffnen → Einstellungen → **Datenschutz → Einbetten** → „Bestimmte Domains“ mit `studiobaff.com` und `www.studiobaff.com` (oder „Überall“). Sichtbarkeit (öffentlich/nicht gelistet) bleibt unverändert.

Mehrere auf einmal: Vimeo-Videoverwaltung → Videos anhaken → „Datenschutz“ bzw. „Einstellungen“ → Einbetten.

| ID | Titel in Vimeo | Sichtbarkeit | Einstellungen |
|---|---|---|---|
| 158902480 | Asfinag S 1  Tunnel Donau Lobau ( Ohne Untergrunderkundung) | anybody | https://vimeo.com/manage/videos/158902480/privacy |
| 159046924 | AthesiaIC-0-Intro | unlisted | https://vimeo.com/manage/videos/159046924/privacy |
| 159049459 | AthesiaIC-1-Athesia Venture I | unlisted | https://vimeo.com/manage/videos/159049459/privacy |
| 159050841 | AthesiaIC-2-Athesia Digital | unlisted | https://vimeo.com/manage/videos/159050841/privacy |
| 159062797 | AthesiaIC-10-Award Ceremony | anybody | https://vimeo.com/manage/videos/159062797/privacy |
| 160916857 | S1 Tunnel Donau-Lobau | anybody | https://vimeo.com/manage/videos/160916857/privacy |
| 334322140 | Der Neue Bahnhof Lienz | anybody | https://vimeo.com/manage/videos/334322140/privacy |
| 484194571 | Öbb Infobox Pottendorferlinie Timelapse v21 080p branded | anybody | https://vimeo.com/manage/videos/484194571/privacy |
| 585838698 | Linz Timelapse | anybody | https://vimeo.com/manage/videos/585838698/privacy |
| 586717325 | Timelapse Zentralraum OÖ | anybody | https://vimeo.com/manage/videos/586717325/privacy |
| 598905445 | APG Footage Collection | anybody | https://vimeo.com/manage/videos/598905445/privacy |
| 625159795 | Baustelleneinrichtung | anybody | https://vimeo.com/manage/videos/625159795/privacy |
| 626618431 | ASFINAG OEGG Nationalpark Map | anybody | https://vimeo.com/manage/videos/626618431/privacy |
| 627477471 | ASFINAG OEGG Nationalpark  Karte | anybody | https://vimeo.com/manage/videos/627477471/privacy |
| 652586727 | APG_ZR_OÖ_rev6.5 | anybody | https://vimeo.com/manage/videos/652586727/privacy |
| 736902942 | AST Stockerau Mitte | anybody | https://vimeo.com/manage/videos/736902942/privacy |
| 836466072 | Ebreichsdorf_FPV_Vertikal_HD | anybody | https://vimeo.com/manage/videos/836466072/privacy |
| 836466744 | Explore the new Ebreichsdorf trainstation | anybody | https://vimeo.com/manage/videos/836466744/privacy |

**Player 2026-12-18:** Bei allen 48 verwendeten Videos Vimeo-Logo aus sowie Like, Später ansehen, Teilen und Einbetten-Knopf ausgeblendet (Pro-Konto, per Connector). Titel/Name/Bild blendet sb_video_src() per URL aus.

**Player 2026-12-18 (2):** Bei allen 48 zusätzlich Ende-Bildschirm aus (`end_screen: empty`) und Farben schwarz/weiß (Leiste 000000, Fortschritt/Bedienelemente ffffff). Neue Uploads erben das nicht: Vimeo-Konto-Defaults per API decken nur Datenschutz/Domains ab, nicht das Player-Aussehen. Einfachster Weg: in Vimeo (Web) eine Einbettungs-Vorlage „studiobaff Web“ mit diesen Werten anlegen und als Standard setzen.

**Konto-Standard 2026-12-18:** Neue Uploads: Einbetten = bestimmte Domains (studiobaff.com, www.studiobaff.com). Für Kunden-Einbettungen einzelne Videos freigeben.

**Nachgeprüft 2026-12-28:** Alle 18 Videos per API: `privacy.embed = whitelist`, `privacy.view` wie in der Tabelle. Vimeo führt in der Domainliste nur `studiobaff.com` (der Eintrag `www.studiobaff.com` wird angenommen, aber nicht separat gelistet). Player-Test je Video: Referer `https://www.studiobaff.com/` und `https://studiobaff.com/` spielt, fremde Domain gesperrt. Bei den drei nicht gelisteten Videos spielt der Player mit und ohne `?h=`-Parameter.

**Nachtrag 2026-12-28:** Für das ÖSGI-Projekt kommt 61815521 („Finale with all artists“) neu dazu. Es stand auf `embed = private` und ist jetzt `whitelist` mit `studiobaff.com`, `view = anybody` unverändert (Player-Test bestanden). Achtung: Der Domain-Eintrag allein schaltet `embed` nicht um, es braucht zusätzlich `privacy.embed = whitelist`. Die übrigen ÖSGI-Videos im Vimeo-Ordner „ÖSGI 30th anniversary“ sind weiter `private`. 327951876 (BHf Hennersdorf) ist `public` und braucht nichts.
