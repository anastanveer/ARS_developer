from pathlib import Path
import json,hashlib
from toronto_patch import headings,logo,selectors

def prepare(root,add):
 base=Path(__file__).parent;expected=json.loads((base/'transform-before.json').read_text())
 for rel,want in expected.items():
  raw=(root/rel).read_bytes();assert hashlib.sha256(raw).hexdigest()==want,'Source drift: '+rel
  s=raw.decode()
  if rel in ['resources/legacy/static/index.php','resources/views/pages/home.blade.php']:s=headings(s)
  elif rel in ['resources/legacy/static/header.php','resources/views/partials/header.blade.php']:s=logo(s)
  elif rel in ['public/js/src/script.js','public/js/min/combined.min.js']:s=selectors(s)+(base/'landmark-enhancement.js').read_text()
  elif rel in ['resources/legacy/static/head-css.php','resources/views/layouts/app.blade.php']:
   assert s.count('20261220-b')==1;s=s.replace('20261220-b','20261220-c')
   if rel=='resources/views/layouts/app.blade.php':
    assert s.count('combined.min.js?v=bfe5467babce')==1;s=s.replace('combined.min.js?v=bfe5467babce','combined.min.js?v=seo-20261220-c')
  elif rel=='resources/legacy/static/footer.php':
   assert s.count('combined.min.js?v=seo-20261220-b')==1;s=s.replace('combined.min.js?v=seo-20261220-b','combined.min.js?v=seo-20261220-c')
  else:raise AssertionError('Unexpected source target')
  add(rel,s.encode(),want)
