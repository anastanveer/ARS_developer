"""Owner-approved phone-only setup: reject unauthenticated unused incoming webhooks."""
from pathlib import Path
import base64,hashlib,json,os,subprocess,urllib.request
from html.parser import HTMLParser
APP=Path('/home/arsdojcg/arsdeveloper_app');WEB=Path('/home/arsdojcg/arsdeveloper.co.uk')
BACK=Path('/home/arsdojcg/seo-fix-backups/20261230-ars-webhook-security')
SPEC={'app/Http/Controllers/WhatsAppWebhookController.php': {'before_sha256': '8bb6b9bb7202158f962a0449783c571eebbb00b2ffd437918078a4a9573a1870', 'after_sha256': '2aac2f31fa01d199ff81d7b2db2daf37e55cf7b2b2de293fea92f9052666d200'}, 'config/whatsapp.php': {'before_sha256': '5c75a0c900bccd2a3bb8ebf34d3074f32bb07828ad8ac3f69603940b2e8ee532', 'after_sha256': '8d0f392721167213169c52d7eee885d98af8f32007100f715c415e885d07ce15'}, 'app/Models/WhatsAppWebhookLog.php': {'before_sha256': 'c7995ebd8219dcfa072e1d37cc672060f1020674ca7e97dcbe329c94c17e7932', 'after_sha256': 'e860a0b45116aab8b19c6ffc2ec0088b6ebfe24e159fae05307f58aae2d20223'}};PAYLOAD={'app/Http/Controllers/WhatsAppWebhookController.php': 'PD9waHAKCm5hbWVzcGFjZSBBcHBcSHR0cFxDb250cm9sbGVyczsKCnVzZSBBcHBcTW9kZWxzXENoYXRDb252ZXJzYXRpb247CnVzZSBBcHBcTW9kZWxzXENoYXRNZXNzYWdlOwp1c2UgQXBwXE1vZGVsc1xXaGF0c0FwcFdlYmhvb2tMb2c7CnVzZSBBcHBcU2VydmljZXNcV2hhdHNBcHBTZXJ2aWNlOwp1c2UgSWxsdW1pbmF0ZVxIdHRwXEpzb25SZXNwb25zZTsKdXNlIElsbHVtaW5hdGVcSHR0cFxSZXF1ZXN0Owp1c2UgSWxsdW1pbmF0ZVxTdXBwb3J0XEFycjsKdXNlIElsbHVtaW5hdGVcU3VwcG9ydFxGYWNhZGVzXExvZzsKdXNlIElsbHVtaW5hdGVcU3VwcG9ydFxTdHI7CgpjbGFzcyBXaGF0c0FwcFdlYmhvb2tDb250cm9sbGVyIGV4dGVuZHMgQ29udHJvbGxlcgp7CiAgICBwdWJsaWMgZnVuY3Rpb24gX19jb25zdHJ1Y3QocHJpdmF0ZSByZWFkb25seSBXaGF0c0FwcFNlcnZpY2UgJHdoYXRzQXBwU2VydmljZSkKICAgIHsKICAgIH0KCiAgICBwdWJsaWMgZnVuY3Rpb24gdmVyaWZ5KFJlcXVlc3QgJHJlcXVlc3QpCiAgICB7CiAgICAgICAgJG1vZGUgPSAoc3RyaW5nKSAkcmVxdWVzdC0+cXVlcnkoJ2h1Yl9tb2RlJywgJHJlcXVlc3QtPnF1ZXJ5KCdodWIubW9kZScsICcnKSk7CiAgICAgICAgJHRva2VuID0gKHN0cmluZykgJHJlcXVlc3QtPnF1ZXJ5KCdodWJfdmVyaWZ5X3Rva2VuJywgJHJlcXVlc3QtPnF1ZXJ5KCdodWIudmVyaWZ5X3Rva2VuJywgJycpKTsKICAgICAgICAkY2hhbGxlbmdlID0gKHN0cmluZykgJHJlcXVlc3QtPnF1ZXJ5KCdodWJfY2hhbGxlbmdlJywgJHJlcXVlc3QtPnF1ZXJ5KCdodWIuY2hhbGxlbmdlJywgJycpKTsKCiAgICAgICAgJHZlcmlmeVRva2VuID0gKHN0cmluZykgY29uZmlnKCd3aGF0c2FwcC52ZXJpZnlfdG9rZW4nKTsKICAgICAgICBpZiAoJHZlcmlmeVRva2VuICE9PSAnJyAmJiAkbW9kZSA9PT0gJ3N1YnNjcmliZScgJiYgaGFzaF9lcXVhbHMoJHZlcmlmeVRva2VuLCAkdG9rZW4pKSB7CiAgICAgICAgICAgIHJldHVybiByZXNwb25zZSgkY2hhbGxlbmdlLCAyMDApOwogICAgICAgIH0KCiAgICAgICAgTG9nOjp3YXJuaW5nKCdXaGF0c0FwcCB3ZWJob29rIHZlcmlmaWNhdGlvbiBmYWlsZWQuJywgWwogICAgICAgICAgICAnbW9kZScgPT4gJG1vZGUsCiAgICAgICAgXSk7CgogICAgICAgIHJldHVybiByZXNwb25zZSgnSW52YWxpZCB2ZXJpZnkgdG9rZW4uJywgNDAzKTsKICAgIH0KCiAgICBwdWJsaWMgZnVuY3Rpb24gcmVjZWl2ZShSZXF1ZXN0ICRyZXF1ZXN0KTogSnNvblJlc3BvbnNlCiAgICB7CiAgICAgICAgJHNlY3JldCA9IChzdHJpbmcpIGNvbmZpZygnd2hhdHNhcHAuYXBwX3NlY3JldCcpOwogICAgICAgIGlmICgkc2VjcmV0ID09PSAnJykgewogICAgICAgICAgICByZXR1cm4gcmVzcG9uc2UoKS0+anNvbihbJ3N1Y2Nlc3MnID0+IGZhbHNlLCAnbWVzc2FnZScgPT4gJ1dlYmhvb2sgdmVyaWZpY2F0aW9uIGlzIG5vdCBjb25maWd1cmVkLiddLCA1MDMpOwogICAgICAgIH0KCiAgICAgICAgJHNpZ25hdHVyZSA9IChzdHJpbmcpICRyZXF1ZXN0LT5oZWFkZXIoJ1gtSHViLVNpZ25hdHVyZS0yNTYnLCAnJyk7CiAgICAgICAgJGV4cGVjdGVkID0gJ3NoYTI1Nj0nIC4gaGFzaF9obWFjKCdzaGEyNTYnLCAkcmVxdWVzdC0+Z2V0Q29udGVudCgpLCAkc2VjcmV0KTsKICAgICAgICBpZiAoIWhhc2hfZXF1YWxzKCRleHBlY3RlZCwgJHNpZ25hdHVyZSkpIHsKICAgICAgICAgICAgcmV0dXJuIHJlc3BvbnNlKCktPmpzb24oWydzdWNjZXNzJyA9PiBmYWxzZSwgJ21lc3NhZ2UnID0+ICdJbnZhbGlkIHdlYmhvb2sgc2lnbmF0dXJlLiddLCA0MDMpOwogICAgICAgIH0KCiAgICAgICAgJHBheWxvYWQgPSAkcmVxdWVzdC0+YWxsKCk7CgogICAgICAgIExvZzo6aW5mbygnV2hhdHNBcHAgd2ViaG9vayByZWNlaXZlZC4nLCBbJ3BheWxvYWQnID0+ICRwYXlsb2FkXSk7CgogICAgICAgICRsb2cgPSBXaGF0c0FwcFdlYmhvb2tMb2c6OnF1ZXJ5KCktPmNyZWF0ZShbCiAgICAgICAgICAgICdldmVudF90eXBlJyA9PiAkdGhpcy0+ZGV0ZWN0RXZlbnRUeXBlKCRwYXlsb2FkKSwKICAgICAgICAgICAgJ3BheWxvYWQnID0+ICRwYXlsb2FkLAogICAgICAgICAgICAncHJvY2Vzc2VkJyA9PiBmYWxzZSwKICAgICAgICBdKTsKCiAgICAgICAgJHBhcnNlZCA9ICR0aGlzLT53aGF0c0FwcFNlcnZpY2UtPnBhcnNlV2ViaG9va1BheWxvYWQoJHBheWxvYWQpOwoKICAgICAgICBmb3JlYWNoICgkcGFyc2VkWydtZXNzYWdlcyddIGFzICRtZXNzYWdlKSB7CiAgICAgICAgICAgICR0aGlzLT5zdG9yZUluYm91bmRNZXNzYWdlKCRtZXNzYWdlKTsKICAgICAgICB9CgogICAgICAgIGZvcmVhY2ggKCRwYXJzZWRbJ3N0YXR1c2VzJ10gYXMgJHN0YXR1cykgewogICAgICAgICAgICAkdGhpcy0+YXBwbHlTdGF0dXNVcGRhdGUoJHN0YXR1cyk7CiAgICAgICAgfQoKICAgICAgICAkbG9nLT5mb3JjZUZpbGwoWydwcm9jZXNzZWQnID0+IHRydWVdKS0+c2F2ZSgpOwoKICAgICAgICByZXR1cm4gcmVzcG9uc2UoKS0+anNvbihbCiAgICAgICAgICAgICdzdWNjZXNzJyA9PiB0cnVlLAogICAgICAgICAgICAnbWVzc2FnZXMnID0+IGNvdW50KCRwYXJzZWRbJ21lc3NhZ2VzJ10pLAogICAgICAgICAgICAnc3RhdHVzZXMnID0+IGNvdW50KCRwYXJzZWRbJ3N0YXR1c2VzJ10pLAogICAgICAgIF0pOwogICAgfQoKICAgIHByb3RlY3RlZCBmdW5jdGlvbiBzdG9yZUluYm91bmRNZXNzYWdlKGFycmF5ICRtZXNzYWdlKTogdm9pZAogICAgewogICAgICAgICRwaG9uZSA9ICR0aGlzLT53aGF0c0FwcFNlcnZpY2UtPm5vcm1hbGl6ZVBob25lKChzdHJpbmcpICgkbWVzc2FnZVsnZnJvbSddID8/ICcnKSk7CiAgICAgICAgaWYgKCRwaG9uZSA9PT0gJycpIHsKICAgICAgICAgICAgcmV0dXJuOwogICAgICAgIH0KCiAgICAgICAgJGNvbnZlcnNhdGlvbiA9IENoYXRDb252ZXJzYXRpb246OnF1ZXJ5KCkKICAgICAgICAgICAgLT53aGVyZSgncGhvbmUnLCAkcGhvbmUpCiAgICAgICAgICAgIC0+bGF0ZXN0KCdpZCcpCiAgICAgICAgICAgIC0+Zmlyc3QoKTsKCiAgICAgICAgaWYgKCEkY29udmVyc2F0aW9uKSB7CiAgICAgICAgICAgICRjb252ZXJzYXRpb24gPSBDaGF0Q29udmVyc2F0aW9uOjpxdWVyeSgpLT5jcmVhdGUoWwogICAgICAgICAgICAgICAgJ3B1YmxpY190b2tlbicgPT4gKHN0cmluZykgU3RyOjp1dWlkKCksCiAgICAgICAgICAgICAgICAnbmFtZScgPT4gJG1lc3NhZ2VbJ3Byb2ZpbGVfbmFtZSddID86ICdXaGF0c0FwcCBWaXNpdG9yJywKICAgICAgICAgICAgICAgICdwaG9uZScgPT4gJHBob25lLAogICAgICAgICAgICAgICAgJ3ByZWZlcnJlZF9jaGFubmVsJyA9PiAnd2hhdHNhcHAnLAogICAgICAgICAgICAgICAgJ3N0YXR1cycgPT4gJ29wZW4nLAogICAgICAgICAgICAgICAgJ3NvdXJjZV9wYWdlJyA9PiAnd2hhdHNhcHA6d2ViaG9vaycsCiAgICAgICAgICAgICAgICAnbGFzdF92aXNpdG9yX21lc3NhZ2VfYXQnID0+IG5vdygpLAogICAgICAgICAgICBdKTsKICAgICAgICB9CgogICAgICAgICRleGlzdHMgPSBDaGF0TWVzc2FnZTo6cXVlcnkoKS0+d2hlcmUoJ2V4dGVybmFsX21lc3NhZ2VfaWQnLCAoc3RyaW5nKSAoJG1lc3NhZ2VbJ21lc3NhZ2VfaWQnXSA/PyAnJykpLT5leGlzdHMoKTsKICAgICAgICBpZiAoJGV4aXN0cykgewogICAgICAgICAgICByZXR1cm47CiAgICAgICAgfQoKICAgICAgICAkYm9keSA9ICRtZXNzYWdlWydib2R5J10gPzogJ1tXaGF0c0FwcCAnIC4gKCRtZXNzYWdlWyd0eXBlJ10gPzogJ21lc3NhZ2UnKSAuICddJzsKICAgICAgICBpZiAoKCRtZXNzYWdlWyd0eXBlJ10gPz8gJycpID09PSAnaW1hZ2UnICYmICFzdHJfY29udGFpbnMoJGJvZHksICdbV2hhdHNBcHAnKSkgewogICAgICAgICAgICAkYm9keSAuPSAnIFtpbWFnZV0nOwogICAgICAgIH0KCiAgICAgICAgJGNvbnZlcnNhdGlvbi0+bWVzc2FnZXMoKS0+Y3JlYXRlKFsKICAgICAgICAgICAgJ3NlbmRlcl90eXBlJyA9PiAndmlzaXRvcicsCiAgICAgICAgICAgICdzZW5kZXJfbmFtZScgPT4gJG1lc3NhZ2VbJ3Byb2ZpbGVfbmFtZSddID86ICgkY29udmVyc2F0aW9uLT5uYW1lID86ICdXaGF0c0FwcCBWaXNpdG9yJyksCiAgICAgICAgICAgICdib2R5JyA9PiAkYm9keSwKICAgICAgICAgICAgJ2NoYW5uZWwnID0+ICd3aGF0c2FwcCcsCiAgICAgICAgICAgICdleHRlcm5hbF9tZXNzYWdlX2lkJyA9PiAkbWVzc2FnZVsnbWVzc2FnZV9pZCddID86IG51bGwsCiAgICAgICAgICAgICdtZXNzYWdlX3N0YXR1cycgPT4gJ3JlY2VpdmVkJywKICAgICAgICAgICAgJ3Jhd19wYXlsb2FkJyA9PiAkbWVzc2FnZVsncmF3J10gPz8gbnVsbCwKICAgICAgICAgICAgJ2lzX3JlYWRfYnlfYWRtaW4nID0+IGZhbHNlLAogICAgICAgICAgICAnaXNfcmVhZF9ieV92aXNpdG9yJyA9PiB0cnVlLAogICAgICAgIF0pOwoKICAgICAgICAkY29udmVyc2F0aW9uLT5mb3JjZUZpbGwoWwogICAgICAgICAgICAncHJlZmVycmVkX2NoYW5uZWwnID0+ICd3aGF0c2FwcCcsCiAgICAgICAgICAgICdwaG9uZScgPT4gJHBob25lLAogICAgICAgICAgICAnc3RhdHVzJyA9PiAnb3BlbicsCiAgICAgICAgICAgICdjbG9zZWRfYXQnID0+IG51bGwsCiAgICAgICAgICAgICdsYXN0X3Zpc2l0b3JfbWVzc2FnZV9hdCcgPT4gbm93KCksCiAgICAgICAgXSktPnNhdmUoKTsKICAgIH0KCiAgICBwcm90ZWN0ZWQgZnVuY3Rpb24gYXBwbHlTdGF0dXNVcGRhdGUoYXJyYXkgJHN0YXR1cyk6IHZvaWQKICAgIHsKICAgICAgICAkbWVzc2FnZSA9IENoYXRNZXNzYWdlOjpxdWVyeSgpCiAgICAgICAgICAgIC0+d2hlcmUoJ2V4dGVybmFsX21lc3NhZ2VfaWQnLCAoc3RyaW5nKSAoJHN0YXR1c1snbWVzc2FnZV9pZCddID8/ICcnKSkKICAgICAgICAgICAgLT5maXJzdCgpOwoKICAgICAgICBpZiAoISRtZXNzYWdlKSB7CiAgICAgICAgICAgIHJldHVybjsKICAgICAgICB9CgogICAgICAgICRtZXNzYWdlLT5mb3JjZUZpbGwoWwogICAgICAgICAgICAnbWVzc2FnZV9zdGF0dXMnID0+ICRzdGF0dXNbJ3N0YXR1cyddID86ICRtZXNzYWdlLT5tZXNzYWdlX3N0YXR1cywKICAgICAgICAgICAgJ3Jhd19wYXlsb2FkJyA9PiAkc3RhdHVzWydyYXcnXSA/PyAkbWVzc2FnZS0+cmF3X3BheWxvYWQsCiAgICAgICAgXSktPnNhdmUoKTsKICAgIH0KCiAgICBwcm90ZWN0ZWQgZnVuY3Rpb24gZGV0ZWN0RXZlbnRUeXBlKGFycmF5ICRwYXlsb2FkKTogP3N0cmluZwogICAgewogICAgICAgIGlmIChBcnI6OmhhcygkcGF5bG9hZCwgJ2VudHJ5LjAuY2hhbmdlcy4wLnZhbHVlLm1lc3NhZ2VzLjAnKSkgewogICAgICAgICAgICByZXR1cm4gJ21lc3NhZ2UnOwogICAgICAgIH0KCiAgICAgICAgaWYgKEFycjo6aGFzKCRwYXlsb2FkLCAnZW50cnkuMC5jaGFuZ2VzLjAudmFsdWUuc3RhdHVzZXMuMCcpKSB7CiAgICAgICAgICAgIHJldHVybiAnc3RhdHVzJzsKICAgICAgICB9CgogICAgICAgIHJldHVybiAndW5rbm93bic7CiAgICB9Cn0K', 'config/whatsapp.php': 'PD9waHAKCnJldHVybiBbCiAgICAvLyBLZWVwIHRoZSBhY2Nlc3MgdG9rZW4gaW4gLmVudiBvbmx5LiBUZW1wb3JhcnkgdG9rZW5zIHdpbGwgZXhwaXJlOyBtb3ZlIHRvIGEgcGVybWFuZW50IHN5c3RlbS11c2VyIHRva2VuIGZvciBwcm9kdWN0aW9uLgogICAgJ2FjY2Vzc190b2tlbicgPT4gZW52KCdXSEFUU0FQUF9BQ0NFU1NfVE9LRU4nLCAnJyksCiAgICAncGhvbmVfbnVtYmVyX2lkJyA9PiBlbnYoJ1dIQVRTQVBQX1BIT05FX05VTUJFUl9JRCcsICc5NTc3NzIwMDc0Mjk1MTQnKSwKICAgICdidXNpbmVzc19hY2NvdW50X2lkJyA9PiBlbnYoJ1dIQVRTQVBQX0JVU0lORVNTX0FDQ09VTlRfSUQnLCAnOTEzMjc4MTU4MjQ1OTAyJyksCiAgICAndmVyaWZ5X3Rva2VuJyA9PiBlbnYoJ1dIQVRTQVBQX1ZFUklGWV9UT0tFTicsICcnKSwKICAgICdhcHBfc2VjcmV0JyA9PiBlbnYoJ1dIQVRTQVBQX0FQUF9TRUNSRVQnLCAnJyksCiAgICAnZ3JhcGhfdmVyc2lvbicgPT4gZW52KCdXSEFUU0FQUF9HUkFQSF9WRVJTSU9OJywgJ3YyMi4wJyksCiAgICAnZGVmYXVsdF9yZWNpcGllbnQnID0+IGVudignV0hBVFNBUFBfREVGQVVMVF9SRUNJUElFTlQnLCAnOTcxNTQyNDM1NDE4JyksCiAgICAnYWRtaW5fcmVjaXBpZW50JyA9PiBlbnYoJ1dIQVRTQVBQX0FETUlOX1JFQ0lQSUVOVCcsIGVudignV0hBVFNBUFBfREVGQVVMVF9SRUNJUElFTlQnLCAnOTcxNTQyNDM1NDE4JykpLAogICAgJ3RpbWVvdXQnID0+IChpbnQpIGVudignV0hBVFNBUFBfVElNRU9VVCcsIDE1KSwKICAgIC8vIFdlYmhvb2sgVVJMIG11c3QgYmUgcHVibGljIEhUVFBTLiBMb2NhbCB0ZXN0aW5nIHdpbGwgbmVlZCBuZ3JvayBvciBhbm90aGVyIHR1bm5lbC4KICAgICdlbmFibGVkJyA9PiBlbnYoJ1dIQVRTQVBQX0VOQUJMRUQnLCB0cnVlKSwKXTsK', 'app/Models/WhatsAppWebhookLog.php': 'PD9waHAKCm5hbWVzcGFjZSBBcHBcTW9kZWxzOwoKdXNlIElsbHVtaW5hdGVcRGF0YWJhc2VcRWxvcXVlbnRcRmFjdG9yaWVzXEhhc0ZhY3Rvcnk7CnVzZSBJbGx1bWluYXRlXERhdGFiYXNlXEVsb3F1ZW50XE1vZGVsOwoKY2xhc3MgV2hhdHNBcHBXZWJob29rTG9nIGV4dGVuZHMgTW9kZWwKewogICAgdXNlIEhhc0ZhY3Rvcnk7CgogICAgcHJvdGVjdGVkICR0YWJsZSA9ICd3aGF0c2FwcF93ZWJob29rX2xvZ3MnOwoKICAgIHByb3RlY3RlZCAkZmlsbGFibGUgPSBbCiAgICAgICAgJ2V2ZW50X3R5cGUnLAogICAgICAgICdwYXlsb2FkJywKICAgICAgICAncHJvY2Vzc2VkJywKICAgIF07CgogICAgcHJvdGVjdGVkICRjYXN0cyA9IFsKICAgICAgICAncGF5bG9hZCcgPT4gJ2FycmF5JywKICAgICAgICAncHJvY2Vzc2VkJyA9PiAnYm9vbGVhbicsCiAgICBdOwp9Cg=='}
PHP='/usr/local/bin/php';sha=lambda b:hashlib.sha256(b).hexdigest()
class Page(HTMLParser):
    def __init__(self):
        HTMLParser.__init__(self);self.parts=[];self.text=[];self.skip=0;self.schema=None;self.schemas=[]
    def handle_starttag(self,tag,attrs):
        a=dict(attrs)
        if tag in ['meta','link','a','form','input','textarea','select','button','h1']:
            if (tag=='meta' and a.get('name')=='csrf-token'):a['content']='CSRF_TOKEN'
            if (tag=='input' and a.get('name')=='_token'):a['value']='CSRF_TOKEN'
            self.parts.append([tag,a])
        if tag in ['script','style']:
            self.skip+=1
            if tag=='script' and a.get('type')=='application/ld+json':self.schema=''
    def handle_endtag(self,tag):
        if tag in ['script','style']:
            self.skip=max(0,self.skip-1)
            if tag=='script' and self.schema is not None:
                self.schemas.append(json.loads(self.schema));self.schema=None
    def handle_data(self,value):
        if self.schema is not None:self.schema+=value
        if not self.skip and value.strip():self.text.append(value.strip())
def parse(doc):
    p=Page();p.feed(doc);return {'parts':p.parts,'text':p.text,'schemas':p.schemas}

def get(path):
 req=urllib.request.Request('https://arsdeveloper.co.uk'+path,headers={'User-Agent':'Owner-security-passive-QA/1.0','Cache-Control':'no-cache'})
 with urllib.request.urlopen(req,timeout=30) as r:
  assert r.status==200
  return parse(r.read().decode())
def protected():
 paths=[APP/'.env',APP/'bootstrap/app.php',APP/'composer.lock',WEB/'.htaccess',WEB/'index.php']
 for folder in [APP/'app',APP/'config',APP/'routes',APP/'resources',WEB/'assets',WEB/'build']:
  paths.extend(p for p in folder.rglob('*') if p.is_file() and p.name!='error_log' and p.suffix!='.log')
 return {str(p):sha(p.read_bytes()) for p in paths if p.is_file() and p not in [APP/k for k in SPEC]}
def atomic(p,data,mode):
 temp=p.with_name('.'+p.name+'.security-next');assert not temp.exists();temp.write_bytes(data);os.chmod(str(temp),mode);os.replace(str(temp),str(p))
def php(code):
 r=subprocess.run([PHP,'-r',code],cwd=str(APP),stdout=subprocess.PIPE,stderr=subprocess.PIPE,universal_newlines=True)
 assert r.returncode==0,'Runtime check failed; private output withheld'
 return json.loads(r.stdout)
BOOT="require '/home/arsdojcg/arsdeveloper_app/vendor/autoload.php'; $app=require '/home/arsdojcg/arsdeveloper_app/bootstrap/app.php'; $app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap(); "
assert Path.home()==Path('/home/arsdojcg') and not BACK.exists()
flags=php(BOOT+"echo json_encode(['cached'=>$app->configurationIsCached(),'secret_configured'=>(string)config('whatsapp.app_secret')!=='','debug'=>(bool)config('app.debug')]);")
assert not flags['cached'] and not flags['secret_configured'] and not flags['debug'],'Phone-only/missing-signing-secret assumption changed'
original={};mode={};candidate={}
for k,v in SPEC.items():
 p=APP/k;original[k]=p.read_bytes();mode[k]=p.stat().st_mode&0o777;candidate[k]=base64.b64decode(PAYLOAD[k])
 assert sha(original[k])==v['before_sha256'] and sha(candidate[k])==v['after_sha256'],'Selected source drift: '+k
paths=['/','/custom-crm-development','/erp-software-development','/contact','/admin/login']
before={p:get(p) for p in paths};state=protected()
BACK.mkdir(parents=True,mode=0o700)
for k,b in original.items():
 saved=BACK/'original'/k;saved.parent.mkdir(parents=True,exist_ok=True);saved.write_bytes(b)
 staged=BACK/'candidate'/k;staged.parent.mkdir(parents=True,exist_ok=True);staged.write_bytes(candidate[k])
 assert subprocess.run([PHP,'-l',str(staged)],stdout=subprocess.PIPE,stderr=subprocess.PIPE).returncode==0
(BACK/'prepared.json').write_text(json.dumps({'spec':SPEC,'protected':state,'before':before},indent=2))
rollback='from pathlib import Path\nimport hashlib,os\nAPP=Path('+repr(str(APP))+');BACK=Path('+repr(str(BACK))+');SPEC='+repr(SPEC)+'\n'
rollback+="for k,v in SPEC.items():\n p=APP/k;assert hashlib.sha256(p.read_bytes()).hexdigest()==v['after_sha256'],'Later source drift'\n"
rollback+="for k,v in SPEC.items():\n p=APP/k;b=(BACK/'original'/k).read_bytes();assert hashlib.sha256(b).hexdigest()==v['before_sha256'];t=p.with_name('.'+p.name+'.rollback-next');t.write_bytes(b);os.chmod(str(t),p.stat().st_mode&0o777);os.replace(str(t),str(p))\nprint('Scoped webhook originals restored.')\n"
compile(rollback,'rollback.py','exec');(BACK/'rollback.py').write_text(rollback)
changed=[]
try:
 assert protected()==state
 for k,b in candidate.items():
  assert sha((APP/k).read_bytes())==SPEC[k]['before_sha256'];atomic(APP/k,b,mode[k]);changed.append(k)
 check=php(BOOT+"$r=Illuminate\\Http\\Request::create('/webhooks/whatsapp','POST',[],[],[],['CONTENT_TYPE'=>'application/json'],'{}');$response=$app->make(App\\Http\\Controllers\\WhatsAppWebhookController::class)->receive($r);echo json_encode(['status'=>$response->getStatusCode(),'success'=>$response->getData(true)['success']]);")
 assert check=={'status':503,'success':False},'Unused incoming API did not fail closed'
 after={p:get(p) for p in paths};assert before==after and protected()==state,'Protected public/site content changed'
 for k in SPEC:assert sha((APP/k).read_bytes())==SPEC[k]['after_sha256']
 receipt={'status':'verified_live_source_and_fail_closed','files':{k:v['after_sha256'] for k,v in SPEC.items()},'protected_files':len(state),'protected_unchanged':True,'public_and_phone_links_preserved':len(paths),'unsigned_internal_request_status':503,'http_webhook_posts':0,'database_writes':0,'messages_sent':0,'environment_changed':False,'backup':str(BACK)}
 (BACK/'receipt.json').write_text(json.dumps(receipt,indent=2));print(json.dumps(receipt))
except Exception:
 for k in reversed(changed):
  assert sha((APP/k).read_bytes())==SPEC[k]['after_sha256'],'Concurrent source change';atomic(APP/k,original[k],mode[k])
 print(json.dumps({'status':'failed_rolled_back' if changed else 'failed_before_write'}));raise
