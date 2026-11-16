#!/usr/bin/env python3
"""Пересчитывает полный состав, каталоги и SHA256 файлов выпуска."""
from table_layout import responsive_tables
from pathlib import Path
import argparse,hashlib,html,json,re,subprocess,sys,urllib.parse
ROOT=Path(__file__).resolve().parents[1]
parser=argparse.ArgumentParser(description=__doc__);parser.add_argument('--write',action='store_true');args=parser.parse_args()
def plural(n,one,few,many):return one if n%10==1 and n%100!=11 else few if n%10 in [2,3,4] and n%100 not in [12,13,14] else many
def put(path,text):
 p=ROOT/path;p.parent.mkdir(parents=True,exist_ok=True)
 if p.suffix=='.md':
  text=re.sub(r'(?<=[0-9])(?=[А-Яа-яЁё])|(?<=[А-Яа-яЁё])(?=[0-9])',' ',text)
  text=re.sub(r'(?m)^(.*</(?:details|table)>[ \t]*)\n(?=[ \t]*\S)',r'\1\n\n',text)
 p.write_bytes((responsive_tables(text,p) if p.suffix=='.md' else text).encode('utf8'))

def typography(text):
 text=text.replace('внешнихключа','внешних ключа')
 text=text.replace('пятьSVG-схем','пять SVG-схем')
 text=re.sub(r'\b(при|через)(GET|POST)\b',r'\1 <code>\2</code>',text)
 text=re.sub(r'(?<=[А-Яа-яЁё])(GET|POST|JSON)\b',r' <code>\1</code>',text)
 text=text.replace('при `GET`','при <code>GET</code>').replace('через `POST`','через <code>POST</code>')
 text=re.sub(r'\bJSON(\d{3})\b',r'JSON \1',text)
 text=re.sub(r'·(?=\d)', '· ', text)
 return text

def portable_ui(value):
 if isinstance(value,dict):return {k:portable_ui(v) for k,v in value.items()}
 if isinstance(value,list):return [portable_ui(v) for v in value]
 if isinstance(value,str) and value.startswith(('http://','https://')):
  parts=urllib.parse.urlsplit(value)
  if parts.scheme in ['http','https'] and parts.hostname in ['127.0.0.1','localhost','::1']:
   return urllib.parse.urlunsplit(('', '', parts.path or '/', parts.query, parts.fragment))
 return value
def files():return sorted(set(subprocess.check_output(['git','-C',str(ROOT),'ls-files','--cached','--others','--exclude-standard'],text=True,encoding='utf8').splitlines()))
ui_catalog=portable_ui(json.loads((ROOT/'docs/UI_CATALOG.json').read_text(encoding='utf8')))
pages=ui_catalog['pages'];titles={}
for page in pages:titles.setdefault(urllib.parse.urlsplit(page['path']).path.lstrip('/'),page['title'])
screen_names={x['file']:x['title'] for x in json.loads((ROOT/'screenshots/CATALOG.json').read_text(encoding='utf8'))['screens']}
include_names={'config.php':'Внешняя конфигурация и подключение mysqli','portfolio.php':'Сессия, роли, принадлежность, CSRF и безопасный HTML','functions.php':'Заглушка отправки почты','web-search.php':'Заглушки внешнего поиска','request-logger.php':'Компонент истории запросов','wdsr-attribution.php':'Видимые сведения разработчика','header.php':'Шапка кабинета','footer.php':'Подвал кабинета','public-header.php':'Публичная шапка','public-menu.php':'Публичное меню','public-footer.php':'Публичный подвал','menu.php':'Общее меню','report-header.php':'Шапка отчёта','report-footer.php':'Подвал отчёта','admin-layout-start.php':'Навигация администратора','admin-layout-end.php':'Завершение панели администратора','demo-access.php':'Панель выбора кабинета','RobokassaHelper.php':'Наследуемый платёжный вспомогательный класс'}
tool_names={'catalog.py':'Полный состав, каталоги и контрольные суммы','build-diagrams.py':'Построение пяти SVG-схем','check-docs.py':'Проверка документации и состава','check-environment.php':'Проверка PHP и восстановленной базы','check-configuration.php':'Проверка внешней конфигурации','import-demo.py':'Импорт только в пустую базу','smoke.py':'HTTP-проверки ролей, сессии и прав'}
legacy={'register.php','search-init.php','process.php','process-payment.php','payment-process.php','payment-result.php','payment-choice.php','payment-guest.php','payment-success.php','payment-fail.php','maintenance-preview.php'}
def purpose(path):
 if path=='tools/table_layout.py':return 'Ширина столбцов и перенос идентификаторов в справочных таблицах.'
 if path.startswith('screenshots/local-runtime-20261116/'):
  return {'INDEX.md':'Каталог снимков локального интерфейса','manifest.json':'Страницы, роли, размеры и происхождение снимков','expected-pages.json':'Исходный перечень страниц и общих шаблонов'}.get(Path(path).name,'Снимок локального интерфейса: '+re.sub(r'\b[0-9a-f]{24,}\b','',Path(path).stem.replace('-',' ')).strip())

 additional={'.editorconfig': 'Единые кодировка, окончания строк и пробелы.', '.github/workflows/publication.yml': 'Проверка всей доступной истории и публикуемых файлов на секреты.', 'tools/check_publication.py': 'Проверка Gitleaks с подтверждением публичных хешей вместо исключения каталогов.', 'tools/security_public_values.json': 'Проверенные открытые отпечатки и идентификаторы; данные авторизации отсутствуют.'}
 if path in additional:return additional[path]
 p=Path(path);name=p.name
 if path in screen_names:return 'Снимок: '+screen_names[path]
 if path=='screenshots/CATALOG.json':return 'Роли, адреса, состояния и размеры снимков'
 if path.startswith('docs/assets/technology-logos/'):return 'Devicon: '+name+'; оригинал, лицензия или источник'
 if path.startswith('docs/assets/'):return 'Векторная обзорная схема: '+name
 if path.startswith('docs/'):
  known={'REPOSITORY_INVENTORY.json':'Полный машиночитаемый состав','CONTENT_HASHES.json':'Контрольные суммы остальных файлов','SCHEMA_CATALOG.json':'Машинный каталог таблиц и столбцов','UI_CATALOG.json':'Машинная карта интерфейса','FILE_CATALOG.md':'Назначение каждого файла','DIRECTORY_CATALOG.md':'Прямые и рекурсивные количества каталогов'}
  if name in known:return known[name]
  text=(ROOT/path).read_text(encoding='utf8');match=re.search(r'^# (.+)$',text,re.M);return match[1] if match else 'Документ '+name
 if path.startswith('database/'):return {'demo.sql':'Полный демонстрационный SQL','schema.sql':'Структура базы без записей','MANIFEST.json':'Контрольные суммы SQL и количества строк'}[name]
 if path.startswith('deploy/error-pages/'):return 'Русская страница ошибки '+p.stem
 if path.startswith('deploy/'):return {'router.php':'Защищённый локальный просмотр PHP','nginx.conf.example':'Пример Nginx с закрытыми путями','php-fpm.conf.example':'Пример отдельного пула PHP-FPM','private-config.php.example':'Шаблон внешней конфигурации без секретов'}[name]
 if path.startswith('tools/'):return tool_names[name]
 if path.startswith('.github/'):return 'Автоматические проверки исходников, документов и SQL-импорта'
 if path.startswith('web/'):
  rel=path[4:]
  if rel=='index.php':return 'Главная страница и поиск'
  if rel=='.htaccess':return 'Правила Apache для закрытых служебных путей'
  if rel in titles:return titles[rel]
  if rel in legacy:return 'Сохранённый обработчик завершённого потока;403'
  if rel=='admin/index.php':return 'Совместимый вход в административную панель'
  if rel=='api/check-progress.php':return 'JSON состояния доступного отчёта'
  if rel=='api/process-prompts.php':return 'Завершённый JSON-обработчик генерации'
  if rel.startswith('includes/robokassa/'):return 'Наследуемый платёжный компонент: '+p.stem
  if rel.startswith('includes/'):return include_names.get(name,'Общий компонент '+name)
  if rel.startswith('css/'):return 'Стили интерфейса: '+p.stem
  if rel.startswith('js/'):return 'Браузерный сценарий: '+p.stem
  if 'fontawesome' in rel:return 'Локальный компонент Font Awesome: '+name
  if rel.startswith('assets/vendor/'):return 'Локальная библиотека интерфейса или её лицензия'
  if rel=='assets/favicon.svg':return 'Фирменный знак приложения'
  return {'user-dashboard-reports.php':'Карточки отчётов клиента','user-dashboard-profile.php':'Поля профиля и окно удаления','user-dashboard-payments.php':'История оплат клиента','user-dashboard-logs.php':'История входов клиента','robots.txt':'Правила индексирования','sitemap.xml':'Карта публичных адресов'}[rel]
 return {'README.md':'Обзор и навигация','LICENSE':'WDSR Attribution License','NOTICE':'Сведения правообладателя','VERSION':'Версия выпуска','CHANGELOG.md':'История подтверждённых выпусков','SECURITY.md':'Безопасность','THIRD_PARTY_NOTICES.md':'Лицензии сторонних компонентов','.gitignore':'Исключение приватных и рабочих данных','.gitattributes':'Строки LF и бинарные ресурсы'}[path]
if not args.write:print(json.dumps({'files':len(files()),'mode':'dry-run'}));raise SystemExit(0)
put('docs/UI_CATALOG.json',json.dumps(ui_catalog,ensure_ascii=False,indent=2)+'\n')
for path in ['docs/FILE_CATALOG.md','docs/DIRECTORY_CATALOG.md','docs/REPOSITORY_INVENTORY.json','docs/CONTENT_HASHES.json','docs/assets/readme-structure.svg']:
 if not (ROOT/path).exists():put(path,'')
data=files();directories={'.'}
for name in data:directories.update(str(p).replace('\\','/') for p in Path(name).parents if str(p)!='.')
rows=[]
for directory in sorted(directories,key=lambda p:(p!='.',p)):
 prefix='' if directory=='.' else directory+'/'
 direct=sum(p.startswith(prefix) and '/' not in p[len(prefix):] for p in data)
 children=sum(p!=directory and str(Path(p).parent).replace('\\','/')==directory for p in directories)
 descendants=len(directories)-1 if directory=='.' else sum(p!=directory and p.startswith(prefix) for p in directories)
 rows.append({'path':directory,'direct_files':direct,'direct_directories':children,'recursive_files':sum(p.startswith(prefix) for p in data),'recursive_directories':descendants})
inventory={'release':'1.0.0','files_count':len(data),'directories_count_excluding_root':len(directories)-1,'files':[{'path':p,'purpose':purpose(p)} for p in data],'directories':rows}
put('docs/REPOSITORY_INVENTORY.json',json.dumps(inventory,ensure_ascii=False,indent=2)+'\n')
def table(headers,rows,widths=None):
    import html
    if len(headers)==2:
        widths=[330,670]
    elif len(headers)==3:
        widths=[250,250,500]
    else:
        widths=widths or [None]*len(headers)
    if headers in (['Файл','Назначение'],['Каталог','Назначение']):
        headers=['Путь','Назначение']
    cells=[]
    for label,width in zip(headers,widths):
        size=f' width="{width}"' if width else ''
        cells.append(f'<th{size} align="left">{html.escape(label)}</th>')
    lines=['<table width="100%"><thead><tr>'+''.join(cells)+'</tr></thead><tbody>']
    for row in rows:
        cells=[]
        for value in row:
            alignment='right' if value.strip().isdecimal() else 'left'
            cells.append(f'<td align="{alignment}" valign="top">{value}</td>')
        lines.append('<tr>'+''.join(cells)+'</tr>')
    lines.append('</tbody></table>')
    return '\n'.join(lines)+'\n'


roles={'guest':'Посетитель','client':'Клиент','client-other':'Клиент — другой профиль','admin':'Администратор'}
code=lambda s:'<code>'+html.escape(str(s))+'</code>'
ui=['# Карта интерфейса\n\nВерсия 1.0.0. Перечень включает публичные страницы, два клиентских профиля и администратора, вложенные вкладки, формы и колонки таблиц. Общие формы входа/выхода и повторяющиеся действия строк сгруппированы; значения паролей и полей записей здесь не публикуются.\n']
for page in pages:
 body=f'Роль: **{roles[page["role"]]}** · адрес `{page["path"]}`.\n\n'
 if page['tabs']:body+=table(['Вкладка','Идентификатор'],[[html.escape(t['title']),code(t['id'])] for t in page['tabs']])
 unique={}
 for form in page['forms']:
  signature=json.dumps(form,sort_keys=True,ensure_ascii=False);unique.setdefault(signature,{'form':form,'instances':0})['instances']+=1
 for i,item in enumerate(unique.values(),1):
  form=item['form'];count=item['instances'];body+=f'**Форма {i}: `{form["method"].upper()} {form["action"]}`**'+(f' · {count} '+plural(count,'повторение','повторения','повторений')+' в строках' if count>1 else '')+'\n\n'
  body+=table(['Поле или действие','Тип','Подпись / варианты'],[[code(f['name'] or 'button'),html.escape(f['type']),html.escape(f['label'])+(' · '+html.escape(', '.join(f['options'])) if f.get('options') else '')] for f in form['fields']])
 for i,t in enumerate(page['tables'],1):body+=f'**Таблица {i}:** '+', '.join('`'+h+'`' for h in t['headers'])+'.\n\n'
 ui.append('<details>\n<summary><strong>'+html.escape(page['title'])+' · '+roles[page['role']]+'</strong></summary>\n\n'+body+'\n</details>\n')
put('docs/UI_MAP.md','\n'.join(ui).rstrip()+'\n')
put('docs/FILE_CATALOG.md','# Полный каталог файлов\n\nВыпуск 1.0.0: '+str(len(data))+' '+plural(len(data),'файл','файла','файлов')+'.\n\n'+table(['Файл','Назначение'],[['<a href="../'+p+'"><code>'+p+'</code></a>',html.escape(purpose(p))] for p in data]))
put('docs/DIRECTORY_CATALOG.md','# Все каталоги\n\nВыпуск 1.0.0: '+str(len(directories)-1)+' '+plural(len(directories)-1,'каталог','каталога','каталогов')+' без корня. Прямые количества относятся к текущему каталогу, рекурсивные — ко всему поддереву.\n\n'+table(['Каталог','Файлов напрямую','Папок напрямую','Файлов рекурсивно','Папок рекурсивно'],[['<code>'+x['path']+'</code>',str(x['direct_files']),str(x['direct_directories']),str(x['recursive_files']),str(x['recursive_directories'])] for x in rows]))
readme=(ROOT/'README.md').read_text(encoding='utf8');summary='Состав выпуска **1.0.0**: **'+str(len(data))+' файлов** и **'+str(len(directories)-1)+' '+plural(len(directories)-1,'каталог','каталога','каталогов')+'** без корня. Полный список соответствует файлам поставки в ветке <code>main</code>.'
readme=re.sub(r'<!-- repository-counts:start -->.*?<!-- repository-counts:end -->','<!-- repository-counts:start -->\n'+summary+'\n<!-- repository-counts:end -->',readme,flags=re.S);put('README.md',readme)
for path in [ROOT/'README.md',*sorted((ROOT/'docs').glob('*.md'))]:
 put(path.relative_to(ROOT),typography(path.read_text(encoding='utf8')))
subprocess.run([sys.executable,str(ROOT/'tools/build-diagrams.py')],check=True)
text_suffix={'.md','.txt','.php','.py','.json','.sql','.xml','.svg','.yml','.yaml','.css','.js','.example'}
for path in data:
 p=ROOT/path
 if p.suffix in text_suffix or p.name in ['LICENSE','NOTICE','VERSION','.gitignore','.gitattributes']:p.write_bytes(p.read_bytes().replace(b'\r\n',b'\n'))
checksums={p:hashlib.sha256((ROOT/p).read_bytes()).hexdigest() for p in data if p!='docs/CONTENT_HASHES.json'}
put('docs/CONTENT_HASHES.json',json.dumps({'release':'1.0.0','algorithm':'SHA256','excludedSelf':'docs/CONTENT_HASHES.json','files':checksums},indent=2)+'\n')
print(json.dumps({'status':'ok','files':len(data),'directories':len(directories)-1}))
