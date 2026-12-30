"""Scoped dependency release: private staging, atomic directory exchange, no data jobs."""
from pathlib import Path,PurePosixPath
import atexit,ctypes,hashlib,json,os,shutil,subprocess,sys,tarfile,urllib.request,urllib.error
from html.parser import HTMLParser
SPEC={'site': 'ars', 'app': '/home/arsdojcg/arsdeveloper_app', 'web': '/home/arsdojcg/arsdeveloper.co.uk', 'origin': 'https://arsdeveloper.co.uk', 'backup': '/home/arsdojcg/seo-fix-backups/20261230-ars-php-security-v4', 'upload': '/home/arsdojcg/seo-fix-backups/20261230-ars-php-security-v4.tar.gz', 'before_lock': 'c82a3b435e32ece78b423b0f4c074537f9e49b33c3f30e770d49446ed3fee4dc', 'after_lock': '5992eb7aec5f74e6969cea39c37c06ed1b9bb6b87d215f493e8a5703b1334ed4', 'composer_json': '2f3f7d4594e33a7f1334531aadcea0e4f49cf3941d0b9e68f64e52107c234cf8', 'production_versions': {'brick/math': '0.14.8', 'carbonphp/carbon-doctrine-types': '3.2.1', 'dflydev/dot-access-data': 'v3.0.3', 'doctrine/inflector': '2.1.1', 'doctrine/lexer': '3.0.3', 'dragonmantank/cron-expression': 'v3.6.1', 'egulias/email-validator': '4.0.7', 'fruitcake/php-cors': 'v1.4.0', 'graham-campbell/result-type': 'v1.2.0', 'guzzlehttp/guzzle': '7.19.2', 'guzzlehttp/promises': '2.6.5', 'guzzlehttp/psr7': '2.13.9', 'guzzlehttp/uri-template': 'v1.0.11', 'laravel/framework': 'v12.78.0', 'laravel/prompts': 'v0.3.29', 'laravel/serializable-closure': 'v2.2.0', 'laravel/tinker': 'v2.11.1', 'league/commonmark': '2.12.2', 'league/config': 'v1.2.0', 'league/flysystem': '3.36.0', 'league/flysystem-local': '3.35.3', 'league/mime-type-detection': '1.17.0', 'league/uri': '7.10.1', 'league/uri-interfaces': '7.10.1', 'monolog/monolog': '3.14.0', 'nesbot/carbon': '3.17.0', 'nette/schema': 'v1.4.0', 'nette/utils': 'v4.1.7', 'nikic/php-parser': 'v5.10.0', 'nunomaduro/termwind': 'v2.4.1', 'phpoption/phpoption': '1.10.0', 'psr/clock': '1.0.0', 'psr/container': '2.0.2', 'psr/event-dispatcher': '1.0.0', 'psr/http-client': '1.0.3', 'psr/http-factory': '1.1.0', 'psr/http-message': '2.0', 'psr/log': '3.0.2', 'psr/simple-cache': '3.0.0', 'psy/psysh': 'v0.12.24', 'ralouphie/getallheaders': '3.0.3', 'ramsey/collection': '2.1.1', 'ramsey/uuid': '4.10.0', 'symfony/clock': 'v7.4.28', 'symfony/console': 'v7.4.28', 'symfony/css-selector': 'v7.4.28', 'symfony/deprecation-contracts': 'v3.8.1', 'symfony/error-handler': 'v7.4.28', 'symfony/event-dispatcher': 'v7.4.17', 'symfony/event-dispatcher-contracts': 'v3.8.1', 'symfony/finder': 'v7.4.28', 'symfony/http-foundation': 'v7.4.28', 'symfony/http-kernel': 'v7.4.28', 'symfony/mailer': 'v7.4.28', 'symfony/mime': 'v7.4.28', 'symfony/polyfill-ctype': 'v1.37.0', 'symfony/polyfill-intl-grapheme': 'v1.44.1', 'symfony/polyfill-intl-idn': 'v1.43.0', 'symfony/polyfill-intl-normalizer': 'v1.43.0', 'symfony/polyfill-mbstring': 'v1.44.1', 'symfony/polyfill-php80': 'v1.43.0', 'symfony/polyfill-php83': 'v1.44.1', 'symfony/polyfill-php84': 'v1.43.0', 'symfony/polyfill-php85': 'v1.44.0', 'symfony/polyfill-time': 'v1.42.0', 'symfony/polyfill-uuid': 'v1.43.0', 'symfony/process': 'v7.4.28', 'symfony/routing': 'v7.4.28', 'symfony/service-contracts': 'v3.8.1', 'symfony/string': 'v7.4.28', 'symfony/translation': 'v7.4.28', 'symfony/translation-contracts': 'v3.8.1', 'symfony/uid': 'v7.4.28', 'symfony/var-dumper': 'v7.4.28', 'tijsverkoyen/css-to-inline-styles': 'v2.4.0', 'vlucas/phpdotenv': 'v5.8.1', 'voku/portable-ascii': '2.1.2'}, 'framework': '12.78.0', 'source_guards': {'app/Http/Controllers/Admin/AdminAuthController.php': 'e1ef091beb951790020a05fefb7c5a5732fc067b6804632c3a4ae8d32b1bf6f4', 'app/Http/Controllers/WhatsAppWebhookController.php': '2aac2f31fa01d199ff81d7b2db2daf37e55cf7b2b2de293fea92f9052666d200', 'config/whatsapp.php': '8d0f392721167213169c52d7eee885d98af8f32007100f715c415e885d07ce15', 'app/Models/WhatsAppWebhookLog.php': 'e860a0b45116aab8b19c6ffc2ec0088b6ebfe24e159fae05307f58aae2d20223'}, 'source_commit': '1985d63517aa678e377242fb9e884dd56b416ec9', 'asset_dirs': ['assets', 'build'], 'public_paths': ['/', '/contact', '/custom-crm-development', '/erp-software-development', '/admin/login', '/sitemap.xml', '/robots.txt'], 'head_paths': ['/contact', '/admin/login']}
APP=Path(SPEC['app']);WEB=Path(SPEC['web']);BACK=Path(SPEC['backup']);UPLOAD=Path(SPEC['upload'])
PHP='/usr/local/bin/php';sha=lambda b:hashlib.sha256(b).hexdigest()
class Page(HTMLParser):
    def __init__(self):
        HTMLParser.__init__(self);self.parts=[];self.text=[];self.skip=0;self.schema=None;self.schemas=[]
    def handle_starttag(self,tag,attrs):
        a=dict(attrs)
        if tag in ['meta','link','a','form','input','textarea','select','button','h1']:
            if (tag=='meta' and a.get('name')=='csrf-token'):a['content']='CSRF_TOKEN'
            if (tag=='input' and a.get('name')=='_token'):a['value']='CSRF_TOKEN'
            self.parts.append([tag,a])
        if tag in ['script','style']:
            self.skip+=1
            if tag=='script' and a.get('type')=='application/ld+json':self.schema=''
    def handle_endtag(self,tag):
        if tag in ['script','style']:
            self.skip=max(0,self.skip-1)
            if tag=='script' and self.schema is not None:
                self.schemas.append(json.loads(self.schema));self.schema=None
    def handle_data(self,value):
        if self.schema is not None:self.schema+=value
        if not self.skip and value.strip():self.text.append(value.strip())
def parse(doc):
    p=Page();p.feed(doc);return {'parts':p.parts,'text':p.text,'schemas':p.schemas}

def run(args,cwd,env=None):
 r=subprocess.run(args,cwd=str(cwd),env=env,stdout=subprocess.PIPE,stderr=subprocess.PIPE,universal_newlines=True)
 if r.returncode!=0 and BACK.exists():
  diagnostic=BACK/'last-runtime-error.txt';diagnostic.write_text(r.stdout+'\n'+r.stderr);os.chmod(str(diagnostic),0o600)
 assert r.returncode==0,'Private PHP/runtime check failed; output retained privately: '+str(args[1:2])
 return r.stdout
def runtime(root,env=None):
 code="require "+repr(str(root/'vendor/autoload.php'))+"; $app=require "+repr(str(root/'bootstrap/app.php'))+"; $app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap(); echo json_encode(['production'=>$app->environment('production'),'debug'=>(bool)config('app.debug'),'config_cached'=>$app->configurationIsCached(),'cache'=>config('cache.default'),'session'=>config('session.driver'),'laravel'=>Illuminate\\Foundation\\Application::VERSION]);"
 return json.loads(run([PHP,'-r',code],root,env))
def versions(root):
 data=json.loads((root/'vendor/composer/installed.json').read_text());items=data['packages'] if isinstance(data,dict) else data
 return {p['name']:p['version'] for p in items}
def tree(root):
 assert root.is_dir() and not root.is_symlink()
 return {str(p.relative_to(root)):sha(p.read_bytes()) for p in root.rglob('*') if p.is_file()}
def protected():
 paths=[APP/'.env',APP/'composer.json',APP/'artisan',WEB/'.htaccess',WEB/'index.php',WEB/'robots.txt',WEB/'sitemap.xml',APP/'.htaccess',APP/'public/.htaccess']
 for folder in ['app','config','routes','resources','database/content']:
  paths.extend(p for p in (APP/folder).rglob('*') if p.is_file())
 paths.extend(p for p in (APP/'bootstrap').rglob('*') if p.is_file() and 'cache' not in p.relative_to(APP/'bootstrap').parts)
 for folder in SPEC['asset_dirs']:
  paths.extend(p for p in (WEB/folder).rglob('*') if p.is_file())
 return {str(p):sha(p.read_bytes()) for p in paths if p.is_file() and p.name!='error_log' and p.suffix!='.log'}
def get(path,method='GET'):
 req=urllib.request.Request(SPEC['origin']+path,method=method,headers={'User-Agent':'Owner-security-dependency-passive-QA/1.0','Cache-Control':'no-cache'})
 try:
  with urllib.request.urlopen(req,timeout=30) as r:
   return {'status':r.status,'page':parse(r.read().decode()) if method=='GET' else None}
 except urllib.error.HTTPError as e:
  return {'status':e.code,'page':None}
def atomic(p,data,mode):
 t=p.with_name('.'+p.name+'.security-next');assert not t.exists();t.write_bytes(data);os.chmod(str(t),mode);os.replace(str(t),str(p))
libc=ctypes.CDLL(None,use_errno=True)
exchange_fn=getattr(libc,'renameat2',None)
assert exchange_fn is not None,'Atomic directory exchange unavailable; no live mutation'
exchange_fn.argtypes=[ctypes.c_int,ctypes.c_char_p,ctypes.c_int,ctypes.c_char_p,ctypes.c_uint];exchange_fn.restype=ctypes.c_int
def exchange(a,b):
 assert a.stat().st_dev==b.stat().st_dev,'Cross-filesystem swap prohibited'
 result=exchange_fn(-100,os.fsencode(str(a)),-100,os.fsencode(str(b)),2)
 if result!=0:raise OSError(ctypes.get_errno(),'Atomic directory exchange failed')
assert Path.home()==Path('/home/arsdojcg') and APP.resolve()==APP and WEB.resolve()==WEB
assert APP.is_dir() and not BACK.exists() and UPLOAD.is_file()
assert sha(UPLOAD.read_bytes())==sys.argv[1],'Upload digest mismatch'
old_lock=(APP/'composer.lock').read_bytes();lock_mode=(APP/'composer.lock').stat().st_mode&0o777
assert sha(old_lock)==SPEC['before_lock'],'Live lockfile drift'
assert sha((APP/'composer.json').read_bytes())==SPEC['composer_json'],'Root requirements drift'
for k,v in SPEC['source_guards'].items():assert sha((APP/k).read_bytes())==v,'Application source drift: '+k
before_runtime=runtime(APP);assert before_runtime['production'] and not before_runtime['debug'] and not before_runtime['config_cached']
before_versions=versions(APP);before_pages={p:get(p) for p in SPEC['public_paths']}
assert all(v['status']==200 for v in before_pages.values()),'Baseline public path unhealthy'
before_head={p:get(p,'HEAD') for p in SPEC['head_paths']};state=protected();old_vendor=tree(APP/'vendor')
BACK.mkdir(parents=True,mode=0o700);CAND=BACK/'candidate';CAND.mkdir(mode=0o700)
def cleanup_failed_preswap():
 if globals().get('swapped',False):return
 if sha((APP/'composer.lock').read_bytes())!=SPEC['before_lock']:return
 if CAND.is_dir() and not CAND.is_symlink():shutil.rmtree(str(CAND))
 if UPLOAD.is_file():UPLOAD.unlink()
 print(json.dumps({'status':'pre_swap_staging_cleaned','site':SPEC['site'],'live_dependencies_unchanged':True}))
atexit.register(cleanup_failed_preswap)
test_a=BACK/'exchange-test-a';test_b=BACK/'exchange-test-b';test_a.mkdir();test_b.mkdir();(test_a/'a').write_text('a');(test_b/'b').write_text('b')
exchange(test_a,test_b);assert (test_a/'b').is_file() and (test_b/'a').is_file();exchange(test_a,test_b);shutil.rmtree(str(test_a));shutil.rmtree(str(test_b))
with tarfile.open(str(UPLOAD),'r:gz') as tf:
 members=tf.getmembers();assert len(members)<30000
 assert sum(m.size for m in members)<268435456,'Unexpected package archive size'
 assert shutil.disk_usage(str(APP)).free>sum(m.size for m in members)*2+67108864,'Insufficient private staging disk space'
 for m in members:
  p=PurePosixPath(m.name);assert not p.is_absolute() and '..' not in p.parts
  assert p.parts and p.parts[0] in ['vendor','composer.lock'],'Unexpected uploaded path'
  assert m.isdir() or m.isfile(),'Links and special files are not accepted'
  assert not m.mode&0o7000 and m.size<20000000
 for m in members:
  dest=CAND/m.name
  if m.isdir():dest.mkdir(parents=True,exist_ok=True);os.chmod(str(dest),0o755)
  else:
   dest.parent.mkdir(parents=True,exist_ok=True);f=tf.extractfile(m);assert f is not None;dest.write_bytes(f.read());os.chmod(str(dest),0o755 if m.mode&0o111 else 0o644)
new_lock=(CAND/'composer.lock').read_bytes();assert sha(new_lock)==SPEC['after_lock']
new_versions=versions(CAND);assert new_versions==SPEC['production_versions'],'Installed production packages differ from reviewed lock'
candidate_tree=tree(CAND/'vendor')
for name in ['app','config','routes','resources']:(CAND/name).symlink_to(APP/name,target_is_directory=True)
if (APP/'database/content').is_dir():
 (CAND/'database').mkdir();(CAND/'database/content').symlink_to(APP/'database/content',target_is_directory=True)
(CAND/'composer.json').write_bytes((APP/'composer.json').read_bytes());(CAND/'artisan').write_bytes((APP/'artisan').read_bytes())
(CAND/'bootstrap/cache').mkdir(parents=True)
for p in (APP/'bootstrap').iterdir():
 if p.is_file() and p.suffix=='.php':(CAND/'bootstrap'/p.name).write_bytes(p.read_bytes())
for folder in ['storage/logs','storage/framework/cache/data','storage/framework/sessions','storage/framework/views']:(CAND/folder).mkdir(parents=True,exist_ok=True)
env=dict(os.environ);env.update({'APP_ENV':'testing','APP_DEBUG':'false','APP_KEY':'base64:MDEyMzQ1Njc4OWFiY2RlZjAxMjM0NTY3ODlhYmNkZWY=','DB_CONNECTION':'sqlite','DB_DATABASE':':memory:','CACHE_STORE':'array','SESSION_DRIVER':'array','MAIL_MAILER':'array','LOG_CHANNEL':'null','APP_URL':SPEC['origin']})
run([PHP,'artisan','package:discover','--no-interaction'],CAND,env)
stage_flags=runtime(CAND,env);assert not stage_flags['debug'] and stage_flags['laravel']==SPEC['framework']
stage_routes=json.loads(run([PHP,'artisan','route:list','--json'],CAND,env));assert len(stage_routes)>0
live_routes=json.loads(run([PHP,'artisan','route:list','--json'],APP))
def normalize_routes(rows):
 return sorted([{k:v.get(k) for k in ['domain','method','uri','name','action','middleware']} for v in rows],key=lambda x:json.dumps(x,sort_keys=True))
old_routes=normalize_routes(live_routes);new_routes=normalize_routes(stage_routes)
added_routes=[v for v in new_routes if v not in old_routes];removed_routes=[v for v in old_routes if v not in new_routes]
expected_upload={'domain':None,'method':'PUT','uri':'storage/{path}','name':'storage.local.upload','action':'Closure','middleware':[]}
assert not removed_routes and added_routes in [[],[expected_upload]],'Unexpected application route change'
check_path=CAND/'security-storage-check.php';check_path.write_text("<?php\n// Fictional isolated checks only. Never invoke a real upload or write customer storage.\nrequire getcwd().'/vendor/autoload.php';\n$app = require getcwd().'/bootstrap/app.php';\n$app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap();\n$storage = new class {\n    public int $writes = 0;\n    public function disk($name) { return $this; }\n    public function put($path, $body) { $this->writes++; throw new LogicException('Unexpected unsigned storage write'); }\n};\nIlluminate\\Support\\Facades\\Storage::swap($storage);\n$handler = new Illuminate\\Filesystem\\ReceiveFile('local', [], true);\n$cases = [\n    'https://local-security.invalid/storage/fictional.txt',\n    'https://local-security.invalid/storage/fictional.txt?upload=1',\n    'https://local-security.invalid/storage/fictional.txt?upload=1&signature=invalid',\n];\nforeach ($cases as $url) {\n    $request = Illuminate\\Http\\Request::create($url, 'PUT', [], [], [], [], 'fictional local data');\n    try {\n        $handler($request, 'fictional.txt');\n        throw new RuntimeException('Unsigned upload was not rejected');\n    } catch (Symfony\\Component\\HttpKernel\\Exception\\HttpException $e) {\n        if ($e->getStatusCode() !== 404) { throw $e; }\n    }\n}\nif ($storage->writes !== 0) { throw new RuntimeException('Unexpected storage write'); }\necho json_encode(['unsigned_upload_cases_rejected' => count($cases), 'storage_writes' => 0, 'real_requests' => 0]).PHP_EOL;\n")
unsigned_storage=json.loads(run([PHP,str(check_path)],CAND,env))
assert unsigned_storage=={'unsigned_upload_cases_rejected':3,'storage_writes':0,'real_requests':0},'Signed-upload rejection check failed'
cache_files={}
for name in ['packages.php','services.php']:
 p=APP/'bootstrap/cache'/name;cache_files[name]={'exists':p.exists(),'mode':p.stat().st_mode&0o777 if p.exists() else 0o644}
 if p.exists():(BACK/('original-'+name)).write_bytes(p.read_bytes())
(BACK/'original-composer.lock').write_bytes(old_lock)
(BACK/'prepared.json').write_text(json.dumps({'spec':SPEC,'protected':state,'before_runtime':before_runtime,'before_versions':before_versions,'before_pages':before_pages,'old_vendor':old_vendor,'candidate_vendor':candidate_tree,'cache':cache_files},indent=2))
rollback='''from pathlib import Path
import atexit,ctypes,hashlib,json,os
BACK=Path(__BACK__);d=json.loads((BACK/'prepared.json').read_text());s=d['spec'];APP=Path(s['app']);CAND=BACK/'candidate'
sha=lambda b:hashlib.sha256(b).hexdigest()
assert sha((APP/'composer.lock').read_bytes())==s['after_lock'],'Later lockfile drift'
assert {str(p.relative_to(APP/'vendor')):sha(p.read_bytes()) for p in (APP/'vendor').rglob('*') if p.is_file()}==d['candidate_vendor'],'Later vendor drift'
assert {str(p.relative_to(CAND/'vendor')):sha(p.read_bytes()) for p in (CAND/'vendor').rglob('*') if p.is_file()}==d['old_vendor'],'Private recovery vendor drift'
lib=ctypes.CDLL(None,use_errno=True);fn=lib.renameat2;fn.argtypes=[ctypes.c_int,ctypes.c_char_p,ctypes.c_int,ctypes.c_char_p,ctypes.c_uint]
assert fn(-100,os.fsencode(str(APP/'vendor')),-100,os.fsencode(str(CAND/'vendor')),2)==0,'Recovery exchange failed'
p=APP/'composer.lock';t=p.with_name('.composer.lock.rollback');t.write_bytes((BACK/'original-composer.lock').read_bytes());os.chmod(str(t),p.stat().st_mode&0o777);os.replace(str(t),str(p))
for n,v in d['cache'].items():
 p=APP/'bootstrap/cache'/n
 if v['exists']:
  t=p.with_name('.'+n+'.rollback');t.write_bytes((BACK/('original-'+n)).read_bytes());os.chmod(str(t),v['mode']);os.replace(str(t),str(p))
 elif p.exists():p.unlink()
print('Original dependencies and package manifests restored. Repeat passive checks.')
'''.replace('__BACK__',repr(str(BACK)))
compile(rollback,'rollback.py','exec');(BACK/'rollback.py').write_text(rollback)
swapped=False;lock_changed=False
try:
 assert protected()==state and sha((APP/'composer.lock').read_bytes())==SPEC['before_lock']
 assert tree(APP/'vendor')==old_vendor and tree(CAND/'vendor')==candidate_tree
 exchange(APP/'vendor',CAND/'vendor');swapped=True
 atomic(APP/'composer.lock',new_lock,lock_mode);lock_changed=True
 for name in cache_files:
  p=APP/'bootstrap/cache'/name
  if p.exists():p.unlink()
 run([PHP,'artisan','package:discover','--no-interaction'],APP)
 after_runtime=runtime(APP);expect=dict(before_runtime);expect['laravel']=SPEC['framework'];assert after_runtime==expect,'Runtime environment changed'
 assert versions(APP)==SPEC['production_versions'] and protected()==state
 assert normalize_routes(json.loads(run([PHP,'artisan','route:list','--json'],APP)))==new_routes,'Post-swap route topology changed'
 after_pages={p:get(p) for p in SPEC['public_paths']};assert after_pages==before_pages,'Public SEO/content/form/phone journey changed'
 after_head={p:get(p,'HEAD') for p in SPEC['head_paths']};assert before_head==after_head,'Protected paths or API status changed'
 assert tree(APP/'vendor')==candidate_tree and tree(CAND/'vendor')==old_vendor
 receipt={'status':'verified_live_patched_dependencies','site':SPEC['site'],'framework_before':before_runtime['laravel'],'framework_after':after_runtime['laravel'],'lock_sha256':SPEC['after_lock'],'installed_production_packages':len(new_versions),'installed_exact_reviewed_lock':True,'protected_files':len(state),'protected_unchanged':True,'public_pages_preserved':len(before_pages),'head_routes_preserved':len(before_head),'existing_routes_preserved':len(old_routes),'framework_signed_upload_routes_added':len(added_routes),'unsigned_storage_cases_rejected':3,'atomic_directory_exchange':True,'database_commands':0,'migrations':0,'real_forms_or_messages':0,'backup':str(BACK),'source_commit':SPEC['source_commit']}
 (BACK/'receipt.json').write_text(json.dumps(receipt,indent=2));print(json.dumps(receipt))
except Exception:
 if swapped:
  assert tree(APP/'vendor')==candidate_tree and tree(CAND/'vendor')==old_vendor,'Concurrent vendor drift; manual review'
  exchange(APP/'vendor',CAND/'vendor')
 if lock_changed:
  assert sha((APP/'composer.lock').read_bytes())==SPEC['after_lock'];atomic(APP/'composer.lock',old_lock,lock_mode)
 for name,v in cache_files.items():
  p=APP/'bootstrap/cache'/name
  if v['exists']:atomic(p,(BACK/('original-'+name)).read_bytes(),v['mode'])
  elif p.exists():p.unlink()
 print(json.dumps({'status':'failed_rolled_back' if swapped else 'failed_before_live_swap','site':SPEC['site']}));raise
