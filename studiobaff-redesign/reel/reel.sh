#!/bin/bash
# Showreel aus Vimeo-Ausschnitten (Seek, kein Komplettdownload).
# Aufruf: reel.sh <arbeitsordner> [ohne=<index,index>]   Braucht Vimeo-Zugang (Token als Network secret).
set -e
W=${1:?Arbeitsordner}; SKIP=${2:-}
HERE=$(cd "$(dirname "$0")" && pwd)
mkdir -p "$W/n"
XF=${XF:-0.5}   # Überblendung in s (XF=0.4 ./reel.sh … für v2)
python3 -I - "${SCHNITT:-$HERE/schnitt.json}" "$SKIP" > "$W/liste.tsv" <<'PY'
import json,sys
S=json.load(open(sys.argv[1])); skip={int(x) for x in sys.argv[2].replace('ohne=','').split(',') if x}
for i,s in enumerate(S):
    if i not in skip: print(i,s['id'],s['t'],s['dauer'],s.get('crop',''),sep='\t')
PY
while IFS=$'\t' read -r i id t d crop; do
  out="$W/n/$(printf %02d $i).mp4"; [ -s "$out" ] && continue
  url=$(curl -s < /dev/null "https://api.vimeo.com/videos/$id?fields=files.rendition,files.link" | python3 -I -c "import json,sys;print([f['link'] for f in json.load(sys.stdin)['files'] if f['rendition']=='1080p'][0])")
  vf="fps=25"; [ -n "$crop" ] && vf="crop=$crop,$vf"
  vf="$vf,scale=1920:1080:flags=lanczos,setsar=1,eq=contrast=1.04:saturation=1.06,format=yuv420p"
  for try in 1 2 3 4; do
    ffmpeg -nostdin -v error -ss "$t" -i "$url" -t "$d" -an -vf "$vf" -c:v libx264 -crf 12 -preset fast -y "$out" && break
    sleep $((try*3))
  done
done < "$W/liste.tsv"
# Überblendkette
mapfile -t F < <(ls "$W"/n/*.mp4 | sort)
args=(); for f in "${F[@]}"; do args+=(-i "$f"); done
fc=""; prev="[0:v]"; off=0
for ((k=1;k<${#F[@]};k++)); do
  d=$(ffprobe -v error -show_entries format=duration -of csv=p=0 "${F[$((k-1))]}")
  off=$(python3 -c "print(round($off+$d-$XF,3))")
  fc+="$prev[$k:v]xfade=transition=fade:duration=$XF:offset=$off[x$k];"; prev="[x$k]"
done
fc+="${prev}fade=t=in:st=0:d=0.4,format=yuv420p[v]"
ffmpeg -v error "${args[@]}" -filter_complex "$fc" -map "[v]" -c:v libx264 -crf 12 -preset slow -y "$W/master.mp4"
echo "master: $(ffprobe -v error -show_entries format=duration -of csv=p=0 "$W/master.mp4") s"
