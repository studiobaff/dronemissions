#!/usr/bin/env python3
"""Korrekturen aus dem Gegenlese-Formular in studiobaff-child/lang/<code>.json übernehmen.

Aufruf (Repo-Wurzel):  python3 studiobaff-redesign/gegenlesen-formular/anwenden.py ergebnis.json [weitere.json …]
Eine Datei = das Ergebnis aus „Copy result“ (oder ein db-Dokument aus der Sammlung reviews).
Danach: ./deploy.sh theme und POST /wp-json/sb/v1/polylang?schreiben=1&sprache=<code>.
Anmerkungen (note) werden nur aufgelistet, nicht übernommen. Die Fußzeile (enthält Links) wird nur gemeldet.
"""
import json, sys, pathlib

ROOT = pathlib.Path(__file__).resolve().parents[2]
LANG = ROOT / 'studiobaff-child' / 'lang'

for f in sys.argv[1:]:
    r = json.load(open(f))
    code = r['lang']
    path = LANG / f'{code}.json'
    d = json.load(open(path))
    done, skip, notes = 0, [], []
    for c in r['changes']:
        p, old, new = c['p'], c['old'], c['new']
        if c.get('note'):
            notes.append(f"{c['label']}: {c['note']}")
        if new == old:
            continue
        parts = p.split('.')
        try:
            if parts[0] == 'strings':
                k = p[len('strings.'):]
                assert d['strings'][k] == old; d['strings'][k] = new
            elif parts[0] == 'terms':
                assert d['terms'][parts[1]] == old; d['terms'][parts[1]] = new
            elif parts[0] == 'projects':
                slug, fld = '.'.join(parts[1:-1]), parts[-1]
                assert d['projects'][slug][fld] == old; d['projects'][slug][fld] = new
            elif parts[0] == 'menu':
                i = int(parts[2]); assert d['menu']['items'][i][0] == old; d['menu']['items'][i][0] = new
            elif parts[0] == 'pages' and parts[2] == 'title':
                assert d['pages'][parts[1]]['title'] == old; d['pages'][parts[1]]['title'] = new
            elif parts[0] == 'pages':
                cont = d['pages'][parts[1]]['content']
                assert cont.count(old) == 1, 'Text nicht eindeutig'
                assert '"' not in new or 'inhalt' in p or '.z' in p, 'Anführungszeichen in Attribut'
                d['pages'][parts[1]]['content'] = cont.replace(old, new)
            else:
                skip.append(f'{p} (von Hand: {new})'); continue
            done += 1
        except (AssertionError, KeyError) as e:
            skip.append(f'{p}: {e or "alter Text passt nicht mehr"} → {new}')
    json.dump(d, open(path, 'w'), ensure_ascii=False, indent=1)
    print(f"{code} ({r.get('reviewer','?')}): {done} übernommen, {len(skip)} offen, {len(notes)} Anmerkungen")
    for s in skip: print('  OFFEN', s)
    for n in notes: print('  NOTIZ', n)
