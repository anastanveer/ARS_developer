from pathlib import Path
import json,os,subprocess
APP=Path('/home/arsdojcg/arsdeveloper_app');CAND=Path('/home/arsdojcg/seo-fix-backups/20261230-ars-php-security-v2/candidate');PHP='/usr/local/bin/php'
def run(cwd,env=None):
 r=subprocess.run([PHP,'artisan','route:list','--json'],cwd=str(cwd),env=env,stdout=subprocess.PIPE,stderr=subprocess.PIPE,universal_newlines=True);assert r.returncode==0,'Private route diagnostic failed';return json.loads(r.stdout)
env=dict(os.environ);env.update({'APP_ENV':'testing','APP_DEBUG':'false','APP_KEY':'base64:MDEyMzQ1Njc4OWFiY2RlZjAxMjM0NTY3ODlhYmNkZWY=','DB_CONNECTION':'sqlite','DB_DATABASE':':memory:','CACHE_STORE':'array','SESSION_DRIVER':'array','MAIL_MAILER':'array','LOG_CHANNEL':'null','APP_URL':'https://arsdeveloper.co.uk'})
a=run(APP);b=run(CAND,env)
def key(x):return (x.get('method'),x.get('domain'),x.get('uri'),x.get('name'))
x={key(v):v for v in a};y={key(v):v for v in b};changes=[]
for k in sorted(set(x)|set(y),key=str):
 if x.get(k)!=y.get(k):changes.append({'key':k,'before':x.get(k),'after':y.get(k)})
print(json.dumps({'status':'read_only_route_comparison','live_routes':len(a),'candidate_routes':len(b),'differences':changes,'live_mutations':0,'database_commands':0}))
