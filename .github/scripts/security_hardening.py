from pathlib import Path
import json,os,subprocess,re,collections,urllib.parse
PHP='/usr/local/bin/php'
def run(cwd,env=None):
 r=subprocess.run([PHP,'artisan','route:list','--json'],cwd=str(cwd),env=env,stdout=subprocess.PIPE,stderr=subprocess.PIPE,universal_newlines=True);assert r.returncode==0,'Private route diagnostic failed';return json.loads(r.stdout)
rows=[]
for site,app,cand,origin in [('ars','/home/arsdojcg/arsdeveloper_app','/home/arsdojcg/seo-fix-backups/20261230-ars-php-security-v2/candidate','https://arsdeveloper.co.uk'),('anas','/home/arsdojcg/anastanveer.com/backend','/home/arsdojcg/seo-fix-backups/20261230-anas-php-security/candidate','https://anastanveer.com')]:
 env=dict(os.environ);env.update({'APP_ENV':'testing','APP_DEBUG':'false','APP_KEY':'base64:MDEyMzQ1Njc4OWFiY2RlZjAxMjM0NTY3ODlhYmNkZWY=','DB_CONNECTION':'sqlite','DB_DATABASE':':memory:','CACHE_STORE':'array','SESSION_DRIVER':'array','MAIL_MAILER':'array','LOG_CHANNEL':'null','APP_URL':origin})
 def norm(v):return {k:v.get(k) for k in ['method','domain','uri','name','action','middleware']}
 a=[norm(v) for v in run(Path(app))];b=[norm(v) for v in run(Path(cand),env)]
 rows.append({'site':site,'live_count':len(a),'candidate_count':len(b),'removed':[v for v in a if v not in b],'added':[v for v in b if v not in a]})
logs=[]
for name in ['anastanveer.com-ssl_log','anastanveer.com']:
 p=Path('/home/arsdojcg/access-logs')/name
 if not p.is_file():logs.append({'name':name,'available':False});continue
 size=p.stat().st_size;max_bytes=33554432;counts=collections.Counter();lines=0
 with p.open('rb') as f:
  if size>max_bytes:f.seek(size-max_bytes);f.readline()
  for raw in f:
   line=raw.decode('utf-8','replace');lines+=1;m=re.search(r'"(GET|HEAD) ([^ ]+) HTTP/[^" ]+" ([0-9]{3}) ([0-9-]+)',line)
   if not m:continue
   path=urllib.parse.unquote(urllib.parse.urlsplit(m.group(2)).path).lower()
   if path=='/backend/database/database.sqlite':counts[(m.group(1),m.group(3),'positive' if m.group(4).isdigit() and int(m.group(4))>0 else 'zero_or_unknown')]+=1
 logs.append({'name':name,'available':True,'coverage':'current file tail only' if size>max_bytes else 'current file only','lines_scanned':lines,'sqlite_path_requests':[{'method':k[0],'status':int(k[1]),'response_bytes':k[2],'count':v} for k,v in counts.items()]})
print(json.dumps({'status':'read_only_normalized_route_and_access_summary','routes':rows,'current_access_logs':logs,'historical_archives_checked':False,'log_identifiers_exported':False,'database_reads':0,'live_mutations':0}))
