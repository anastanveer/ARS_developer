from pathlib import Path
import hashlib,json,shutil,subprocess
BASE=Path('/home/arsdojcg/seo-fix-backups')
APPS={'ars':Path('/home/arsdojcg/arsdeveloper_app'),'anas':Path('/home/arsdojcg/anastanveer.com/backend')}
EXPECTED={'ars': 'c82a3b435e32ece78b423b0f4c074537f9e49b33c3f30e770d49446ed3fee4dc', 'anas': '5b08bf07695f3c0f81561e79ff6939baf95a4eb6252b9094260fbdedbcf1bf98'}
assert Path.home()==Path('/home/arsdojcg')
for site,app in APPS.items():
 assert app.resolve()==app and (app/'vendor').resolve()==app/'vendor'
 assert hashlib.sha256((app/'composer.lock').read_bytes()).hexdigest()==EXPECTED[site],'Live dependency drift; stop cleanup'
paths=['20261230-ars-php-security','20261230-ars-php-security-v2','20261230-ars-php-security-v3','20261230-anas-php-security','20261230-anas-php-security-v2']
cleaned=[];freed=0
for name in paths:
 p=BASE/name
 if not p.exists():continue
 assert p.parent==BASE and p.is_dir() and not p.is_symlink()
 assert not any((p/x).exists() for x in ['receipt.json','prepared.json','original-composer.lock','rollback.py']),'Recovery/live-swap evidence present; preserve directory'
 cand=p/'candidate'
 if cand.exists():
  assert cand.is_dir() and not cand.is_symlink();freed+=sum(x.lstat().st_size for x in cand.rglob('*') if x.is_file() and not x.is_symlink());shutil.rmtree(str(cand));cleaned.append(name+'/candidate')
 for archive in [BASE/(name+'.tar.gz')]:
  if archive.is_file():freed+=archive.stat().st_size;archive.unlink();cleaned.append(archive.name)
 (p/'failed-before-swap-cleaned.json').write_text(json.dumps({'generated_staging_removed':True,'no_live_swap_performed':True,'source_and_original_backups_preserved':True}))
quotas=[]
for command in [['quota','-s'],['/usr/local/cpanel/bin/uapi','--output=json','Quota','get_quota_info']]:
 try:
  r=subprocess.run(command,stdout=subprocess.PIPE,stderr=subprocess.PIPE,universal_newlines=True,timeout=15)
  if command[0]=='quota':quotas.append({'tool':'quota','available':r.returncode==0,'stdout_private':True})
  elif r.returncode==0:
   d=json.loads(r.stdout).get('result',{});data=d.get('data');quotas.append({'tool':'uapi_quota','status':d.get('status'),'selected':{k:v for k,v in (data or {}).items() if any(x in k.lower() for x in ['limit','used','remain','percent'])} if isinstance(data,dict) else None})
 except Exception:pass
print(json.dumps({'status':'failed_staging_cleaned','removed':cleaned,'regenerable_bytes_released':freed,'live_dependencies_unchanged':True,'original_release_backups_preserved':True,'quota':quotas}))
