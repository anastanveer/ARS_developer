from pathlib import Path
import os, json, hashlib, zipfile, subprocess, stat, sys, importlib.util
os.umask(0o077)
brand=sys.argv[1]
assert brand == 'ars'
home=Path.home();base=home/('seo-fix-backups/20261221-'+brand+'-gsc-hub')
app=(home/('arsdeveloper_app' if brand=='ars' else 'torontobytes.ca/torontobytes')).resolve()
web=(home/'arsdeveloper.co.uk').resolve() if brand=='ars' else app/'public'
assert (app/'artisan').is_file() and web.is_dir(),'Expected application unavailable'
sha=lambda b:hashlib.sha256(b).hexdigest()
state=base/'release-state.json'
if state.exists():
 prior=json.loads(state.read_text())
 assert prior['status']=='applied','Prior unfinished release needs review'
 assert all(Path(m['destination']).is_file() and sha(Path(m['destination']).read_bytes())==m['after_sha256'] for m in prior['files']),'Applied release drift'
 repaired=[]
 for m in prior['files']:
  if m['before_sha256'] is None and m['path'].startswith('public/'):
   parent=Path(m['destination']).parent
   while parent!=web:
    assert os.path.commonpath([str(parent),str(web)])==str(web)
    mode=stat.S_IMODE(parent.stat().st_mode)
    if mode==0o700:
     os.chmod(parent,0o755);repaired.append(str(parent.relative_to(web)))
    parent=parent.parent
 print(brand.upper()+'_GSC_HUB_ALREADY_APPLIED_JSON='+json.dumps({'hashes_verified':True,'public_directories_repaired':sorted(set(repaired))}));sys.exit(0)
stage=base/'stage';stage.mkdir(mode=0o700,exist_ok=True)
manifest=[]
def destination(rel):
 assert not rel.startswith('/') and '..' not in Path(rel).parts
 p=(web/rel[7:] if rel.startswith('public/') else app/rel).resolve()
 assert os.path.commonpath([str(p),str(web if rel.startswith('public/') else app)])==str(web if rel.startswith('public/') else app)
 return p
def add(rel,data,expected):
 p=destination(rel)
 assert (not p.exists() if expected is None else p.is_file() and sha(p.read_bytes())==expected),'Live source drift: '+rel
 suffix='.blade.php' if rel.endswith('.blade.php') else Path(rel).suffix
 candidate=stage/(str(len(manifest))+suffix);candidate.write_bytes(data)
 manifest.append({'path':rel,'destination':str(p),'candidate':str(candidate),'before_sha256':expected,'after_sha256':sha(data),'mode':stat.S_IMODE(p.stat().st_mode) if p.exists() else 0o644})
with zipfile.ZipFile(base/'release.zip') as z:
 package=json.loads(z.read('manifest.json'));assert package['brand']==brand
 for m in package['files']:
  data=z.read(m['payload']);assert sha(data)==m['after_sha256'];add(m['path'],data,m['before_sha256'])
untouched={}
if brand=='toronto':
 for rel in ['config/pricing.php','config/website-launch.php','database/content/system-offers.php','resources/views/pages/pricing.blade.php','resources/views/pages/website-launch.blade.php']:
  p=app/rel
  if p.is_file():untouched[rel]=sha(p.read_bytes())
 spec=importlib.util.spec_from_file_location('transforms',base/'toronto_transforms.py');module=importlib.util.module_from_spec(spec);spec.loader.exec_module(module)
 module.prepare(app,add)
assert 1<=len(manifest)<=35,'Unexpected release scope'
# Bootstrap the current application to validate Blade without exporting any source.
validator=stage/'validate.php'
validator.write_text('''<?php
$root=$argv[1];$loader=require $root.'/vendor/autoload.php';
if ($loader->isClassMapAuthoritative()) { fwrite(STDERR,"New helpers need an autoloader review\\n"); exit(1); }
$app=require $root.'/bootstrap/app.php';$app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap();
foreach(array_slice($argv,2) as $file){$compiled=$file.'.compiled.php';file_put_contents($compiled,$app['blade.compiler']->compileString(file_get_contents($file)));passthru(PHP_BINARY.' -l '.escapeshellarg($compiled),$status);if($status!==0)exit($status);}
''')
subprocess.run(['php',str(validator),str(app)]+[m['candidate'] for m in manifest if m['path'].endswith('.blade.php')],cwd=app,check=True)
for m in manifest:
 if m['path'].endswith('.php') and not m['path'].endswith('.blade.php'):subprocess.run(['php','-l',m['candidate']],check=True)
allowed={'app/Http/Middleware/ForcePrimaryDomain.php','routes/web.php','resources/views/pages/app-development.blade.php','resources/views/pages/software-development.blade.php','resources/views/pages/design-and-branding.blade.php'}
assert {m['path'] for m in manifest} == allowed, 'Unexpected production file list'
cache_probe=r"require 'vendor/autoload.php';$app=require 'bootstrap/app.php';$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();echo $app->routesAreCached() ? 'yes' : 'no';"
routes_were_cached=subprocess.check_output(['php','-r',cache_probe],cwd=app,universal_newlines=True).strip()=='yes'
route_cache_command=['php','artisan','route:cache' if routes_were_cached else 'route:clear']
backup=base/'originals';backup.mkdir(mode=0o700,exist_ok=False)
for i,m in enumerate(manifest):
 p=Path(m['destination']);want=m['before_sha256']
 assert (not p.exists() if want is None else p.is_file() and sha(p.read_bytes())==want),'Concurrent source change'
 if want is not None:
  b=backup/str(i);b.write_bytes(p.read_bytes());m['backup']=str(b)
state.write_text(json.dumps({'status':'staged','files':manifest,'untouched':untouched},indent=2))
changed=[]
try:
 # Add assets and helpers before the templates that reference them.
 order=sorted(manifest,key=lambda m:(m['before_sha256'] is not None,m['path']))
 for m in order:
  p=Path(m['destination']);want=m['before_sha256'];assert (not p.exists() if want is None else sha(p.read_bytes())==want),'Concurrent source change'
  missing=[];parent=p.parent
  while not parent.exists():missing.append(parent);parent=parent.parent
  for directory in reversed(missing):
   directory.mkdir(mode=0o755);os.chmod(directory,0o755)
  tmp=p.with_name('.'+p.name+'.owner-performance');tmp.write_bytes(Path(m['candidate']).read_bytes());os.chmod(tmp,m['mode']);os.replace(tmp,p);changed.append(m)
 subprocess.run(['php','artisan','view:clear'],cwd=app,check=True)
 subprocess.run(route_cache_command,cwd=app,check=True)
 for m in manifest:assert sha(Path(m['destination']).read_bytes())==m['after_sha256'],'Final file hash mismatch'
 for rel,want in untouched.items():assert sha((app/rel).read_bytes())==want,'Preserved content changed'
 state.write_text(json.dumps({'status':'applied','files':manifest,'untouched':untouched},indent=2))
 print(brand.upper()+'_GSC_HUB_RELEASE_JSON='+json.dumps({'status':'applied','files':len(manifest),'backup':str(base.relative_to(home)),'hashes_verified':True,'database_changed':False,'configuration_changed':False,'preserved':untouched,'files_summary':[{'path':m['path'],'before':m['before_sha256'],'after':m['after_sha256']} for m in manifest]},separators=(',',':')))
except BaseException:
 for m in reversed(changed):
  p=Path(m['destination'])
  if m['before_sha256'] is None:p.unlink(missing_ok=True)
  else:
   tmp=p.with_name('.'+p.name+'.owner-rollback');tmp.write_bytes(Path(m['backup']).read_bytes());os.chmod(tmp,m['mode']);os.replace(tmp,p)
 subprocess.run(['php','artisan','view:clear'],cwd=app,check=False)
 subprocess.run(route_cache_command,cwd=app,check=False)
 state.write_text(json.dumps({'status':'rolled_back','files':manifest,'untouched':untouched},indent=2));print(brand.upper()+'_GSC_HUB_RELEASE_ROLLED_BACK');raise
