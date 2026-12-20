from pathlib import Path
import hashlib,json

def change(rel,s):
 if rel in ['resources/legacy/static/index.php','resources/views/pages/home.blade.php','resources/views/pages/services.blade.php']:
  s=s.replace('id="tbf-tabs" role="tablist" aria-label="Services categories"','id="tbf-tabs" role="group" aria-label="Filter services by category"').replace('id="tbf-tabs" role="tablist"','id="tbf-tabs" role="group" aria-label="Filter questions by service"')
  if rel.endswith(('index.php','home.blade.php')):s=s.replace('>Read More</a>','>Compare plans</a>')
 elif rel=='resources/legacy/static/business-system-offers.php':
  assert s.count('aria-label="Explore <?=')==1
  s=s.replace('aria-label="Explore <?=','aria-label="Explore service: <?=')
 elif rel in ['public/js/src/script.js','public/js/min/combined.min.js']:
  s+=(Path(__file__).parent/'filter-enhancement.js').read_text()
 elif rel=='resources/legacy/static/footer.php':
  assert s.count('combined.min.js?v=bfe5467babce')==1
  s=s.replace('combined.min.js?v=bfe5467babce','combined.min.js?v=seo-20261220-b')
 elif rel=='resources/views/layouts/app.blade.php':
  needle='<link rel="stylesheet" href="{{ asset(\'css/website-launch.css\') }}?v=20261215-partner2">';assert s.count(needle)==1
  s=s.replace(needle,needle+'\n    <link rel="stylesheet" href="{{ asset(\'css/site-accessibility.css\') }}?v=20261220-a">\n    @include(\'partials.icon-subsets\')')
 elif rel=='resources/legacy/static/head-css.php':
  needle="  ['href' => '/css/website-launch.css?v=20261215-partner2'],";assert s.count(needle)==1
  s=s.replace(needle,needle+"\n  ['href' => '/css/site-accessibility.css?v=20261220-a'],")
  needle='''  echo '<link rel="stylesheet" href="' . $href . '"' . $attrs . ">\\n";''';assert s.count(needle)==1
  replacement='''  $isHome = in_array(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), ['/', '/index.php'], true);
  $critical = $isHome && $style['href'] === '/css/min/combined.min.css' && class_exists(\\App\\Support\\CriticalStylesheet::class)
    ? \\App\\Support\\CriticalStylesheet::asset('css/min/combined.min.css', 'css/min/home-critical.css')
    : null;
  if ($critical) {
    echo '<link rel="stylesheet" href="/' . htmlspecialchars($critical, ENT_QUOTES) . '">' . "\\n";
    echo '<link rel="preload" as="style" href="' . $href . '" onload="this.onload=null;this.rel=\\\'stylesheet\\\'">' . "\\n";
  } else {
    echo '<link rel="stylesheet" href="' . $href . '"' . $attrs . ">\\n";
  }'''
  s=s.replace(needle,replacement)
  s+="\ninclude __DIR__ . '/icon-subsets.php';\n"
 else:raise AssertionError('Unexpected transformation')
 return s

def prepare(root,add):
 expected=json.loads((Path(__file__).parent/'toronto-before.json').read_text())
 for rel,before in expected.items():
  raw=(root/rel).read_bytes();assert hashlib.sha256(raw).hexdigest()==before,'Current source drift: '+rel
  data=change(rel,raw.decode()).encode();assert data!=raw,'Expected reviewed change: '+rel
  add(rel,data,before)
