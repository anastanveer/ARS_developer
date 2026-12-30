"""Read only booleans and file hashes. Never output credentials or user records."""
from pathlib import Path
import subprocess,json,hashlib
APP=Path('/home/arsdojcg/arsdeveloper_app')
assert Path.home()==Path('/home/arsdojcg') and (APP/'artisan').is_file()
code=r'''
require '/home/arsdojcg/arsdeveloper_app/vendor/autoload.php';
$app=require '/home/arsdojcg/arsdeveloper_app/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$hasTable=Illuminate\Support\Facades\Schema::hasTable('admin_users');
$legacyEmail=trim((string)env('ADMIN_PANEL_EMAIL',''));
$legacyPassword=(string)env('ADMIN_PANEL_PASSWORD','');
echo json_encode([
 'production'=>$app->environment('production'),
 'debug'=>(bool)config('app.debug'),
 'config_cached'=>$app->configurationIsCached(),
 'cache_driver'=>config('cache.default'),
 'session_driver'=>config('session.driver'),
 'session_secure'=>(bool)config('session.secure'),
 'session_http_only'=>(bool)config('session.http_only'),
 'session_same_site'=>config('session.same_site'),
 'active_database_super_admin_exists'=>$hasTable && App\Models\AdminUser::query()->where('is_active',true)->where('role',App\Models\AdminUser::ROLE_SUPER)->exists(),
 'explicit_legacy_email_configured'=>$legacyEmail!=='',
 'explicit_legacy_password_configured'=>$legacyPassword!=='',
 'legacy_password_uses_password_hash'=>$legacyPassword!=='' && (password_get_info($legacyPassword)['algoName']??'unknown')!=='unknown',
 'whatsapp_enabled'=>(bool)config('whatsapp.enabled'),
 'whatsapp_access_token_configured'=>trim((string)config('whatsapp.access_token'))!=='',
 'whatsapp_app_secret_configured'=>trim((string)env('WHATSAPP_APP_SECRET',''))!=='',
 'application_root_is_private'=>!str_starts_with(base_path(),'/home/arsdojcg/arsdeveloper.co.uk/'),
],JSON_UNESCAPED_SLASHES);
'''
r=subprocess.run(['/usr/local/bin/php','-r',code],cwd=str(APP),stdout=subprocess.PIPE,stderr=subprocess.PIPE,universal_newlines=True)
assert r.returncode==0,'Read-only runtime check failed; private output withheld'
result=json.loads(r.stdout)
for relative in ['app/Http/Controllers/Admin/AdminAuthController.php','routes/web.php','config/session.php']:
 result.setdefault('source_sha256',{})[relative]=hashlib.sha256((APP/relative).read_bytes()).hexdigest()
result['php_package_versions']={}
for root_name,root_dir in [('ars',APP),('anas',Path('/home/arsdojcg/anastanveer.com/backend'))]:
 code2="require "+repr(str(root_dir/'vendor/autoload.php'))+"; $r=[]; foreach (['laravel/framework','egulias/email-validator','guzzlehttp/guzzle','symfony/http-foundation'] as $p) {$r[$p]=Composer\\InstalledVersions::isInstalled($p)?Composer\\InstalledVersions::getPrettyVersion($p):null;} echo json_encode($r);"
 q=subprocess.run(['/usr/local/bin/php','-r',code2],cwd=str(root_dir),stdout=subprocess.PIPE,stderr=subprocess.PIPE,universal_newlines=True)
 result['php_package_versions'][root_name]=json.loads(q.stdout) if q.returncode==0 else {'status':'unverified'}
result['anas_apache_files']={}
for rel in ['.htaccess','backend/.htaccess','backend/public/.htaccess']:
 path=Path('/home/arsdojcg/anastanveer.com')/rel
 data=path.read_bytes() if path.is_file() else None
 result['anas_apache_files'][rel]={'exists':data is not None,'sha256':hashlib.sha256(data).hexdigest() if data is not None else None,'authz_directives':[line.strip() for line in data.decode().splitlines() if line.strip().lower().startswith(('require ','allow ','deny ','order ','authmerging '))] if data is not None else [],'rewrite_directives':sum(line.strip().lower().startswith(('rewriterule ','rewritecond ','rewriteoptions ')) for line in data.decode().splitlines()) if data is not None else 0}
result['status']='read_only_preflight';result['user_records_exported']=0;result['login_attempts']=0
print(json.dumps(result))
