from pathlib import Path
import os,sys,json,hashlib,zipfile,subprocess,stat
os.umask(0o077)
home=Path.home();app=(home/'arsdeveloper_app').resolve();web=(home/'arsdeveloper.co.uk').resolve()
base=home/'seo-fix-backups/20261220-ars';archive=base/'release.zip'
assert app.is_dir() and web.is_dir(),'Expected ARS installation unavailable'
assert not (base/'release-state.json').exists(),'Existing release journal must be preserved'
sha=lambda b:hashlib.sha256(b).hexdigest()
with zipfile.ZipFile(str(archive)) as z:
 manifest=json.loads(z.read('manifest.json'))
 assert len(manifest)==11 and len({m['path'] for m in manifest})==11
 allowed={'app/Support/ServicePageImages.php','public/assets/css/ars-2026.css','resources/views/layouts/header.blade.php',*['resources/views/pages/'+n+'.blade.php' for n in ['app-development','design-and-branding','digital-marketing','search-engine-optimization','seo-service-page','software-development','solution-page','web-design-development']]}
 assert {m['path'] for m in manifest}==allowed,'Unexpected release target'
 stage=base/'stage';stage.mkdir(mode=0o700,exist_ok=True)
 for i,m in enumerate(manifest):
  rel=m['path'];p=(web/rel[7:] if rel.startswith('public/') else app/rel).resolve()
  assert (str(p).startswith(str(web)+os.sep) if rel.startswith('public/') else str(p).startswith(str(app)+os.sep)),'Unexpected resolved path'
  assert p.is_file() and sha(p.read_bytes())==m['before_sha256'],'Live source drift: '+rel
  data=z.read(m['payload']);assert sha(data)==m['after_sha256'],'Payload hash mismatch'
  candidate=stage/(str(i)+('.blade.php' if rel.endswith('.blade.php') else '.php' if rel.endswith('.php') else '.css'))
  candidate.write_bytes(data);m.update(destination=str(p),candidate=str(candidate),mode=stat.S_IMODE(p.stat().st_mode))
validator=stage/'validate.php'
validator.write_text('''<?php
require getenv('HOME').'/arsdeveloper_app/vendor/autoload.php';
$app=require getenv('HOME').'/arsdeveloper_app/bootstrap/app.php';
$app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap();
foreach(array_slice($argv,1) as $file){$compiled=$file.'.compiled.php';file_put_contents($compiled,$app['blade.compiler']->compileString(file_get_contents($file)));passthru(PHP_BINARY.' -l '.escapeshellarg($compiled),$status);if($status!==0)exit($status);}
''')
subprocess.run(['php',str(validator)]+[m['candidate'] for m in manifest if m['path'].endswith('.blade.php')],cwd=str(app),check=True)
for m in manifest:
 if m['path'].endswith('.php') and not m['path'].endswith('.blade.php'):subprocess.run(['php','-l',m['candidate']],check=True)
backup=base/'originals';backup.mkdir(mode=0o700,exist_ok=False)
# Back up every reviewed file before changing any production file.
for i,m in enumerate(manifest):
 p=Path(m['destination']);assert sha(p.read_bytes())==m['before_sha256'],'Source changed during validation'
 b=backup/str(i);b.write_bytes(p.read_bytes());m['backup']=str(b)
(base/'release-state.json').write_text(json.dumps({'status':'staged','files':manifest},indent=2))
changed=[]
try:
 for m in manifest:
  p=Path(m['destination']);assert sha(p.read_bytes())==m['before_sha256'],'Concurrent source change'
  temp=p.with_name('.'+p.name+'.seo-20261220');temp.write_bytes(Path(m['candidate']).read_bytes());os.chmod(str(temp),m['mode']);os.replace(str(temp),str(p));changed.append(m)
 subprocess.run(['php','artisan','view:clear'],cwd=str(app),check=True)
 for m in manifest:assert sha(Path(m['destination']).read_bytes())==m['after_sha256']
 (base/'release-state.json').write_text(json.dumps({'status':'applied','files':manifest},indent=2))
 print('ARS_SEO_RELEASE_APPLIED_JSON='+json.dumps({'files':len(manifest),'hashes_verified':True,'backup':'seo-fix-backups/20261220-ars','database_changed':False,'configuration_changed':False,'files_summary':[{'path':m['path'],'before':m['before_sha256'],'after':m['after_sha256']} for m in manifest]},separators=(',',':')))
except BaseException:
 for m in reversed(changed):
  p=Path(m['destination']);tmp=p.with_name('.'+p.name+'.seo-rollback');tmp.write_bytes(Path(m['backup']).read_bytes());os.chmod(str(tmp),m['mode']);os.replace(str(tmp),str(p))
 subprocess.run(['php','artisan','view:clear'],cwd=str(app),check=False)
 (base/'release-state.json').write_text(json.dumps({'status':'rolled_back','files':manifest},indent=2));print('ARS_RELEASE_ROLLED_BACK');raise
