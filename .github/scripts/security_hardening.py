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
 'application_root_is_private'=>!str_starts_with(base_path(),'/home/arsdojcg/arsdeveloper.co.uk/'),
],JSON_UNESCAPED_SLASHES);
'''
r=subprocess.run(['/usr/local/bin/php','-r',code],cwd=str(APP),stdout=subprocess.PIPE,stderr=subprocess.PIPE,universal_newlines=True)
assert r.returncode==0,'Read-only runtime check failed; private output withheld'
result=json.loads(r.stdout)
for relative in ['app/Http/Controllers/Admin/AdminAuthController.php','routes/web.php','config/session.php']:
 result.setdefault('source_sha256',{})[relative]=hashlib.sha256((APP/relative).read_bytes()).hexdigest()
result['status']='read_only_preflight';result['user_records_exported']=0;result['login_attempts']=0
print(json.dumps(result))
