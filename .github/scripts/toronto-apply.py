from pathlib import Path
import os,re,json,hashlib,stat,subprocess,shutil
os.umask(0o077)
home=Path.home();root=(home/'torontobytes.ca/torontobytes').resolve();base=home/'seo-fix-backups/20261220-toronto'
assert (root/'artisan').is_file() and (root/'resources/legacy/static/header.php').is_file(),'Expected Toronto application unavailable'
assert b'torontobytes' in (root/'resources/legacy/static/header.php').read_bytes().lower(),'Business identity mismatch'
assert not (base/'release-state.json').exists(),'Preserve existing release journal'
base.mkdir(mode=0o700,exist_ok=True);stage=base/'stage';stage.mkdir(mode=0o700,exist_ok=False)
sha=lambda b:hashlib.sha256(b).hexdigest()
manifest=[];untouched={}
for rel in ['resources/views/pages/pricing.blade.php','config/pricing.php','resources/views/pages/website-launch.blade.php']:
 p=root/rel
 if p.is_file():untouched[rel]=sha(p.read_bytes())
def add(rel,transform):
 p=(root/rel).resolve();assert str(p).startswith(str(root)+os.sep)
 if not p.is_file():return
 before=p.read_bytes();s=before.decode('utf-8');after=transform(s).encode('utf-8')
 if after==before:return
 i=len(manifest);candidate=stage/(str(i)+('.blade.php' if rel.endswith('.blade.php') else '.php' if rel.endswith('.php') else '.js'))
 candidate.write_bytes(after);manifest.append({'path':rel,'destination':str(p),'candidate':str(candidate),'before_sha256':sha(before),'after_sha256':sha(after),'mode':stat.S_IMODE(p.stat().st_mode)})
def heading(s):
 if re.search(r'<h1\b',s):return s
 pattern=r'<h2(\s+class=["\']title-heading["\'][^>]*)>(.*?)</h2>'
 assert len(re.findall(pattern,s,re.S))==1,'Expected one legal banner heading'
 return re.sub(pattern,r'<h1\1>\2</h1>',s,count=1,flags=re.S)
for n in ['privacy','terms','disclaimer','accessibility']:add('resources/legacy/static/'+n+'.php',heading)
def inert(s):
 pattern=r'(<div\s+class="tb-ticker-content"\s+aria-hidden="true")([^>]*)(>)'
 hits=list(re.finditer(pattern,s));assert len(hits)==1,'Expected one duplicate ticker'
 if re.search(r'\binert\b',hits[0].group(2)):return s
 return re.sub(pattern,r'\1\2 inert\3',s,count=1)
for rel in ['resources/legacy/static/header.php','resources/views/partials/header.blade.php']:add(rel,inert)
def legalcss(s):
 marker=':is(.pp-page,.tc-page,.dc-page,.ac-page) :is(p,li) a'
 if marker in s:return s
 assert '<?php' in s,'Expected PHP style loader'
 return s+('\n<?php\n' if s.rstrip().endswith('?>') else '\n')+"// Legal prose links remain identifiable and readable.\necho '<style>"+marker+"{color:inherit;text-decoration:underline;text-underline-offset:3px}</style>';\n"
add('resources/legacy/static/head-css.php',legalcss)
def sourceguard(s):
 if 'if (!n.tabs) return;' in s:return s
 pattern=r'(\bi\s*=\s*"monthly";)\s*(let o = null;)'
 assert len(re.findall(pattern,s))==1,'Legacy pricing source changed: review required'
 return re.sub(pattern,r'\1\n    // Shared bundle also runs on pages without this pricing widget.\n    if (!n.tabs) return;\n    \2',s,count=1)
add('public/js/src/script.js',sourceguard)
def ming(s):
 if '},i="monthly";if(!n.tabs)return;let o=null;' in s:return s
 needle='},i="monthly";let o=null;';assert s.count(needle)==1,'Served bundle changed: review required'
 return s.replace(needle,'},i="monthly";if(!n.tabs)return;let o=null;',1)
add('public/js/min/combined.min.js',ming)
assert len(manifest)>=4 and len(manifest)<=9,'Unexpected target count'
validator=stage/'validate.php';validator.write_text('''<?php
require getenv('HOME').'/torontobytes.ca/torontobytes/vendor/autoload.php';
$app=require getenv('HOME').'/torontobytes.ca/torontobytes/bootstrap/app.php';$app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap();
foreach(array_slice($argv,1) as $file){$compiled=$file.'.compiled.php';file_put_contents($compiled,$app['blade.compiler']->compileString(file_get_contents($file)));passthru(PHP_BINARY.' -l '.escapeshellarg($compiled),$status);if($status!==0)exit($status);}
''')
blades=[m['candidate'] for m in manifest if m['path'].endswith('.blade.php')]
if blades:subprocess.run(['php',str(validator)]+blades,cwd=str(root),check=True)
for m in manifest:
 if m['path'].endswith('.php') and not m['path'].endswith('.blade.php'):subprocess.run(['php','-l',m['candidate']],check=True)
 if m['path'].endswith('.js') and shutil.which('node'):subprocess.run(['node','--check',m['candidate']],check=True)
backup=base/'originals';backup.mkdir(mode=0o700,exist_ok=False)
for i,m in enumerate(manifest):
 p=Path(m['destination']);assert sha(p.read_bytes())==m['before_sha256'],'Concurrent source change'
 b=backup/str(i);b.write_bytes(p.read_bytes());m['backup']=str(b)
(base/'release-state.json').write_text(json.dumps({'status':'staged','files':manifest,'untouched':untouched},indent=2))
changed=[]
try:
 for m in manifest:
  p=Path(m['destination']);assert sha(p.read_bytes())==m['before_sha256'],'Concurrent source change'
  tmp=p.with_name('.'+p.name+'.seo-20261220');tmp.write_bytes(Path(m['candidate']).read_bytes());os.chmod(str(tmp),m['mode']);os.replace(str(tmp),str(p));changed.append(m)
 subprocess.run(['php','artisan','view:clear'],cwd=str(root),check=True)
 for m in manifest:assert sha(Path(m['destination']).read_bytes())==m['after_sha256']
 for rel,h in untouched.items():assert sha((root/rel).read_bytes())==h,'Pricing or launch page unexpectedly changed'
 (base/'release-state.json').write_text(json.dumps({'status':'applied','files':manifest,'untouched':untouched},indent=2))
 print('TORONTO_SEO_RELEASE_APPLIED_JSON='+json.dumps({'files':len(manifest),'hashes_verified':True,'backup':'seo-fix-backups/20261220-toronto','pricing_and_launch_files_unchanged':untouched,'database_changed':False,'infrastructure_changed':False,'files_summary':[{'path':m['path'],'before':m['before_sha256'],'after':m['after_sha256']} for m in manifest]},separators=(',',':')))
except BaseException:
 for m in reversed(changed):
  p=Path(m['destination']);tmp=p.with_name('.'+p.name+'.seo-rollback');tmp.write_bytes(Path(m['backup']).read_bytes());os.chmod(str(tmp),m['mode']);os.replace(str(tmp),str(p))
 subprocess.run(['php','artisan','view:clear'],cwd=str(root),check=False)
 (base/'release-state.json').write_text(json.dumps({'status':'rolled_back','files':manifest},indent=2));print('TORONTO_RELEASE_ROLLED_BACK');raise
