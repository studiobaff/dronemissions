=== studiobaff Deploy ===
Lässt Claude (bzw. jeden Administrator mit Anwendungspasswort) Updates von
studiobaff-child, studiobaff-startseite und studiobaff-deploy per REST einspielen.
Andere Pakete werden abgelehnt. ZIP-Inhalt muss im Ordner <slug>/ liegen.

POST /wp-json/sb-deploy/v1/install?type=theme&slug=studiobaff-child&activate=1   (Body: ZIP)
GET  /wp-json/sb-deploy/v1/status
POST /wp-json/sb-deploy/v1/flush

Abschalten: Plugin deaktivieren oder das Anwendungspasswort widerrufen.
