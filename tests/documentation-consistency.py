"""Проверяет документацию по составу поставляемой системы средствами стандартной библиотеки."""
from pathlib import Path
from html.parser import HTMLParser
from urllib.parse import urlsplit,unquote
import hashlib,json,re,subprocess,sys,xml.etree.ElementTree as ET
ROOT=Path(__file__).resolve().parents[1]
rows=[]
def check(name,condition,**detail):rows.append({'test':name,'pass':bool(condition),**detail})
def sha(path):return hashlib.sha256(path.read_bytes()).hexdigest()
class Page(HTMLParser):
 def __init__(self):super().__init__();self.refs=[];self.ids=[];self.tables=[];self.details=0;self.closed=0;self.images=[];self.stack=[]
 def handle_starttag(self,tag,attrs):
  a=dict(attrs)
  for key in ['href','src']:
   if a.get(key):self.refs.append(a[key])
  for key in ['id','name']:
   if a.get(key) and tag=='a':self.ids.append(a[key])
  if tag=='table':self.tables.append(a)
  if tag=='details':self.details+=1
  if tag=='img':self.images.append(a)
 def handle_endtag(self,tag):
  if tag=='details':self.closed+=1
def parse(name):
 p=Page();text=(ROOT/name).read_text(encoding='utf-8').replace('<wbr>', '');p.feed(text)
 p.refs += [m.group(1) for m in re.finditer(r'(?<!!)\[[^\]\n]+\]\(([^)\s]+)\)',text)]
 return p,text
def anchors(name):
 p,text=parse(name);out=set(p.ids)
 for heading in re.findall(r'^#{1,6}\s+(.+)$',text,re.M):
  out.add(re.sub(r'[^\w\-\s]','',heading.lower()).replace(' ','-'))
 return out

inventory=json.loads((ROOT/'docs/REPOSITORY_INVENTORY.json').read_bytes())
r=subprocess.run(['git','-C',str(ROOT),'ls-files','-z'],capture_output=True)
if r.returncode==0 and r.stdout:
 files=sorted(r.stdout.decode('utf-8').rstrip('\0').split('\0'));scope='tracked Git files'
else:files=sorted(p.relative_to(ROOT).as_posix() for p in ROOT.rglob('*') if p.is_file() and '.git' not in p.parts and '__pycache__' not in p.parts);scope='prepared source tree'
check('exact-file-inventory',files==inventory['files'],scope=scope,files=len(files))
directories=sorted({str(p).replace('\\','/') for f in files for p in Path(f).parents if str(p)!='.'})
check('exact-directory-count',len(directories)==inventory['directories_count'])
for row in inventory['directories']:
 name=row['directory'];direct=sum(str(Path(f).parent).replace('\\','/')==name for f in files);sub=sum(str(Path(d).parent).replace('\\','/')==name for d in directories)
 check('directory:'+name,direct==row['direct_files'] and sub==row['direct_subdirectories'])

docs=['README.md','CHANGELOG.md','SECURITY.md','THIRD_PARTY_NOTICES.md']+[p.relative_to(ROOT).as_posix() for p in (ROOT/'docs').glob('*.md')]
for name in docs:
 p,text=parse(name);check('balanced-details:'+name,p.details==p.closed)
 for href in p.refs:
  url=urlsplit(href)
  if url.scheme or url.netloc:check('safe-external-scheme:'+href,url.scheme in ['https','mailto']);continue
  target=(ROOT/name).parent/unquote(url.path) if url.path else ROOT/name
  target=target.resolve()
  check('local-link:'+name+':'+href,target.is_relative_to(ROOT.resolve()) and target.exists())
  if url.fragment and target.is_file() and target.suffix.lower()=='.md':check('local-anchor:'+name+':'+href,unquote(url.fragment) in anchors(target.relative_to(ROOT).as_posix()))
 for img in p.images:check('image-alt:'+name+':'+img.get('src',''),bool(img.get('alt','').strip()))
 if name=='README.md':
  check('all-readme-tables-full-width',bool(p.tables) and all(t.get('width')=='100%' for t in p.tables),tables=len(p.tables))
  check('menu-links-match-sections',len(re.findall(r'<td align="center" width="25%">',text))==len(re.findall(r'^## ',text,re.M)))
  check('all-sections-have-return-link',len(re.findall(r'^## ',text,re.M))==text.count('href="#sections"'),sections=len(re.findall(r'^## ',text,re.M)))
  check('fourteen-main-sections',len(re.findall(r'^## ',text,re.M))==14)
  check('version',"define('APP_VERSION','1.4.2')" in (ROOT/'config/config.php').read_text() and 'Версия 1.4.2' in text)
  for email in ['global@demo.invalid']+[f'{role}@{company}.demo.invalid' for company in ['alpha','beta'] for role in ['company-admin','initiator','approver','guard','senior-guard']]:check('public-demo-account:'+email,email in text)
  check('demo-role-access','Кнопка выбора роли' in text and 'случайные пароли' in text)
  check('product-and-owner-credit',all(x in text for x in ['Создание сайтов','WDSR.RU','5043091883','504301001','1255000092995']))
  check('history-versions-match-changelog',re.findall(r'📦 (\d+\.\d+\.\d+) —',text)==re.findall(r'^## (\d+\.\d+\.\d+) —',(ROOT/'CHANGELOG.md').read_text(encoding='utf-8'),re.M))
  noun='каталог' if len(directories)%10==1 and len(directories)%100!=11 else 'каталога' if len(directories)%10 in (2,3,4) and len(directories)%100 not in (12,13,14) else 'каталогов'
  check('directory-count-in-readme',f'{len(directories)} {noun}' in text)
  file_noun='файл' if len(files)%10==1 and len(files)%100!=11 else 'файла' if len(files)%10 in (2,3,4) and len(files)%100 not in (12,13,14) else 'файлов'
  check('file-count-in-readme',bool(re.search(r'\b'+str(len(files))+r' (?:отслеживаем\w+ )?'+file_noun+r'\b',text)))
  check('no-unedited-long-copy-tokens',not re.search(r'[А-Яа-яЁё]{28,}',text))

schema=(ROOT/'database/schema.sql').read_text(encoding='utf-8');tables=re.findall(r'CREATE TABLE\s+`?(\w+)`?',schema)
check('27-tables',len(tables)==27)
db=(ROOT/'docs/DATABASE.md').read_text(encoding='utf-8').replace('<wbr>', '')
for name in tables:check('table-catalog:'+name,code_name:=(f'<code>{name}</code>' in db and f'💾 {name} ·' in db))
route_text=(ROOT/'index.php').read_text(encoding='utf-8');part=route_text[route_text.index('$routes = ['):route_text.index('$handler =')]
routes=re.findall(r"'(/[^']*)'\s*=>\s*\['([^']+)',\s*'([^']+)'\]",part)
check('58-routes',len(routes)==58)
catalog=(ROOT/'docs/ROUTES.md').read_text(encoding='utf-8').replace('<wbr>', '')
for path,module,action in routes:check('route-catalog:'+path+':'+action,f'<code>{path}</code>' in catalog and f'<code>{action}</code>' in catalog)
views=list((ROOT/'views').rglob('*.php'));check('37-views',len(views)==37)
ui=(ROOT/'docs/UI_MAP.md').read_text(encoding='utf-8').replace('<wbr>', '')
for p in views:check('view-catalog:'+p.name,p.relative_to(ROOT).as_posix() in ui)
screens=list((ROOT/'screenshots').rglob('*.jpg'));check('41-screenshots',len(screens)==41)
screen_doc=(ROOT/'docs/SCREENSHOTS.md').read_text(encoding='utf-8').replace('<wbr>', '')
for p in screens:check('screenshot:'+p.name,p.stat().st_size>10000 and p.name in screen_doc and p.read_bytes().startswith(b'\xff\xd8'))
for p in (ROOT/'docs/assets').rglob('*.svg'):
 try:root=ET.fromstring(p.read_bytes());valid=root.tag.endswith('svg') and bool(root.get('viewBox'))
 except ET.ParseError:valid=False
 check('svg:'+p.name,valid)
 text=p.read_text(encoding='utf-8');check('local-active-free-svg:'+p.name,not re.search(r'<(?:script|foreignObject)\b|(?:href|src)=["\']https?://',text,re.I))
register=json.loads((ROOT/'docs/DOCUMENT_REGISTER.json').read_bytes())
for entry in register['documents']:check('document-hash:'+entry['path'],sha(ROOT/entry['path'])==entry['sha256'])
for line in (ROOT/'docs/SHA256SUMS.txt').read_text().splitlines():
 expected,name=line.split('  ',1);check('checksum:'+name,sha(ROOT/name)==expected)
manifest=json.loads((ROOT/'RELEASE-MANIFEST.json').read_bytes())
check('exact-release-manifest',set(manifest['source_hashes'])==set(files)-{'RELEASE-MANIFEST.json'} and all(sha(ROOT/p)==h for p,h in manifest['source_hashes'].items()))
for path in files:
 check('no-runtime-file:'+path,not re.search(r'(^|/)(?:\.git|node_modules|uploads|logs|private|__pycache__)(?:/|$)|\.(?:bak|old|zip|tar|gz|log|docx|pyc)$',path,re.I))
 p=ROOT/path
 if p.suffix.lower() not in ['.jpg','.png','.woff','.woff2','.sig']:
  text=p.read_text(encoding='utf-8');check('no-private-key-or-ssh-command:'+path,not re.search(r'BEGIN (?:OPENSSH |RSA |EC )?PRIVATE KEY|(?:ssh|scp)\s+[^\n]*\s-i\s+',text))
result={'checks':len(rows),'passed':sum(r['pass'] for r in rows),'failed':sum(not r['pass'] for r in rows),'scope':'documentation and source composition; does not replace business acceptance tests','results':rows}
print(json.dumps(result,ensure_ascii=False,indent=2));sys.exit(bool(result['failed']))
