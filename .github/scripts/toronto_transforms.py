from pathlib import Path
import json,hashlib
def prepare(root,add):
 for item in json.loads((Path(__file__).parent/'toronto-motion-rules.json').read_text()):
  rel=item['path'];raw=(root/rel).read_bytes();assert hashlib.sha256(raw).hexdigest()==item['before'],'Source drift: '+rel
  text=raw.decode()
  for old,new in item['replacements']:
   assert text.count(old)==1,'Unexpected replacement count: '+rel
   text=text.replace(old,new)
  data=text.encode();assert hashlib.sha256(data).hexdigest()==item['after'],'Unexpected candidate: '+rel
  add(rel,data,item['before'])
