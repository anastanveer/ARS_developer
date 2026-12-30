"""Guarded authentication hardening, with no live sign-in attempt or credential edit."""
from pathlib import Path
import base64,hashlib,json,os,subprocess,urllib.request
from html.parser import HTMLParser
APP=Path('/home/arsdojcg/arsdeveloper_app');WEB=Path('/home/arsdojcg/arsdeveloper.co.uk')
SPEC={'file': 'app/Http/Controllers/Admin/AdminAuthController.php', 'before_sha256': '1b00d2631f961d71fdc4cfd7700f855a4600b1e3a28109ef21afa8bf5b72d22f', 'after_sha256': 'e1ef091beb951790020a05fefb7c5a5732fc067b6804632c3a4ae8d32b1bf6f4', 'base': '78f335450b556cd28df644a8e6233024d1ef36d9'};CANDIDATE=base64.b64decode('PD9waHAKCm5hbWVzcGFjZSBBcHBcSHR0cFxDb250cm9sbGVyc1xBZG1pbjsKCnVzZSBBcHBcSHR0cFxDb250cm9sbGVyc1xDb250cm9sbGVyOwp1c2UgQXBwXE1vZGVsc1xBZG1pblVzZXI7CnVzZSBJbGx1bWluYXRlXEh0dHBcUmVkaXJlY3RSZXNwb25zZTsKdXNlIElsbHVtaW5hdGVcSHR0cFxSZXF1ZXN0Owp1c2UgSWxsdW1pbmF0ZVxTdXBwb3J0XEZhY2FkZXNcSGFzaDsKdXNlIElsbHVtaW5hdGVcU3VwcG9ydFxGYWNhZGVzXFJhdGVMaW1pdGVyOwp1c2UgSWxsdW1pbmF0ZVxTdXBwb3J0XEZhY2FkZXNcU2NoZW1hOwp1c2UgSWxsdW1pbmF0ZVxWaWV3XFZpZXc7CgpjbGFzcyBBZG1pbkF1dGhDb250cm9sbGVyIGV4dGVuZHMgQ29udHJvbGxlcgp7CiAgICBwdWJsaWMgZnVuY3Rpb24gc2hvd0xvZ2luKCk6IFZpZXd8UmVkaXJlY3RSZXNwb25zZQogICAgewogICAgICAgIGlmIChzZXNzaW9uKCdhZG1pbl9hdXRoZW50aWNhdGVkJykpIHsKICAgICAgICAgICAgcmV0dXJuICR0aGlzLT5yZWRpcmVjdEJ5Um9sZSgoc3RyaW5nKSBzZXNzaW9uKCdhZG1pbl9yb2xlJykpOwogICAgICAgIH0KCiAgICAgICAgcmV0dXJuIHZpZXcoJ2FkbWluLmF1dGgubG9naW4nKTsKICAgIH0KCiAgICBwdWJsaWMgZnVuY3Rpb24gbG9naW4oUmVxdWVzdCAkcmVxdWVzdCk6IFJlZGlyZWN0UmVzcG9uc2UKICAgIHsKICAgICAgICAkY3JlZGVudGlhbHMgPSAkcmVxdWVzdC0+dmFsaWRhdGUoWwogICAgICAgICAgICAnZW1haWwnID0+IFsncmVxdWlyZWQnLCAnZW1haWwnLCAnbWF4OjE5MCddLAogICAgICAgICAgICAncGFzc3dvcmQnID0+IFsncmVxdWlyZWQnLCAnc3RyaW5nJywgJ21pbjo0JywgJ21heDo0MDk2J10sCiAgICAgICAgICAgICdyb2xlJyA9PiBbJ3JlcXVpcmVkJywgJ2luOnN1cGVyX2FkbWluLGFkdmFuY2VkX2FkbWluLGJsb2dfc2VvX2FkbWluJ10sCiAgICAgICAgXSk7CgogICAgICAgICRpcEtleSA9ICdhZG1pbi1sb2dpbi1pcDonIC4gaGFzaCgnc2hhMjU2JywgKHN0cmluZykgJHJlcXVlc3QtPmlwKCkpOwogICAgICAgICRpZGVudGl0eUtleSA9ICdhZG1pbi1sb2dpbi1pZGVudGl0eTonIC4gaGFzaCgnc2hhMjU2JywgJHJlcXVlc3QtPmlwKCkgLiAnfCcgLiBzdHJ0b2xvd2VyKCRjcmVkZW50aWFsc1snZW1haWwnXSkpOwogICAgICAgIGlmIChSYXRlTGltaXRlcjo6dG9vTWFueUF0dGVtcHRzKCRpZGVudGl0eUtleSwgNSkgfHwgUmF0ZUxpbWl0ZXI6OnRvb01hbnlBdHRlbXB0cygkaXBLZXksIDMwKSkgewogICAgICAgICAgICAkcmV0cnlBZnRlciA9IG1heChSYXRlTGltaXRlcjo6YXZhaWxhYmxlSW4oJGlkZW50aXR5S2V5KSwgUmF0ZUxpbWl0ZXI6OmF2YWlsYWJsZUluKCRpcEtleSksIDEpOwogICAgICAgICAgICBhYm9ydCg0MjksICdUb28gbWFueSBzaWduLWluIGF0dGVtcHRzLiBQbGVhc2UgdHJ5IGFnYWluIHNob3J0bHkuJywgWydSZXRyeS1BZnRlcicgPT4gKHN0cmluZykgJHJldHJ5QWZ0ZXJdKTsKICAgICAgICB9CiAgICAgICAgUmF0ZUxpbWl0ZXI6OmhpdCgkaWRlbnRpdHlLZXksIDYwKTsKICAgICAgICBSYXRlTGltaXRlcjo6aGl0KCRpcEtleSwgNjApOwoKICAgICAgICAkYWNjb3VudCA9IG51bGw7CiAgICAgICAgaWYgKFNjaGVtYTo6aGFzVGFibGUoJ2FkbWluX3VzZXJzJykpIHsKICAgICAgICAgICAgJGFjY291bnQgPSBBZG1pblVzZXI6OnF1ZXJ5KCkKICAgICAgICAgICAgICAgIC0+d2hlcmUoJ2VtYWlsJywgJGNyZWRlbnRpYWxzWydlbWFpbCddKQogICAgICAgICAgICAgICAgLT53aGVyZSgncm9sZScsICRjcmVkZW50aWFsc1sncm9sZSddKQogICAgICAgICAgICAgICAgLT5maXJzdCgpOwogICAgICAgIH0KCiAgICAgICAgaWYgKCRhY2NvdW50KSB7CiAgICAgICAgICAgIGlmICghJGFjY291bnQtPmlzX2FjdGl2ZSB8fCAhSGFzaDo6Y2hlY2soJGNyZWRlbnRpYWxzWydwYXNzd29yZCddLCAoc3RyaW5nKSAkYWNjb3VudC0+cGFzc3dvcmQpKSB7CiAgICAgICAgICAgICAgICByZXR1cm4gYmFjaygpLT53aXRoSW5wdXQoJHJlcXVlc3QtPm9ubHkoJ2VtYWlsJywgJ3JvbGUnKSktPndpdGgoJ2Vycm9yJywgJ0ludmFsaWQgYWRtaW4gY3JlZGVudGlhbHMuJyk7CiAgICAgICAgICAgIH0KCiAgICAgICAgICAgIFJhdGVMaW1pdGVyOjpjbGVhcigkaWRlbnRpdHlLZXkpOwogICAgICAgICAgICAkcmVxdWVzdC0+c2Vzc2lvbigpLT5yZWdlbmVyYXRlKHRydWUpOwogICAgICAgICAgICAkcmVxdWVzdC0+c2Vzc2lvbigpLT5wdXQoJ2FkbWluX2F1dGhlbnRpY2F0ZWQnLCB0cnVlKTsKICAgICAgICAgICAgJHJlcXVlc3QtPnNlc3Npb24oKS0+cHV0KCdhZG1pbl9lbWFpbCcsICRhY2NvdW50LT5lbWFpbCk7CiAgICAgICAgICAgICRyZXF1ZXN0LT5zZXNzaW9uKCktPnB1dCgnYWRtaW5fcm9sZScsICRhY2NvdW50LT5yb2xlKTsKICAgICAgICAgICAgJHJlcXVlc3QtPnNlc3Npb24oKS0+cHV0KCdhZG1pbl9uYW1lJywgJGFjY291bnQtPm5hbWUpOwogICAgICAgICAgICAkcmVxdWVzdC0+c2Vzc2lvbigpLT5wdXQoJ2FkbWluX3VzZXJfaWQnLCAkYWNjb3VudC0+aWQpOwoKICAgICAgICAgICAgcmV0dXJuICR0aGlzLT5yZWRpcmVjdEJ5Um9sZSgkYWNjb3VudC0+cm9sZSktPndpdGgoJ3N1Y2Nlc3MnLCAnV2VsY29tZSB0byBhZG1pbiBwYW5lbC4nKTsKICAgICAgICB9CgogICAgICAgICRsZWdhY3lFbWFpbCA9IHRyaW0oKHN0cmluZykgZW52KCdBRE1JTl9QQU5FTF9FTUFJTCcsICcnKSk7CiAgICAgICAgJGxlZ2FjeVBhc3N3b3JkID0gKHN0cmluZykgZW52KCdBRE1JTl9QQU5FTF9QQVNTV09SRCcsICcnKTsKICAgICAgICAkcGFzc3dvcmRNYXRjaGVzID0gZmFsc2U7CiAgICAgICAgaWYgKCRsZWdhY3lFbWFpbCAhPT0gJycgJiYgJGxlZ2FjeVBhc3N3b3JkICE9PSAnJyAmJiAkY3JlZGVudGlhbHNbJ2VtYWlsJ10gPT09ICRsZWdhY3lFbWFpbCAmJiAkY3JlZGVudGlhbHNbJ3JvbGUnXSA9PT0gQWRtaW5Vc2VyOjpST0xFX1NVUEVSKSB7CiAgICAgICAgICAgICRpc1Bhc3N3b3JkSGFzaCA9IChwYXNzd29yZF9nZXRfaW5mbygkbGVnYWN5UGFzc3dvcmQpWydhbGdvTmFtZSddID8/ICd1bmtub3duJykgIT09ICd1bmtub3duJzsKICAgICAgICAgICAgJHBhc3N3b3JkTWF0Y2hlcyA9ICRpc1Bhc3N3b3JkSGFzaAogICAgICAgICAgICAgICAgPyBwYXNzd29yZF92ZXJpZnkoJGNyZWRlbnRpYWxzWydwYXNzd29yZCddLCAkbGVnYWN5UGFzc3dvcmQpCiAgICAgICAgICAgICAgICA6IGhhc2hfZXF1YWxzKCRsZWdhY3lQYXNzd29yZCwgJGNyZWRlbnRpYWxzWydwYXNzd29yZCddKTsKICAgICAgICB9CgogICAgICAgIGlmICgkY3JlZGVudGlhbHNbJ2VtYWlsJ10gIT09ICRsZWdhY3lFbWFpbCB8fCAhJHBhc3N3b3JkTWF0Y2hlcyB8fCAkY3JlZGVudGlhbHNbJ3JvbGUnXSAhPT0gQWRtaW5Vc2VyOjpST0xFX1NVUEVSKSB7CiAgICAgICAgICAgIHJldHVybiBiYWNrKCktPndpdGhJbnB1dCgkcmVxdWVzdC0+b25seSgnZW1haWwnLCAncm9sZScpKS0+d2l0aCgnZXJyb3InLCAnSW52YWxpZCBhZG1pbiBjcmVkZW50aWFscy4nKTsKICAgICAgICB9CgogICAgICAgIFJhdGVMaW1pdGVyOjpjbGVhcigkaWRlbnRpdHlLZXkpOwogICAgICAgICRyZXF1ZXN0LT5zZXNzaW9uKCktPnJlZ2VuZXJhdGUodHJ1ZSk7CiAgICAgICAgJHJlcXVlc3QtPnNlc3Npb24oKS0+cHV0KCdhZG1pbl9hdXRoZW50aWNhdGVkJywgdHJ1ZSk7CiAgICAgICAgJHJlcXVlc3QtPnNlc3Npb24oKS0+cHV0KCdhZG1pbl9lbWFpbCcsICRjcmVkZW50aWFsc1snZW1haWwnXSk7CiAgICAgICAgJHJlcXVlc3QtPnNlc3Npb24oKS0+cHV0KCdhZG1pbl9yb2xlJywgQWRtaW5Vc2VyOjpST0xFX1NVUEVSKTsKICAgICAgICAkcmVxdWVzdC0+c2Vzc2lvbigpLT5wdXQoJ2FkbWluX25hbWUnLCAnTGVnYWN5IFN1cGVyIEFkbWluJyk7CiAgICAgICAgJHJlcXVlc3QtPnNlc3Npb24oKS0+Zm9yZ2V0KCdhZG1pbl91c2VyX2lkJyk7CgogICAgICAgIHJldHVybiAkdGhpcy0+cmVkaXJlY3RCeVJvbGUoQWRtaW5Vc2VyOjpST0xFX1NVUEVSKS0+d2l0aCgnc3VjY2VzcycsICdXZWxjb21lIHRvIGFkbWluIHBhbmVsLicpOwogICAgfQoKICAgIHB1YmxpYyBmdW5jdGlvbiBsb2dvdXQoUmVxdWVzdCAkcmVxdWVzdCk6IFJlZGlyZWN0UmVzcG9uc2UKICAgIHsKICAgICAgICAkcmVxdWVzdC0+c2Vzc2lvbigpLT5mb3JnZXQoWydhZG1pbl9hdXRoZW50aWNhdGVkJywgJ2FkbWluX2VtYWlsJywgJ2FkbWluX3JvbGUnLCAnYWRtaW5fbmFtZScsICdhZG1pbl91c2VyX2lkJ10pOwogICAgICAgICRyZXF1ZXN0LT5zZXNzaW9uKCktPmludmFsaWRhdGUoKTsKICAgICAgICAkcmVxdWVzdC0+c2Vzc2lvbigpLT5yZWdlbmVyYXRlVG9rZW4oKTsKCiAgICAgICAgcmV0dXJuIHJlZGlyZWN0KCktPnJvdXRlKCdhZG1pbi5sb2dpbicpLT53aXRoKCdzdWNjZXNzJywgJ0xvZ2dlZCBvdXQgc3VjY2Vzc2Z1bGx5LicpOwogICAgfQoKICAgIHByaXZhdGUgZnVuY3Rpb24gcmVkaXJlY3RCeVJvbGUoc3RyaW5nICRyb2xlKTogUmVkaXJlY3RSZXNwb25zZQogICAgewogICAgICAgIGlmICgkcm9sZSA9PT0gQWRtaW5Vc2VyOjpST0xFX0JMT0cpIHsKICAgICAgICAgICAgcmV0dXJuIHJlZGlyZWN0KCktPnJvdXRlKCdhZG1pbi5ibG9nLXBvc3RzLmluZGV4Jyk7CiAgICAgICAgfQoKICAgICAgICBpZiAoJHJvbGUgPT09ICcnKSB7CiAgICAgICAgICAgIHJldHVybiByZWRpcmVjdCgpLT5yb3V0ZSgnYWRtaW4ubG9naW4nKS0+d2l0aCgnZXJyb3InLCAnUGxlYXNlIGxvZ2luIHdpdGggeW91ciBhZG1pbiByb2xlLicpOwogICAgICAgIH0KCiAgICAgICAgcmV0dXJuIHJlZGlyZWN0KCktPnJvdXRlKCdhZG1pbi5kYXNoYm9hcmQnKTsKICAgIH0KfQo=')
TARGET=APP/SPEC['file'];BACK=Path('/home/arsdojcg/seo-fix-backups/20261230-ars-admin-security')
PHP='/usr/local/bin/php';sha=lambda x:hashlib.sha256(x).hexdigest()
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

def get(path):
 req=urllib.request.Request('https://arsdeveloper.co.uk'+path,headers={'User-Agent':'Owner-admin-security-passive-QA/1.0','Cache-Control':'no-cache'})
 with urllib.request.urlopen(req,timeout=30) as r:
  assert r.status==200
  return parse(r.read().decode())
def protected():
 paths=[APP/'.env',APP/'bootstrap/app.php',APP/'composer.lock',WEB/'.htaccess',WEB/'index.php']
 for folder in [APP/'app',APP/'config',APP/'routes',APP/'resources',WEB/'assets',WEB/'build']:
  paths.extend(p for p in folder.rglob('*') if p.is_file())
 return {str(p):sha(p.read_bytes()) for p in paths if p.is_file() and p!=TARGET}
def atomic(data,mode):
 temp=TARGET.with_name('.'+TARGET.name+'.security-next');assert not temp.exists();temp.write_bytes(data);os.chmod(str(temp),mode);os.replace(str(temp),str(TARGET))
assert Path.home()==Path('/home/arsdojcg') and (APP/'artisan').is_file()
assert not BACK.exists(),'Existing recovery directory requires review'
original=TARGET.read_bytes();assert sha(original)==SPEC['before_sha256'],'Authentication source drift'
assert sha(CANDIDATE)==SPEC['after_sha256']
code=r"require '/home/arsdojcg/arsdeveloper_app/vendor/autoload.php'; $app=require '/home/arsdojcg/arsdeveloper_app/bootstrap/app.php'; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo json_encode(['active_admin'=>App\Models\AdminUser::query()->where('is_active',true)->where('role',App\Models\AdminUser::ROLE_SUPER)->exists(),'persistent_cache'=>!in_array(config('cache.default'),['array','null']),'debug'=>(bool)config('app.debug')]);"
r=subprocess.run([PHP,'-r',code],cwd=str(APP),stdout=subprocess.PIPE,stderr=subprocess.PIPE,universal_newlines=True)
assert r.returncode==0,'Runtime safety check failed; private output withheld'
flags=json.loads(r.stdout);assert flags['active_admin'] and flags['persistent_cache'] and not flags['debug'],'Recovery/cache/environment check failed'
paths=['/','/custom-crm-development','/erp-software-development','/contact','/admin/login']
before={p:get(p) for p in paths};state=protected();mode=TARGET.stat().st_mode&0o777
BACK.mkdir(parents=True,mode=0o700);(BACK/'original.php').write_bytes(original);(BACK/'candidate.php').write_bytes(CANDIDATE)
(BACK/'prepared.json').write_text(json.dumps({'spec':SPEC,'protected':state,'before':before},indent=2))
lint=subprocess.run([PHP,'-l',str(BACK/'candidate.php')],stdout=subprocess.PIPE,stderr=subprocess.PIPE);assert lint.returncode==0,'Staged PHP syntax error'
rollback='''from pathlib import Path
import hashlib,os
p=Path(%r);saved=Path(%r)
assert hashlib.sha256(p.read_bytes()).hexdigest()==%r,'Later auth source drift; stop'
b=saved.read_bytes();assert hashlib.sha256(b).hexdigest()==%r
t=p.with_name('.'+p.name+'.rollback-next');assert not t.exists();t.write_bytes(b);os.chmod(str(t),p.stat().st_mode&0o777);os.replace(str(t),str(p))
print('Scoped auth original restored; repeat passive checks.')
'''%(str(TARGET),str(BACK/'original.php'),SPEC['after_sha256'],SPEC['before_sha256'])
compile(rollback,'rollback.py','exec');(BACK/'rollback.py').write_text(rollback)
changed=False
try:
 assert protected()==state and sha(TARGET.read_bytes())==SPEC['before_sha256']
 atomic(CANDIDATE,mode);changed=True
 after={p:get(p) for p in paths};assert after==before,'Public/login GET changed unexpectedly'
 assert protected()==state and sha(TARGET.read_bytes())==SPEC['after_sha256']
 receipt={'status':'verified_live_source_and_passive_routes','source_sha256':SPEC['after_sha256'],'protected_files':len(state),'protected_unchanged':True,'public_and_login_get_checks':len(paths),'recovery_admin_verified':True,'persistent_cache_verified':True,'credentials_changed':False,'live_login_attempts':0,'database_writes':0,'backup':str(BACK),'functional_auth_tests':'fictional local tests; no real owner authentication attempted'}
 (BACK/'receipt.json').write_text(json.dumps(receipt,indent=2));print(json.dumps(receipt))
except Exception:
 if changed:
  assert sha(TARGET.read_bytes())==SPEC['after_sha256'],'Concurrent auth change; manual review'
  atomic(original,mode)
 print(json.dumps({'status':'failed_rolled_back' if changed else 'failed_before_write'}));raise
