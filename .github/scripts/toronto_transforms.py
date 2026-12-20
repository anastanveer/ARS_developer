from pathlib import Path
import hashlib

def prepare(root,add):
 rel='resources/legacy/static/services.php';raw=(root/rel).read_bytes();expected='597c2623d1ef06274e2ff3b3deb18e60a610097431136eb7469e2e4eb50e54c8'
 assert hashlib.sha256(raw).hexdigest()==expected,'Current legacy services source drift'
 s=raw.decode();needle='id="tbf-tabs" role="tablist"';assert s.count(needle)==1
 add(rel,s.replace(needle,'id="tbf-tabs" role="group"').encode(),expected)
