"""Bounded owner-approved ARS robots publication with private originals and rollback."""
from pathlib import Path
from html.parser import HTMLParser
import os, json, hashlib, base64, zlib, shutil, subprocess, time
import urllib.request

os.umask(0o077)
HOME_DIR = Path.home()
APP = HOME_DIR / 'arsdeveloper_app'
WEB = HOME_DIR / 'arsdeveloper.co.uk'
BACKUP = HOME_DIR / 'seo-fix-backups/20261228-robots-consistency'
PHP = '/usr/local/bin/php'
FILES = [{'brand': 'ars', 'path': 'app/Http/Controllers/PortfolioPageController.php', 'before': 'c2c19af5383533fe8039cf530bbae0f3c689aecd9ee0f6bca573edef17873a18', 'after': 'f7d4901bdc64befc9c80f5b40d5580c74ef7ad83f236accd76f914c5412b20ce', 'payload': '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'}, {'brand': 'ars', 'path': 'app/Http/Middleware/ForcePrimaryDomain.php', 'before': '479fd0cf78cf85631225df69f0ff68e9fda358026e44e13f5ba3aab07e96eb74', 'after': 'f20ce3fdbd76145adcd305800c56fd315a21d72104a7c6de6d0216b34e3bf3cc', 'payload': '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'}]
sha = lambda p: hashlib.sha256(p.read_bytes()).hexdigest()

class Page(HTMLParser):
    def __init__(self):
        super().__init__(); self.meta = {}; self.canonical = []; self.h1 = 0; self.title = ''; self.in_title = False
    def handle_starttag(self, tag, attrs):
        a = dict(attrs)
        if tag == 'meta' and a.get('name') in ['robots', 'description']: self.meta[a['name']] = a.get('content', '')
        if tag == 'link' and a.get('rel') == 'canonical': self.canonical.append(a.get('href'))
        if tag == 'h1': self.h1 += 1
        if tag == 'title': self.in_title = True
    def handle_endtag(self, tag):
        if tag == 'title': self.in_title = False
    def handle_data(self, data):
        if self.in_title: self.title += data

def inspect(path):
    req = urllib.request.Request('https://arsdeveloper.co.uk' + path, headers={'User-Agent': 'Owner-approved-robots-release-QA/1.0', 'Cache-Control': 'no-cache'})
    with urllib.request.urlopen(req, timeout=30) as r:
        assert r.status == 200 and r.geturl() == 'https://arsdeveloper.co.uk' + path
        p = Page(); p.feed(r.read().decode())
        return {'title': p.title, 'meta': p.meta, 'canonical': p.canonical, 'h1': p.h1, 'header': r.headers.get('X-Robots-Tag', '')}

PORTFOLIO = ['/portfolio-details/custom-coding-project-2', '/portfolio-details/wordpress-project-2']
CONTROLS = ['/', '/blog', '/custom-crm-development', '/erp-software-development', '/contact', '/portfolio-details/freightmargin-ai-revenue-assurance-prototype']

def protected():
    paths = [APP / '.env', WEB / '.htaccess']
    for name in ['app', 'config', 'routes', 'resources']:
        paths.extend(p for p in (APP / name).rglob('*') if p.is_file())
    excluded = {str(APP / x['path']) for x in FILES}
    return {str(p): sha(p) for p in paths if p.is_file() and str(p) not in excluded}

def atom(destination, data, mode):
    temp = destination.with_name('.' + destination.name + '.robots-next')
    assert not temp.exists()
    temp.write_bytes(data); os.chmod(temp, mode); os.replace(temp, destination)

def clear_views():
    result = subprocess.run([PHP, 'artisan', 'view:clear'], cwd=APP, stdout=subprocess.PIPE, stderr=subprocess.PIPE, universal_newlines=True)
    assert result.returncode == 0, 'View-cache clear failed; private output withheld'

assert str(HOME_DIR) == '/home/arsdojcg' and (APP / 'artisan').is_file() and Path(PHP).is_file()
assert len(FILES) == 2 and {x['path'] for x in FILES} == {'app/Http/Controllers/PortfolioPageController.php', 'app/Http/Middleware/ForcePrimaryDomain.php'}
if (BACKUP / 'result.json').is_file():
    result = json.loads((BACKUP / 'result.json').read_text())
    assert result['status'] == 'verified_live'
    for x in FILES: assert sha(APP / x['path']) == x['after']
    print(json.dumps(result)); raise SystemExit(0)
if BACKUP.exists():
    # The first attempt stopped during candidate lint on Python 3.6, before preparation or writes.
    assert not (BACKUP / 'prepared.json').exists() and not (BACKUP / 'result.json').exists()
    assert {p.name for p in BACKUP.iterdir()} <= {'original-0.php', 'candidate-0.php'}
    for x in FILES: assert sha(APP / x['path']) == x['before']
    if (BACKUP / 'original-0.php').exists(): assert sha(BACKUP / 'original-0.php') == FILES[0]['before']
    if (BACKUP / 'candidate-0.php').exists(): assert sha(BACKUP / 'candidate-0.php') == FILES[0]['after']
    retained = BACKUP.with_name(BACKUP.name + '-initial-preparation')
    assert not retained.exists()
    os.rename(BACKUP, retained)

for x in FILES: assert sha(APP / x['path']) == x['before'], 'Live source drift: ' + x['path']
before = {path: inspect(path) for path in PORTFOLIO + CONTROLS}
for path in PORTFOLIO: assert 'noindex' in before[path]['meta'].get('robots', '')
for path in CONTROLS: assert 'noindex' not in before[path]['meta'].get('robots', '')
BACKUP.mkdir(parents=True, mode=0o700)
modes = {}
for i, x in enumerate(FILES):
    p = APP / x['path']; modes[str(i)] = p.stat().st_mode & 0o777
    shutil.copy2(p, BACKUP / ('original-' + str(i) + '.php'))
    data = zlib.decompress(base64.b64decode(x['payload'])); assert hashlib.sha256(data).hexdigest() == x['after']
    candidate = BACKUP / ('candidate-' + str(i) + '.php'); candidate.write_bytes(data)
    lint = subprocess.run([PHP, '-l', str(candidate)], stdout=subprocess.PIPE, stderr=subprocess.PIPE, universal_newlines=True)
    assert lint.returncode == 0, 'PHP candidate lint failed'
state = {'protected': protected(), 'modes': modes, 'before': before}
(BACKUP / 'prepared.json').write_text(json.dumps(state, indent=2))
changed = []
try:
    assert protected() == state['protected']
    for i, x in enumerate(FILES):
        p = APP / x['path']; assert sha(p) == x['before']
        atom(p, (BACKUP / ('candidate-' + str(i) + '.php')).read_bytes(), modes[str(i)])
        changed.append((i, x))
    clear_views()
    for attempt in range(6):
        try:
            after = {path: inspect(path) for path in PORTFOLIO + CONTROLS}
            for path in PORTFOLIO:
                assert 'noindex' in after[path]['header']
                assert after[path]['meta'] == before[path]['meta']
                assert after[path]['canonical'] == before[path]['canonical']
                assert after[path]['h1'] == before[path]['h1']
                assert after[path]['title'] == before[path]['title']
            for path in CONTROLS: assert after[path] == before[path], 'Control page changed: ' + path
            break
        except Exception:
            if attempt == 5: raise
            time.sleep(2)
    assert protected() == state['protected']
    for x in FILES: assert sha(APP / x['path']) == x['after']
    result = {'status': 'verified_live', 'production_files': 2, 'backup': str(BACKUP), 'protected_source_files': len(state['protected']), 'protected_sources_unchanged': True, 'database_changed': False, 'other_sites_changed': False, 'control_pages_unchanged': len(CONTROLS), 'portfolio_header_checks': len(PORTFOLIO)}
    (BACKUP / 'after.json').write_text(json.dumps(after, indent=2))
    (BACKUP / 'result.json').write_text(json.dumps(result, indent=2))
    print(json.dumps(result))
except BaseException:
    for i, x in reversed(changed):
        p = APP / x['path']; assert sha(p) == x['after'], 'Concurrent source edit prevents rollback'
        atom(p, (BACKUP / ('original-' + str(i) + '.php')).read_bytes(), modes[str(i)])
    if changed: clear_views()
    (BACKUP / 'result.json').write_text(json.dumps({'status': 'rolled_back', 'files_restored': len(changed)}))
    raise
