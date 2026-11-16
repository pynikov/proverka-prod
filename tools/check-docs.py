#!/usr/bin/env python3
"""Проверяет ссылки, состав, SVG, снимки и контрольные суммы документации."""
from pathlib import Path
from html.parser import HTMLParser
import hashlib,json,re,subprocess,urllib.parse,xml.etree.ElementTree as ET
ROOT=Path(__file__).resolve().parents[1];checks=0
def check(value,message):
 global checks
 if not value:raise AssertionError(message)
 checks+=1
class Links(HTMLParser):
 def __init__(self):super().__init__();self.refs=[];self.ids=[];self.tables=[];self.images=[]
 def handle_starttag(self,tag,attrs):
  a=dict(attrs)
  if 'href' in a:self.refs.append(a['href'])
  if 'src' in a:self.refs.append(a['src'])
  if tag=='a':
   if a.get('id') or a.get('name'):self.ids.append(a.get('id') or a.get('name'))
  if tag=='table':self.tables.append(a.get('width'))
  if tag=='img':self.images.append(a)
readme=(ROOT/'README.md').read_text(encoding='utf8');parser=Links();parser.feed(readme)
check(len(re.findall(r'^## ',readme,re.M))==14,'README должен содержать 14 основных разделов')
keys=['overview', 'demo', 'install', 'screens', 'architecture', 'structure', 'public', 'accounts', 'admin', 'components', 'stack', 'data', 'history', 'docs']
for key in keys:check(parser.ids.count(key)==1,'Якорь:'+key)
menu=readme.split('### Разделы',1)[1].split('</table>',1)[0];check(menu.count('<td ')==14,'Меню должно содержать 14 ячеек')
check(all(w=='100%' for w in parser.tables),'Ширина таблиц README')
check(readme.count('<details>')==readme.count('</details>'),'Парность details')
check(len([i for i in parser.images if not i.get('src','').startswith(('docs/assets/wdsr/','docs/assets/menu/'))])==10,'Логотип,4экрана и5схем')
for image in parser.images:check(bool(image.get('alt')),'Altизображения')
for path in [ROOT/'README.md',*sorted((ROOT/'docs').glob('*.md'))]:
 text=path.read_text(encoding='utf8');p=Links();p.feed(text);refs=p.refs+re.findall(r'(?<!!)\[[^\]]+\]\(([^)]+)\)',text)
 for ref in refs:
  parts=urllib.parse.urlsplit(ref)
  if parts.scheme or ref.startswith('//'):continue
  if not parts.path:
   check(parts.fragment in parser.ids if path.name=='README.md' else True,'Якорь:'+ref);continue
  target=(path.parent/urllib.parse.unquote(parts.path)).resolve()
  check(target.is_relative_to(ROOT) and target.exists(),str(path.relative_to(ROOT))+':'+ref)
 for match in re.finditer(r'<table\b([^>]*)>',text):check('width="100%"' in match[1],'Ширина таблицы:'+path.name)
inventory=json.loads((ROOT/'docs/REPOSITORY_INVENTORY.json').read_text(encoding='utf8'))
actual=sorted(set(subprocess.check_output(['git','-C',str(ROOT),'ls-files','--cached','--others','--exclude-standard'],text=True,encoding='utf8').splitlines()))
check(actual==[x['path'] for x in inventory['files']],'Полный состав файлов')
check(len(actual)==inventory['files_count'],'Количество файлов')
check(len(inventory['directories'])==inventory['directories_count_excluding_root']+1,'Каталоги и корень')
for row in inventory['directories']:
 prefix='' if row['path']=='.' else row['path']+'/'
 check(row['direct_files']==sum(p.startswith(prefix) and '/' not in p[len(prefix):] for p in actual),'Прямые файлы:'+row['path'])
 check(row['recursive_files']==sum(p.startswith(prefix) for p in actual),'Рекурсивные файлы:'+row['path'])
hashes=json.loads((ROOT/'docs/CONTENT_HASHES.json').read_text(encoding='utf8'))['files']
check(set(hashes)==set(actual)-{'docs/CONTENT_HASHES.json'},'Полнота контрольных сумм')
for path,digest in hashes.items():check(hashlib.sha256((ROOT/path).read_bytes()).hexdigest()==digest,'SHA256:'+path)
schema=json.loads((ROOT/'docs/SCHEMA_CATALOG.json').read_text(encoding='utf8'))['tables'];db=json.loads((ROOT/'database/MANIFEST.json').read_text(encoding='utf8'))
check(len(schema)==17 and sum(len(t['columns']) for t in schema.values())==165,'Схема17/165')
check(sum(t['rows'] for t in schema.values())==271,'Количество демонстрационных строк')
for path,item in db['files'].items():check(hashlib.sha256((ROOT/'database'/path).read_bytes()).hexdigest()==item['sha256'],'SQL:'+path)
check(not re.search(r'CREATE\s+(?:ALGORITHM.*?=.*?)?VIEW\b',(ROOT/'database/schema.sql').read_text(),re.I),'В этой поставке17BASE TABLE,представлений нет')
catalog=json.loads((ROOT/'screenshots/CATALOG.json').read_text(encoding='utf8'))['screens']
check(len(catalog)==79,'Полнота79снимков')
for image in catalog:check((ROOT/image['file']).is_file() and (ROOT/image['file']).read_bytes().startswith(b'\x89PNG\r\n\x1a\n'),'PNG:'+image['file'])
for path in sorted((ROOT/'docs/assets').glob('readme-*.svg')):
 svg=ET.parse(path).getroot();check(bool(svg.get('viewBox')),'SVG viewBox:'+path.name)
 check('http://' not in path.read_text(encoding='utf8').replace('http://www.w3.org/2000/svg','').replace('http://www.w3.org/1999/xlink',''),'Внешние SVGресурсы:'+path.name)
check(len(list((ROOT/'docs/assets').glob('readme-*.svg')))==5,'Пять обзорных SVG')
for path in actual:
 p=ROOT/path
 if p.suffix in {'.md','.txt','.php','.py','.json','.sql','.xml','.svg','.yml','.yaml','.css','.js','.example'}:check(b'\r\n' not in p.read_bytes(),'Окончания строк LF:'+path)
 check(not path.startswith(('private/','runtime/','web/uploads/','web/blog_uploads/')),'Приватные файлы:'+path)
print(json.dumps({'status':'ok','checks':checks,'files':len(actual),'screens':len(catalog),'tables':17,'columns':165},ensure_ascii=False))
