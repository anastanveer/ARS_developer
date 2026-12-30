from pathlib import Path
import hashlib,json,zipfile
sha=lambda b:hashlib.sha256(b).hexdigest()
rows=[]
b=Path('/home/arsdojcg/seo-fix-backups/20261230-anas-enquiry-entry');d=json.loads((b/'prepared.json').read_text());receipt=json.loads((b/'receipt.json').read_text());web=Path('/home/arsdojcg/anastanveer.com')
assert receipt['status']=='verified_live_enquiry_entry'
assert all(sha((web/name).read_bytes())==value for name,value in d['files'].items())
assert all(sha(Path(name).read_bytes())==value for name,value in d['protected'].items())
assert sha((b/'originals.zip').read_bytes())==receipt['originals_zip_sha256']
with zipfile.ZipFile(b/'originals.zip') as z:
 assert z.testzip() is None
 for name in d['changed']:
  if d['before'][name]['sha256'] is not None:assert sha(z.read(name))==d['before'][name]['sha256']
compile((b/'rollback.py').read_text(),'rollback.py','exec')
versions=json.loads((web/'backend/vendor/composer/installed.json').read_text());framework=next(p['version'] for p in versions['packages'] if p['name']=='laravel/framework');assert framework=='v12.78.0'
rows.append({'site':'anas','source_commit':receipt['source_commit'],'selected_runtime_hashes_match':len(d['files']),'protected_source_xml_images_match':len(d['protected']),'originals_archive_hash_crc_and_entries_verified':True,'originals_compressed_bytes':(b/'originals.zip').stat().st_size,'rollback_syntax_verified_not_executed':True,'framework':framework})
b=Path('/home/arsdojcg/seo-fix-backups/20261230-ars-enquiry-entry-v2');d=json.loads((b/'prepared.json').read_text());receipt=json.loads((b/'receipt.json').read_text());app=Path('/home/arsdojcg/arsdeveloper_app');assert receipt['status']=='verified_live_enquiry_entry'
for name,v in d['spec']['files'].items():
 assert sha((app/name).read_bytes())==v['after_sha256'];assert sha((b/'originals'/name).read_bytes())==v['before_sha256']
assert all(sha(Path(name).read_bytes())==value for name,value in d['protected'].items());compile((b/'rollback.py').read_text(),'rollback.py','exec')
versions=json.loads((app/'vendor/composer/installed.json').read_text());framework=next(p['version'] for p in versions['packages'] if p['name']=='laravel/framework');assert framework=='v12.78.0'
rows.append({'site':'ars','source_commit':receipt['source_commit'],'selected_template_hashes_match':len(d['spec']['files']),'protected_source_vendor_assets_match':len(d['protected']),'original_template_hashes_verified':True,'rollback_syntax_verified_not_executed':True,'framework':framework})
print(json.dumps({'status':'independent_live_and_recovery_readback_passed','sites':rows,'live_mutations':0,'database_commands':0,'messages_sent':0,'private_data_values_exported':False}))
