from pathlib import Path
import re

# Native headings preserve the original typographic classes and existing filtering.
def headings(s):
    count=0
    def convert(match):
        nonlocal count
        level,attrs,text=match.group(1),match.group(2) or '',match.group(3)
        # Keep nested pricing plan headings; the main section/card jumps become H3.
        if 'id="starter-price"' in attrs or 'id="growth-price"' in attrs or 'id="enterprise-price"' in attrs:return match.group(0)
        cls='tb-heading-like-h'+level
        if 'class="' in attrs:attrs=attrs.replace('class="','class="'+cls+' ',1)
        else:attrs=' class="'+cls+'"'+attrs
        count+=1
        return '<h3'+attrs+'>'+text+'</h3>'
    # Homepage cards are siblings beneath H2 section headings; H4/H5 had skipped levels.
    s=re.sub(r'<h([45])(\s[^>]*)?>(.*?)</h\1>',convert,s,flags=re.S)
    assert count>=10,'Homepage heading scope changed'
    # These are short list labels beneath the section, not additional sections.
    s=re.sub(r'<h6(\s[^>]*)?>(.*?)</h6>',lambda m:'<p class="tb-heading-like-h6"'+(m.group(1) or '')+'>'+m.group(2)+'</p>',s,flags=re.S)
    # Let the critical marketing message render before animation JS initialises.
    start=s.index('<div class="section-banner">');end=s.index('<!-- Section',start+30)
    hero=s[start:end]
    hero=re.sub(r'\sdata-animate="[^"]+"','',hero)
    for token in ['animate-box','animated','animate__animated']:hero=re.sub(r'(?<=\s)'+token+r'(?=[\s"])','',hero)
    s=s[:start]+hero+s[end:]
    return s

def logo(s):
    pattern=r'<img\b[^>]*class="site-logo"[^>]*>'
    matches=re.findall(pattern,s,re.S);assert len(matches)==1,'Header logo scope changed'
    old=matches[0];new=re.sub(r'\s(?:loading|fetchpriority|width|height|alt)="[^"]*"','',old)
    new=new[:-1]+' alt="TorontoBytes" width="234" height="92" loading="eager" fetchpriority="high">'
    new='\n'.join(line.rstrip() for line in new.splitlines())
    return s.replace(old,new)

def selectors(s):
    assert s.count('.service-title h4')==2,'Service filter source changed'
    return s.replace('.service-title h4','.service-title h3, .service-title h4')

if __name__=='__main__':
    root=Path('work/remaining-fixes-2026-12-20/toronto')
    for rel in ['resources/legacy/static/index.php','resources/views/pages/home.blade.php']:
        p=root/rel;p.write_text(headings(p.read_text()))
    for rel in ['resources/legacy/static/header.php','resources/views/partials/header.blade.php']:
        p=root/rel;p.write_text(logo(p.read_text()))
    for rel in ['public/js/src/script.js','public/js/min/combined.min.js']:
        p=root/rel;p.write_text(selectors(p.read_text()))
    for rel in ['resources/legacy/static/head-css.php','resources/views/layouts/app.blade.php']:
        p=root/rel;s=p.read_text();assert s.count('20261220-b')==1;p.write_text(s.replace('20261220-b','20261220-c'))
    p=root/'resources/legacy/static/footer.php';s=p.read_text();assert s.count('combined.min.js?v=seo-20261220-b')==1;p.write_text(s.replace('combined.min.js?v=seo-20261220-b','combined.min.js?v=seo-20261220-c'))
    print('Native homepage headings, filtering, immediate hero content, and eager header logos prepared.')
