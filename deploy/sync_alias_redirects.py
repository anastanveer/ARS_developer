"""Maintain the two retired article redirects on the verified .com alias only."""
import os
import re
import stat
import tempfile
from datetime import datetime
from pathlib import Path

START = "# BEGIN ARS retired article redirects"
END = "# END ARS retired article redirects"
RULES = r"""# BEGIN ARS retired article redirects
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteCond %{HTTP_HOST} ^(www\.)?arsdeveloper\.com$ [NC]
RewriteRule ^blog/custom-erp-development-uk/?$ https://arsdeveloper.co.uk/erp-software-development [R=301,L]
RewriteCond %{HTTP_HOST} ^(www\.)?arsdeveloper\.com$ [NC]
RewriteRule ^blog/api-development-services-uk/?$ https://arsdeveloper.co.uk/system-integration-services [R=301,L]
</IfModule>
# END ARS retired article redirects
"""

def sync(target, backup_dir):
    if target.is_symlink() or not target.is_file():
        raise RuntimeError("Alias .htaccess must be an existing regular file")
    original = target.read_text()
    if not re.search(r"RewriteRule[^\n]+https://arsdeveloper\.co\.uk/", original):
        raise RuntimeError("Expected .com to .co.uk forwarding rule is missing")
    if (START in original) != (END in original):
        raise RuntimeError("Incomplete managed redirect block; refusing to change it")
    remainder = re.sub(re.escape(START) + r".*?" + re.escape(END) + r"\n?", "", original, flags=re.S)
    updated = RULES + remainder
    if updated == original:
        print("ARS_ALIAS_REDIRECTS unchanged")
        return
    backup_dir.mkdir(parents=True, exist_ok=True)
    backup = backup_dir / ("alias-htaccess-" + datetime.utcnow().strftime("%Y%m%dT%H%M%S%f") + ".txt")
    with backup.open("x") as stream:
        os.chmod(str(backup), 0o600)
        stream.write(original)
    fd, temporary = tempfile.mkstemp(prefix=".ars-redirect-", dir=str(target.parent))
    try:
        with os.fdopen(fd, "w") as stream:
            stream.write(updated)
        os.chmod(temporary, stat.S_IMODE(target.stat().st_mode))
        os.replace(temporary, str(target))
    finally:
        if os.path.exists(temporary):
            os.unlink(temporary)
    print("ARS_ALIAS_REDIRECTS updated; protected backup: " + backup.name)

if __name__ == "__main__":
    home = Path.home()
    if home.name != "arsdojcg":
        raise SystemExit("Unexpected hosting account; refusing to change alias redirects")
    sync(home / "public_html/.htaccess", home / "arsdeveloper_app/storage/app/seo-redirect-backups")
