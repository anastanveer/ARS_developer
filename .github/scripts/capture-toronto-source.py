from pathlib import Path
import os,json,tarfile,hashlib,subprocess
os.umask(0o077)
root=Path.home()/'torontobytes.ca/torontobytes';base=Path.home()/'seo-fix-backups/20261220-source-review';base.mkdir(mode=0o700,exist_ok=True)
assert (root/'artisan').is_file()
allowed=[]
for rel in ['resources/legacy/static','resources/views/pages','resources/views/layouts','resources/views/partials','resources/views/components','public/js','public/css','public/image/services/systems-visuals-v1','database/content']:
 p=root/rel
 if p.is_dir():
  for f in p.rglob('*'):
   if f.is_file() and not f.is_symlink() and f.suffix.lower() in ['.php','.js','.css','.webp','.avif','.svg','.json'] and not any(x.startswith('.') for x in f.relative_to(p).parts):allowed.append(f)
for rel in ['app/Http/Controllers/PageController.php','config/pricing.php','config/seo.php','config/website-launch.php','routes/web.php','package.json','package-lock.json','composer.json','composer.lock','public/index.php','public/image/Photo-1.webp','public/image/Photo-2.webp','public/image/Photo-3.webp']:
 p=root/rel
 if p.is_file():allowed.append(p)
allowed=sorted(set(allowed));manifest={'root':'torontobytes.ca/torontobytes','files':[{'path':str(p.relative_to(root)),'sha256':hashlib.sha256(p.read_bytes()).hexdigest(),'bytes':p.stat().st_size} for p in allowed]}
try:manifest['git_head']=subprocess.check_output(['git','rev-parse','HEAD'],cwd=str(root),stderr=subprocess.DEVNULL).decode().strip()
except Exception:manifest['git_head']=None
archive=base/'toronto-current-source.tar.gz'
with tarfile.open(str(archive),'w:gz') as t:
 for p in allowed:t.add(str(p),arcname=str(p.relative_to(root)),recursive=False)
 meta=base/'SOURCE-MANIFEST.json';meta.write_text(json.dumps(manifest,indent=2));t.add(str(meta),arcname='SOURCE-MANIFEST.json')
print('OWNER_SOURCE_CAPTURE='+json.dumps({'files':len(allowed),'bytes':archive.stat().st_size,'git_head':manifest['git_head'],'archive_sha256':hashlib.sha256(archive.read_bytes()).hexdigest()},separators=(',',':')))
