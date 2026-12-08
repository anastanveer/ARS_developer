"""Read only: show the document roots/HTTPS redirect flags for the audited domains."""
import json
import subprocess
from pathlib import Path

domains = {"arsdeveloper.com", "arsdeveloper.co.uk", "anastanveer.com"}
command = ["/usr/local/cpanel/bin/uapi", "--output=json", "DomainInfo", "domains_data"]
result = subprocess.run(command, stdout=subprocess.PIPE, stderr=subprocess.PIPE, universal_newlines=True, timeout=45)
if result.returncode:
    raise SystemExit("SEO_DOMAIN_INSPECTION: cPanel metadata unavailable")
payload = json.loads(result.stdout)
if not payload.get("result", {}).get("status"):
    raise SystemExit("SEO_DOMAIN_INSPECTION: cPanel metadata request failed")

def walk(value):
    if isinstance(value, list):
        for item in value:
            yield from walk(item)
    elif isinstance(value, dict):
        if value.get("domain") in domains:
            yield value
        for item in value.values():
            yield from walk(item)

for record in walk(payload.get("result", {}).get("data", {})):
    safe = {key: value for key, value in record.items() if key in {
        "domain", "documentroot", "is_https_redirecting", "has_redirect",
        "ssl_redirect", "is_ssl", "subdomain", "parentdomain", "rootdomain",
    }}
    root = record.get("documentroot")
    if root:
        htaccess = Path(root) / ".htaccess"
        safe["htaccess_exists"] = htaccess.is_file()
    print("SEO_DOMAIN_INSPECTION " + json.dumps(safe, sort_keys=True))
