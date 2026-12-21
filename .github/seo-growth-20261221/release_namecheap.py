"""Approved bounded ARS/Toronto publication; no source or database export."""
from pathlib import Path
from html.parser import HTMLParser
import hashlib,html,json,os,re,shutil,stat,subprocess,sys,time,urllib.request,zipfile

os.umask(0o077)
HOME_DIR=Path.home()
BASE=HOME_DIR/'seo-fix-backups/20261221-search-opportunities'
PHP='/usr/local/bin/php'
assert HOME_DIR.name=='arsdojcg' and Path(PHP).is_file(),'Unexpected hosting account/runtime'
sha=lambda data:hashlib.sha256(data).hexdigest()

class Page(HTMLParser):
    def __init__(self):super().__init__();self.meta={};self.canonical=[];self.h1=0;self.terms=[];self.ids=set()
    def handle_starttag(self,t,attrs):
        a=dict(attrs)
        if a.get('id'):self.ids.add(a['id'])
        if t=='meta' and a.get('name') in ['description','robots']:self.meta[a['name']]=a.get('content','')
        if t=='link' and a.get('rel')=='canonical':self.canonical.append(a.get('href'))
        if t=='h1':self.h1+=1
        if t=='a' and 'tb-plan-terms' in a.get('class','').split():self.terms.append(a.get('href'))

def fetch(url):
    for attempt in range(3):
        try:
            request=urllib.request.Request(url,headers={'User-Agent':'Owner-Approved-Release-QA/1.0'})
            with urllib.request.urlopen(request,timeout=30) as r:
                assert r.status==200;return r.read().decode('utf-8')
        except Exception:
            if attempt==2:raise
            time.sleep(1)

def metadata(raw):
    p=Page();p.feed(raw)
    title=re.search(r'<title>(.*?)</title>',raw,re.S|re.I)
    return {'title':html.unescape(title[1]) if title else '', 'meta':p.meta,'canonical':p.canonical,'h1':p.h1}

def php_file(app,folder,name,body,*args):
    p=folder/name
    bootstrap="<?php\n$root=$argv[1];$loader=require $root.'/vendor/autoload.php';\n$app=require $root.'/bootstrap/app.php';$app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap();\n"
    p.write_text(bootstrap+body)
    result=subprocess.run([PHP,str(p),str(app),*[str(a) for a in args]],cwd=app,universal_newlines=True,stdout=subprocess.PIPE,stderr=subprocess.PIPE)
    if result.returncode:raise RuntimeError(name+' failed: '+result.stderr[-500:])
    return result.stdout

def stage_file(folder,rel,raw,expected,app):
    p=app/rel
    assert (not p.exists() if expected is None else p.is_file() and sha(p.read_bytes())==expected),'Source drift: '+rel
    staged=folder/('candidate-'+str(len(list(folder.glob('candidate-*'))))+('.blade.php' if rel.endswith('.blade.php') else '.php'))
    staged.write_bytes(raw)
    return {'path':rel,'destination':str(p),'candidate':str(staged),'before':expected,'after':sha(raw),'mode':stat.S_IMODE(p.stat().st_mode) if p.exists() else 0o644}

def install(items,folder):
    originals=folder/'originals';originals.mkdir(exist_ok=True,mode=0o700)
    for i,item in enumerate(items):
        p=Path(item['destination']);assert (not p.exists() if item['before'] is None else sha(p.read_bytes())==item['before']),'Concurrent source edit'
        if item['before'] is not None:
            backup=originals/str(i);assert not backup.exists();backup.write_bytes(p.read_bytes());item['backup']=str(backup)
    (folder/'files.json').write_text(json.dumps(items,indent=2))
    changed=[]
    try:
        for item in items:
            p=Path(item['destination']);tmp=p.with_name('.'+p.name+'.growth-owner-next');assert not tmp.exists()
            tmp.write_bytes(Path(item['candidate']).read_bytes());os.chmod(tmp,item['mode']);os.replace(tmp,p);changed.append(item)
    except BaseException:
        restore(changed)
        raise

def restore(items):
    for item in reversed(items):
        p=Path(item['destination'])
        if not p.exists():continue
        assert sha(p.read_bytes())==item['after'],'Concurrent owner edit prevents automatic source rollback'
        if item['before'] is None:p.unlink()
        else:
            tmp=p.with_name('.'+p.name+'.growth-owner-rollback');tmp.write_bytes(Path(item['backup']).read_bytes());os.chmod(tmp,item['mode']);os.replace(tmp,p)

def ars():
    app=HOME_DIR/'arsdeveloper_app';folder=BASE/'ars';folder.mkdir(exist_ok=True,mode=0o700)
    assert (app/'artisan').is_file()
    if (folder/'state.json').exists():
        state=json.loads((folder/'state.json').read_text());assert state['status']=='verified_live','Previous unfinished ARS release needs review'
        for item in state['files']:assert sha(Path(item['destination']).read_bytes())==item['after']
        return state
    protected={str(p):sha(p.read_bytes()) for p in [app/'.env',app/'app/Http/Controllers/BlogPageController.php',app/'routes/web.php']}
    items=[]
    with zipfile.ZipFile(BASE/'ars-source.zip') as z:
        spec=json.loads(z.read('manifest.json'));assert {x['path'] for x in spec}=={'app/Console/Commands/ReviewBlogEvidence.php','app/Support/BlogEvidenceReview.php','database/content/blog-evidence-review.php','database/seeders/Blog2026AugustPlanSeeder.php'}
        for item in spec:
            raw=z.read(item['payload']);assert sha(raw)==item['after']
            staged=stage_file(folder,item['path'],raw,item['before'],app);items.append(staged)
            subprocess.run([PHP,'-l',staged['candidate']],check=True,stdout=subprocess.DEVNULL)
    data_path=next(Path(i['candidate']) for i in items if i['path']=='database/content/blog-evidence-review.php')
    prepare=r'''
if ($loader->isClassMapAuthoritative()) throw new RuntimeException('Authoritative autoloader requires review');
$entries=require $argv[2];$rows=[];$others=[];$matches=0;
foreach(App\Models\BlogPost::query()->live()->orderBy('id')->get() as $post) {
 $selected=array_values(array_filter($entries,fn($e)=>$e['slug']===$post->slug));
 $after=preg_replace_callback('/<p\b[^>]*>.*?<\/p>/is',function($m)use($selected,&$matches){
  $text=trim(preg_replace('/\s+/u',' ',html_entity_decode(strip_tags($m[0]),ENT_QUOTES|ENT_HTML5,'UTF-8')));
  foreach($selected as $e)if(hash_equals($e['sha256'],hash('sha256',$text))){$matches++;return '<p>'.e($e['replacement']).'</p>';}
  return $m[0];
 },(string)$post->content);
 $identity=$post->only(['title','slug','excerpt','meta_title','meta_description','canonical_url','published_at','is_published']);
 if($after!==$post->content)$rows[]=['id'=>$post->id,'slug'=>$post->slug,'before'=>$post->content,'after'=>$after,'updated_at'=>$post->getRawOriginal('updated_at'),'identity'=>$identity];
 else $others[]=$post->only(['id','slug','content','updated_at']);
}
if(count($rows)!==8||$matches!==9)throw new RuntimeException('Expected eight articles and nine exact reviewed paragraphs; source drift');
file_put_contents($argv[3],json_encode(['rows'=>$rows,'others_hash'=>hash('sha256',json_encode($others))],JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE));
echo json_encode(['matched_articles'=>count($rows),'matched_paragraphs'=>$matches]);
'''
    predb=folder/'pre-db.json'
    prepared=json.loads(php_file(app,folder,'prepare.php',prepare,data_path,predb))
    snapshot=json.loads(predb.read_text())
    before={row['slug']:metadata(fetch('https://arsdeveloper.co.uk/blog/'+row['slug'])) for row in snapshot['rows']}
    assert all(m['h1']==1 and len(m['canonical'])==1 and 'noindex' not in m['meta'].get('robots','') for m in before.values())
    db_attempted=False;installed=False
    try:
        install(items,folder);installed=True
        dry=subprocess.run([PHP,'artisan','blog:review-evidence','--dry-run'],cwd=app,universal_newlines=True,stdout=subprocess.PIPE,stderr=subprocess.PIPE,check=True)
        assert 'Matching articles: 8' in dry.stdout,'Unexpected dry-run result'
        db_attempted=True
        result=subprocess.run([PHP,'artisan','blog:review-evidence'],cwd=app,universal_newlines=True,stdout=subprocess.PIPE,stderr=subprocess.PIPE,check=True)
        assert 'Reviewed articles: 8.' in result.stdout,'Expected eight reviewed articles'
        subprocess.run([PHP,'artisan','view:clear'],cwd=app,check=True,stdout=subprocess.DEVNULL)
        verify=r'''
$s=json_decode(file_get_contents($argv[2]),true,512,JSON_THROW_ON_ERROR);$ids=[];
foreach($s['rows'] as $r){$p=App\Models\BlogPost::findOrFail($r['id']);$ids[]=$p->id;if($p->content!==$r['after'])throw new RuntimeException('Article content mismatch');foreach($r['identity'] as $k=>$v)if(json_encode($p->$k)!==json_encode($v))throw new RuntimeException('Article identity changed: '.$k);}
$others=App\Models\BlogPost::query()->live()->whereNotIn('id',$ids)->orderBy('id')->get()->map(fn($p)=>$p->only(['id','slug','content','updated_at']))->all();
if(hash('sha256',json_encode($others))!==$s['others_hash'])throw new RuntimeException('Unrelated article changed during release');
echo 'database_scope_verified';
'''
        assert 'database_scope_verified' in php_file(app,folder,'verify-db.php',verify,predb)
        entries=json.loads(php_file(app,folder,'read-review.php',"echo json_encode(require $argv[2],JSON_THROW_ON_ERROR);",data_path))
        for row in snapshot['rows']:
            raw=fetch('https://arsdeveloper.co.uk/blog/'+row['slug']);assert metadata(raw)==before[row['slug']],'Public metadata changed'
            plain=' '.join(html.unescape(re.sub('<[^>]+>',' ',raw)).split())
            for e in entries:
                if e['slug']==row['slug']:assert e['replacement'] in plain,'Public reviewed paragraph missing'
            assert 'Across 50+' not in plain,'Reviewed public assertion remains'
        for p,digest in protected.items():assert sha(Path(p).read_bytes())==digest,'Protected ARS file changed'
        for item in items:assert sha(Path(item['destination']).read_bytes())==item['after']
        state={'status':'verified_live','site':'ars','articles':8,'paragraphs':9,'public_metadata_preserved':True,'unrelated_articles_preserved':True,'private_database_backup':str(predb),'private_command_backup_recorded':True,'files':items,'protected_hashes':protected}
        (folder/'state.json').write_text(json.dumps(state,indent=2));return state
    except BaseException:
        if db_attempted:
            rollback=r'''
$s=json_decode(file_get_contents($argv[2]),true,512,JSON_THROW_ON_ERROR);
Illuminate\Support\Facades\DB::transaction(function()use($s){foreach($s['rows'] as $r){$p=App\Models\BlogPost::query()->lockForUpdate()->findOrFail($r['id']);if($p->content===$r['before'])continue;if($p->content!==$r['after'])throw new RuntimeException('Owner content edit prevents automatic rollback');$p->timestamps=false;$p->content=$r['before'];$p->updated_at=$r['updated_at'];$p->save();}});
echo 'database_rolled_back';
'''
            php_file(app,folder,'rollback-db.php',rollback,predb)
        if installed:restore(items)
        subprocess.run([PHP,'artisan','view:clear'],cwd=app,stdout=subprocess.DEVNULL)
        (folder/'state.json').write_text(json.dumps({'status':'rolled_back','files':items},indent=2));raise

def toronto():
    app=HOME_DIR/'torontobytes.ca/torontobytes';folder=BASE/'toronto-retry-1';folder.mkdir(exist_ok=True,mode=0o700)
    assert (app/'artisan').is_file()
    if (folder/'state.json').exists():
        state=json.loads((folder/'state.json').read_text());assert state['status']=='verified_live','Previous unfinished Toronto release needs review'
        for item in state['files']:assert sha(Path(item['destination']).read_bytes())==item['after']
        return state
    protected={str(app/p):sha((app/p).read_bytes()) for p in ['.env','config/pricing.php','config/website-launch.php','database/content/system-offers.php']}
    rules=json.loads((BASE/'toronto-terms-rules.json').read_text());assert len(rules)==1
    rule=rules[0];assert rule['path']=='resources/views/pages/pricing.blade.php'
    before_raw=(app/rule['path']).read_bytes();assert sha(before_raw)==rule['before'],'Current Toronto template changed; stop'
    text=before_raw.decode()
    for old,new,count in rule['replacements']:
        assert text.count(old)==count,'Unexpected Toronto replacement count';text=text.replace(old,new)
    after=text.encode();assert sha(after)==rule['after']
    item=stage_file(folder,rule['path'],after,rule['before'],app)
    compiled=folder/'compiled.php'
    php_file(app,folder,'compile.php',"file_put_contents($argv[3],$app['blade.compiler']->compileString(file_get_contents($argv[2])));",item['candidate'],compiled)
    subprocess.run([PHP,'-l',str(compiled)],check=True,stdout=subprocess.DEVNULL)
    url='https://torontobytes.ca/pricing';before=fetch(url);before_meta=metadata(before)
    def prices(raw):
        start=raw.index('window.__PRICING_DATA__');start=raw.index('=',start)+1
        return json.JSONDecoder().raw_decode(raw[start:].lstrip())[0]
    old_prices=prices(before);assert before_meta['h1']==1
    installed=False
    try:
        install([item],folder);installed=True
        subprocess.run([PHP,'artisan','view:clear'],cwd=app,check=True,stdout=subprocess.DEVNULL)
        for cache_attempt in range(10):
            raw=fetch(url+'?analytics_qa=1&owner_release=20261221-'+str(cache_attempt));p=Page();p.feed(raw)
            if len(p.terms)==3 and all(u.endswith('/website-launch#plan-terms') for u in p.terms):break
            time.sleep(3)
        (folder/'checked-public.html').write_text(raw)
        assert metadata(raw)==before_meta and prices(raw)==old_prices,'Toronto metadata/pricing changed'
        assert len(p.terms)==3 and all(u.endswith('/website-launch#plan-terms') for u in p.terms),'Expected three real plan-terms links; observed '+repr(p.terms)
        assert 'text-decoration: underline' in raw and 'a.tb-plan-terms' in raw
        target=Page();target.feed(fetch('https://torontobytes.ca/website-launch'));assert 'plan-terms' in target.ids
        for f,digest in protected.items():assert sha(Path(f).read_bytes())==digest,'Protected Toronto configuration changed'
        assert sha(Path(item['destination']).read_bytes())==item['after']
        state={'status':'verified_live','site':'toronto','files':[item],'pricing_and_metadata_preserved':True,'plan_terms_links':3,'plan_terms_target_exists':True,'protected_hashes':protected}
        (folder/'state.json').write_text(json.dumps(state,indent=2));return state
    except BaseException:
        if installed:restore([item])
        subprocess.run([PHP,'artisan','view:clear'],cwd=app,stdout=subprocess.DEVNULL)
        (folder/'state.json').write_text(json.dumps({'status':'rolled_back','files':[item]},indent=2));raise

assert (BASE/'ars-source.zip').is_file()
for action in [ars,toronto]:
    result=action();print('APPROVED_GROWTH_PUBLICATION_JSON='+json.dumps({k:v for k,v in result.items() if k not in ['files','protected_hashes']}),flush=True)
