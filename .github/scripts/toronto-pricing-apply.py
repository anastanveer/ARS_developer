from pathlib import Path
import os,hashlib,json,stat,subprocess
os.umask(0o077)
home=Path.home();root=home/'torontobytes.ca/torontobytes';p=root/'resources/views/pages/pricing.blade.php';base=home/'seo-fix-backups/20261220-toronto-pricing'
assert not base.exists(),'Preserve previous pricing release backup'
old=p.read_bytes();sha=lambda b:hashlib.sha256(b).hexdigest()
assert sha(old)=='c7ce1d2886c1e64f2dc644b9db59ff033931e2b4a2cb767f49ba7da0382b42a5','Current pricing source changed since review'
css='/* Readable pricing controls and plan terms in both existing themes. */\n#pricing-services #pricing-tabs .tab-btn.active { background: #9b1c1c; color: #fff; }\n.tb-launch p > a[href$="/website-launch#plan-terms"] { color: inherit; text-decoration: underline; text-underline-offset: 3px; }\n.navbar .navbar-nav .nav-item .nav-link[aria-current="page"] { color: #fff !important; text-decoration: underline; text-underline-offset: 3px; }\n.lightmode .navbar .navbar-nav .nav-item .nav-link[aria-current="page"] { color: #111827 !important; }\n'
s=old.decode();needle="@extends('layouts.app')";assert s.count(needle)==1 and 'Readable pricing controls' not in s
style="\n\n@push('styles')\n<style>\n"+css+"</style>\n@endpush"
new=s.replace(needle,needle+style,1).encode();base.mkdir(mode=0o700);(base/'original.blade.php').write_bytes(old);candidate=base/'candidate.blade.php';candidate.write_bytes(new)
validator=base/'validate.php';validator.write_text('''<?php
require getenv('HOME').'/torontobytes.ca/torontobytes/vendor/autoload.php';$app=require getenv('HOME').'/torontobytes.ca/torontobytes/bootstrap/app.php';$app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap();$compiled=$argv[1].'.compiled.php';file_put_contents($compiled,$app['blade.compiler']->compileString(file_get_contents($argv[1])));passthru(PHP_BINARY.' -l '.escapeshellarg($compiled),$status);exit($status);
''')
subprocess.run(['php',str(validator),str(candidate)],cwd=str(root),check=True)
mode=stat.S_IMODE(p.stat().st_mode);assert sha(p.read_bytes())==sha(old),'Concurrent source change'
temp=p.with_name('.'+p.name+'.seo-pricing-20261220');temp.write_bytes(new);os.chmod(str(temp),mode)
try:
 os.replace(str(temp),str(p));subprocess.run(['php','artisan','view:clear'],cwd=str(root),check=True);assert sha(p.read_bytes())==sha(new)
 journal={'status':'applied','path':'resources/views/pages/pricing.blade.php','before_sha256':sha(old),'after_sha256':sha(new),'backup':'seo-fix-backups/20261220-toronto-pricing','copy_and_prices_changed':False,'configuration_changed':False};(base/'release-state.json').write_text(json.dumps(journal,indent=2));print('TORONTO_PRICING_RELEASE_APPLIED_JSON='+json.dumps(journal,separators=(',',':')))
except BaseException:
 p.write_bytes(old);os.chmod(str(p),mode);subprocess.run(['php','artisan','view:clear'],cwd=str(root),check=False);raise
