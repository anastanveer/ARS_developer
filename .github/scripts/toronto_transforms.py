from pathlib import Path
import hashlib

def prepare(root,add):
 expected={'resources/legacy/static/head-css.php':'1b5459f780b5541007af67afc7eff8e6516b6752c5c747066164d9ae8bbbea3f','resources/views/layouts/app.blade.php':'0e4f8cfa3252237a1a21e4e613d3ea0af461fd81ac2c1b97695b26eb58651db8'}
 for rel,want in expected.items():
  raw=(root/rel).read_bytes();assert hashlib.sha256(raw).hexdigest()==want,'Live style loader drift'
  s=raw.decode();assert s.count('20261220-a')==1
  add(rel,s.replace('20261220-a','20261220-b').encode(),want)
