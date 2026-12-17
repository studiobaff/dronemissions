# Showreel

1. `schnitt.json` bearbeiten (Vimeo-ID, Start `t`, `dauer`, optional `crop`).
2. `./reel.sh /tmp/r1 [ohne=6]` → `/tmp/r1/master.mp4` (braucht Vimeo-Token als Network secret für api.vimeo.com).
3. Web-Kodierung:

```bash
ffmpeg -y -i master.mp4 -c:v libx264 -preset slow -b:v 1900k -maxrate 2800k -bufsize 4000k -pass 1 -an -f null /dev/null
ffmpeg -y -i master.mp4 -c:v libx264 -preset slow -b:v 1900k -maxrate 2800k -bufsize 4000k -pass 2 -an -movflags +faststart -pix_fmt yuv420p reel-1080.mp4
ffmpeg -y -i master.mp4 -vf scale=1280:720 -c:v libx264 -preset slow -crf 26 -maxrate 1500k -bufsize 3000k -an -movflags +faststart -pix_fmt yuv420p reel-720.mp4
ffmpeg -y -ss 0.8 -i master.mp4 -frames:v 1 -q:v 3 reel-poster.jpg
```

4. Die drei Dateien nach `studiobaff-startseite/assets/` kopieren, Version im Plugin erhöhen (Cache).
