#!/usr/bin/env bash
# Spielt Theme/Plugins über das Plugin „studiobaff Deploy“ ein.
# Aufruf: ./deploy.sh theme   |  ./deploy.sh plugin studiobaff-startseite
# Anmeldung: Header X-Sb-Auth wird vom Proxy der Claude-Umgebung gesetzt.
set -euo pipefail
cd "$(dirname "$0")"
SITE=https://www.studiobaff.com
TYPE=${1:-theme}; SLUG=${2:-studiobaff-child}
rm -f "$SLUG.zip" && zip -qr "$SLUG.zip" "$SLUG" -x '*/.DS_Store'
curl -sS -m 180 -X POST -H 'Content-Type: application/zip' --data-binary @"$SLUG.zip" \
  "$SITE/wp-json/sb-deploy/v1/install?type=$TYPE&slug=$SLUG&activate=1"
echo
