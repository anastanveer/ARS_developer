"""Publish only the owner-approved contact attributes, with drift guard and rollback."""
from pathlib import Path
from html.parser import HTMLParser
import hashlib
import json
import os
import re
import shutil
import subprocess
import time
import urllib.request

APP = Path('/home/arsdojcg/arsdeveloper_app')
WEB = Path('/home/arsdojcg/arsdeveloper.co.uk')
TARGET = APP / 'resources/views/pages/contact.blade.php'
BACKUP = Path('/home/arsdojcg/seo-fix-backups/20261229-contact-accessibility')
PHP = '/usr/local/bin/php'
BEFORE = '9350993a8a58cea98686f744430845dd47d8eafe38066e21311d9e1ad219eecc'
AFTER = 'f62d5b8418ff6ae2bd5b73eead140e82d73b2f29518da3fb8276acc3caf3e989'
FIELDS = [
    ('name', 'Your Name', 'name'),
    ('email', 'Business Email', 'email'),
    ('subject', 'Project Type / Subject', None),
    ('message', 'Share your website URL, target audience, and goal', None),
]
PATHS = ['/', '/custom-crm-development', '/contact', '/contact?intent=requirements&plan=custom-crm']


def digest(data):
    return hashlib.sha256(data).hexdigest()


def sha(path):
    return digest(path.read_bytes())


def candidate(original):
    assert digest(original) == BEFORE, 'Contact source drift; no write authorized'
    value = original.decode('utf-8')
    for name, label, autocomplete in FIELDS:
        old = 'name="' + name + '" placeholder="' + label + '"'
        assert value.count(old) == 1
        new = old + ' aria-label="' + label + '"'
        if autocomplete:
            new += ' autocomplete="' + autocomplete + '"'
        value = value.replace(old, new, 1)
    result = value.encode('utf-8')
    assert digest(result) == AFTER, 'Candidate does not match approved source'
    return result


def atomic(path, data, mode):
    temporary = path.with_name('.' + path.name + '.contact-approved-next')
    assert not temporary.exists()
    temporary.write_bytes(data)
    os.chmod(str(temporary), mode)
    os.replace(str(temporary), str(path))


def clear_views():
    result = subprocess.run([PHP, 'artisan', 'view:clear'], cwd=str(APP),
                            stdout=subprocess.PIPE, stderr=subprocess.PIPE, universal_newlines=True)
    assert result.returncode == 0, 'Site view-cache clear failed; private output withheld'


class Page(HTMLParser):
    def __init__(self):
        HTMLParser.__init__(self)
        self.metadata = []
        self.links = []
        self.headings = 0
        self.title = ''
        self.in_title = False
        self.in_schema = False
        self.schema = []

    def handle_starttag(self, tag, attrs):
        attributes = dict(attrs)
        if tag == 'meta':
            if attributes.get('name') == 'csrf-token':
                attributes['content'] = 'CSRF_SESSION_TOKEN'
            self.metadata.append(attributes)
        if tag == 'link':
            self.links.append(attributes)
        if tag == 'h1':
            self.headings += 1
        if tag == 'title':
            self.in_title = True
        if tag == 'script' and attributes.get('type') == 'application/ld+json':
            self.in_schema = True

    def handle_endtag(self, tag):
        if tag == 'title':
            self.in_title = False
        if tag == 'script':
            self.in_schema = False

    def handle_data(self, data):
        if self.in_title:
            self.title += data
        if self.in_schema:
            self.schema.append(data)


def public_page(path, after=False):
    url = 'https://arsdeveloper.co.uk' + path
    request = urllib.request.Request(url, headers={
        'User-Agent': 'Owner-approved-contact-release-QA/1.0', 'Cache-Control': 'no-cache'})
    with urllib.request.urlopen(request, timeout=30) as response:
        assert response.status == 200 and response.geturl() == url
        document = response.read().decode('utf-8')
        headers = {name: response.headers.get(name, '') for name in ['X-Robots-Tag', 'Link']}
    parser = Page()
    parser.feed(document)
    result = {'title': parser.title, 'meta': parser.metadata, 'links': parser.links,
              'h1_count': parser.headings, 'schema': parser.schema, 'headers': headers}
    assert parser.headings == 1
    if path.startswith('/contact'):
        match = re.search(r'<form\b[^>]*class="[^"]*contact-page__form[^"]*"[^>]*>.*?</form>', document, re.S)
        assert match, 'Contact form missing'
        form = match.group(0)
        for name, label, autocomplete in FIELDS:
            control = re.search(r'<(?:input|textarea)\b[^>]*\bname="' + name + r'"[^>]*>', form)
            assert control
            attributes = control.group(0)
            assert ('aria-label="' + label + '"' in attributes) == after
            if autocomplete:
                assert ('autocomplete="' + autocomplete + '"' in attributes) == after
        if after:
            for name, label, autocomplete in FIELDS:
                form = form.replace(' aria-label="' + label + '"', '', 1)
                if autocomplete:
                    form = form.replace(' autocomplete="' + autocomplete + '"', '', 1)
        form = re.sub(r'(<input\b[^>]*name="_token"[^>]*value=")[^"]*(")',
                      r'\1CSRF_SESSION_TOKEN\2', form)
        result['normalized_form'] = form
    return result


def protected():
    paths = [APP / '.env', APP / 'bootstrap/app.php', WEB / '.htaccess', WEB / 'index.php']
    for root in [APP / 'app', APP / 'config', APP / 'routes', APP / 'resources', WEB / 'assets', WEB / 'build']:
        paths.extend(p for p in root.rglob('*') if p.is_file())
    return {str(p): sha(p) for p in paths if p.is_file() and p != TARGET}


def main():
    os.umask(0o077)
    assert Path.home() == Path('/home/arsdojcg') and (APP / 'artisan').is_file()
    assert Path(PHP).is_file()
    assert not BACKUP.exists(), 'Existing release directory requires review; no write performed'
    original = TARGET.read_bytes()
    reviewed = candidate(original)
    before = {path: public_page(path) for path in PATHS}
    state = protected()
    mode = TARGET.stat().st_mode & 0o777
    BACKUP.mkdir(mode=0o700, parents=True)
    shutil.copy2(str(TARGET), str(BACKUP / 'original-contact.blade.php'))
    (BACKUP / 'candidate-contact.blade.php').write_bytes(reviewed)
    rollback = '''from pathlib import Path
import hashlib, os, subprocess
p = Path(%r)
b = Path(%r)
assert hashlib.sha256(p.read_bytes()).hexdigest() == %r, 'Source drift; do not overwrite later edits'
data = b.read_bytes()
assert hashlib.sha256(data).hexdigest() == %r
temp = p.with_name('.' + p.name + '.rollback-next')
assert not temp.exists()
temp.write_bytes(data)
os.chmod(str(temp), p.stat().st_mode & 0o777)
os.replace(str(temp), str(p))
subprocess.check_call([%r, 'artisan', 'view:clear'], cwd=%r)
print('Original contact template restored; repeat independent public checks.')
''' % (str(TARGET), str(BACKUP / 'original-contact.blade.php'), AFTER, BEFORE, PHP, str(APP))
    compile(rollback, 'rollback.py', 'exec')
    (BACKUP / 'rollback.py').write_text(rollback)
    (BACKUP / 'prepared.json').write_text(json.dumps({
        'before_sha256': BEFORE, 'candidate_sha256': AFTER,
        'source_commit': '2bf3cd9579a0c44073305bd1d2ee951f01b4aed0',
        'protected': state, 'before': before}, indent=2))
    changed = False
    try:
        assert protected() == state, 'Protected source changed before write'
        assert sha(TARGET) == BEFORE, 'Contact source drift before write'
        atomic(TARGET, reviewed, mode)
        changed = True
        clear_views()
        for attempt in range(6):
            try:
                after = {path: public_page(path, path.startswith('/contact')) for path in PATHS}
                assert before == after, 'Rendered output changed outside approved attributes'
                break
            except Exception:
                if attempt == 5:
                    raise
                time.sleep(2)
        assert sha(TARGET) == AFTER
        assert protected() == state, 'Protected source changed during publication'
        result = {'status': 'verified_live_server', 'production_files': 1,
                  'template_sha256': AFTER, 'backup': str(BACKUP),
                  'protected_files': len(state), 'protected_sources_and_assets_unchanged': True,
                  'public_paths_compared': len(PATHS), 'unintended_rendered_differences': 0,
                  'explicit_contact_labels': 4, 'autocomplete_tokens': ['name', 'email'],
                  'only_cache_command': 'php artisan view:clear',
                  'database_commands': 0, 'form_submissions': 0, 'other_sites_changed': False}
        (BACKUP / 'result.json').write_text(json.dumps(result, indent=2))
        print(json.dumps(result))
    except BaseException:
        if changed:
            assert sha(TARGET) == AFTER, 'Concurrent contact edit prevents automatic rollback'
            assert sha(BACKUP / 'original-contact.blade.php') == BEFORE
            atomic(TARGET, original, mode)
            clear_views()
        (BACKUP / 'result.json').write_text(json.dumps({'status': 'rolled_back' if changed else 'stopped_before_write'}))
        raise


if __name__ == '__main__':
    main()
