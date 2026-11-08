#!/usr/bin/env python3
"""Формирует SVG-схемы Проверки контрагентов из реестра файлов и схемы данных."""
from pathlib import Path
import json,html,xml.etree.ElementTree as ET,copy,re
ROOT=Path(__file__).resolve().parents[1];ASSETS=ROOT/'docs/assets'
DARK='#073365';BLUE='#0B6C8C';TEAL='#087B83';PALE='#F4F8FC';WHITE='#FFFFFF';MUTED='#456277'
class Canvas:
 def __init__(self,title,subtitle,height=700,width=1200):
  self.width=width;self.height=height;self.parts=[f'<svg xmlns="http://www.w3.org/2000/svg" width="{width}" height="{height}" viewBox="0 0 {width} {height}" role="img" aria-labelledby="title desc">',f'<title id="title">{html.escape(title)}</title><desc id="desc">{html.escape(subtitle)}</desc>',f'<rect width="{width}" height="{height}" rx="20" fill="{PALE}"/>','<defs><marker id="arrow" markerWidth="8" markerHeight="8" refX="7" refY="4" orient="auto"><path d="M0 0 L8 4 L0 8Z" fill="'+TEAL+'"/></marker></defs>',f'<g font-family="Segoe UI,Arial,sans-serif" fill="{DARK}">'];self.text(36,48,title,30,True);self.text(36,80,subtitle,17,color=MUTED)
 def text(self,x,y,text,size=18,bold=False,color=DARK,anchor='start'):
  self.parts.append(f'<text x="{x}" y="{y}" fill="{color}" font-size="{size}" font-weight="{700 if bold else 400}" text-anchor="{anchor}">{html.escape(str(text))}</text>')
 def box(self,x,y,w,h,title,lines=(),accent=False):
  self.parts.append(f'<rect x="{x}" y="{y}" width="{w}" height="{h}" rx="12" fill="{WHITE}" stroke="{TEAL if accent else BLUE}" stroke-width="2"/>');self.text(x+18,y+33,title,20,True)
  for i,line in enumerate(lines):self.text(x+18,y+63+26*i,line,17,color=MUTED)
 def arrow(self,x1,y1,x2,y2,label='',dashed=False,via=()):
  points=[(x1,y1),*via,(x2,y2)];p='M'+' L'.join(f'{x},{y}' for x,y in points);dash=' stroke-dasharray="7 5"' if dashed else '';self.parts.append(f'<path d="{p}" fill="none" stroke="{TEAL}" stroke-width="2"{dash} marker-end="url(#arrow)"/>')
  if label:self.text((x1+x2)/2,(y1+y2)/2-10,label,15,color=TEAL,anchor='middle')
 def save(self,name):ASSETS.mkdir(parents=True,exist_ok=True);(ASSETS/name).write_text(''.join(self.parts)+'</g></svg>\n',encoding='utf8',newline='\n')
def plural(n,one,few,many):
 return one if n%10==1 and n%100!=11 else few if n%10 in [2,3,4] and n%100 not in [12,13,14] else many
def logo(c,name,x,y,size=46):
 ET.register_namespace('','http://www.w3.org/2000/svg')
 node=ET.parse(ASSETS/'technology-logos'/name).getroot();prefix=Path(name).stem+'-'
 ids={e.attrib['id']:prefix+e.attrib['id'] for e in node.iter() if 'id' in e.attrib}
 for e in node.iter():
  for key,value in list(e.attrib.items()):
   if key=='id':e.set(key,ids[value])
   else:
    for old,new in ids.items():value=value.replace('url(#'+old+')','url(#'+new+')')
    e.set(key,value)
 node.set('x',str(x));node.set('y',str(y));node.set('width',str(size));node.set('height',str(size));c.parts.append(ET.tostring(node,encoding='unicode'))
def platform():
 c=Canvas('Архитектура Проверки контрагентов','Роли, рабочие разделы и демонстрационные сведения',790)
 for x,title,lines in [(40,'Посетитель',['Поиск и публичные примеры','Описание и порядок работы']),(440,'Клиент',['Свои отчёты и история','Профиль и обращения']),(840,'Администратор',['Реестры и содержание','Настройки и журналы'])]:c.box(x,120,320,126,title,lines);c.arrow(x+160,246,x+160,320)
 c.box(40,320,1120,116,'Приложение PHP',['Сессия и роль • принадлежность отчёта • формы • безопасное представление HTML'],True);logo(c,'php.svg',1070,336)
 c.arrow(340,436,340,525,'SELECT');c.arrow(890,436,890,525,'Настройки и сессия')
 c.box(40,525,600,142,'MySQL8.0',['17таблиц •165столбцов •271запись','Отчёты, пользователи, обращения и настройки']);logo(c,'mysql.svg',557,540)
 c.box(720,525,440,142,'Внешняя приватная папка',['Параметры подключения','Каталог рабочих сессий'])
 c.text(40,735,'В браузере: HTML, CSS, JavaScript, Bootstrap, графики Chart.js и иконки Font Awesome.',17,color=MUTED);c.save('readme-platform-architecture.svg')
def server():
 c=Canvas('Серверная часть Проверки контрагентов','HTTPS, обработчик PHP, чтение базы и внешние настройки',840)
 c.box(40,130,280,125,'Браузер',['Страницы и формы','Сессионная cookie']);c.arrow(320,192,440,192,'HTTPS')
 c.box(440,130,320,125,'Nginx1.30',['Корень сайта: web/','Закрытые служебные пути']);logo(c,'nginx.svg',685,142);c.arrow(760,192,880,192,'FastCGI')
 c.box(880,130,280,125,'PHP-FPM8.3',['Сессия и роль','Обработчик страницы']);logo(c,'php.svg',1085,142)
 c.arrow(1020,255,1020,350);c.box(880,350,280,125,'Приложение',['Подготовленные запросы','HTML или JSON'])
 c.arrow(880,410,760,410,'SELECT');c.box(440,350,320,125,'MySQL8.0',['Демонстрационная база','17 таблиц и 4 FOREIGN KEY']);logo(c,'mysql.svg',685,362)
 c.arrow(1020,475,1020,585);c.box(880,585,280,130,'Вне web/',['Внешняя конфигурация','Приватные сессии'])
 c.arrow(460,255,440,650,via=[(400,290),(400,650)]);c.text(389,580,'Ошибка',15,color=TEAL,anchor='end');c.box(440,585,320,130,'Русские страницы ошибок',['Статические400–503','Ответы PHP сохраняются'])
 c.box(40,350,280,190,'Установка',['SQL → пустая база','Оператор запускает CLI','Расписания не требуются'])
 c.text(40,790,'Встроенный PHP-сервер: локальный просмотр. Внешние отправки не используются.',17,color=MUTED);c.save('readme-server-architecture.svg')
def tree():
 p=ROOT/'docs/REPOSITORY_INVENTORY.json'
 if not p.exists():return
 inv=json.loads(p.read_text(encoding='utf8'));dirs={x['path']:x for x in inv['directories']};c=Canvas('Структура Проверки контрагентов',f"{inv['files_count']} {plural(inv['files_count'],'файл','файла','файлов')} • {inv['directories_count_excluding_root']} {plural(inv['directories_count_excluding_root'],'каталог','каталога','каталогов')} без корня • выпуск1.0.0",800)
 for i,(name,title) in enumerate([('web','Полный код приложения'),('database','Схема и демонстрационный SQL'),('docs','Руководства и каталоги'),('screenshots','Реальные экраны приложения'),('deploy','Примеры развёртывания'),('tools','Проверки и сопровождение')]):
  x=40+(i%3)*390;y=130+(i//3)*210;item=dirs[name];c.box(x,y,340,150,name+'/',[title,str(item['recursive_files'])+' '+plural(item['recursive_files'],'файл','файла','файлов')+' в поддереве'])
 c.box(40,580,1120,130,'Корневые документы и автоматические проверки',['README, версия, лицензия и уведомления • .github/workflows/checks.yml','Полный состав: docs/FILE_CATALOG.md и docs/DIRECTORY_CATALOG.md'])
 c.text(40,760,'Вложения, внешние конфиги, сессии и рабочие резервные копии не входят в Git.',17,color=MUTED);c.save('readme-structure.svg')
def er():
 c=Canvas('База данных Проверки контрагентов','17таблиц •165столбцов •4физических внешних ключа',1250);logo(c,'mysql.svg',1090,18,58)
 items=[('users',['id · email · role','Учётные записи']),('reports',['report_id · user_id','Пять разделов отчёта']),('payment_transactions',['invoice_id · report_id','История расчётов']),('tickets',['id · user_id · status','Обращения']),('auth_logs',['user_id · login_time','История входов']),('request_logs',['user_id · requested_url','История запросов']),('admin_notes',['admin_id · note_text','Заметки администратора']),('ticket_replies',['ticket_id · user_id','Сообщения обращения']),('prompts',['id · prompt_1…prompt_5','Шаблоны анализа']),('pages',['slug · content · status','Страницы']),('ad_blocks',['block_number · ad_code','Информационные блоки']),('file_snapshots',['file_path · file_hash','Метаданные снимков']),('maintenance_settings',['title · message','Обслуживание']),('meta_settings',['page_name · meta_title','Метаданные главной']),('payment_settings',['report_price · is_active','Параметры расчётов']),('smtp_settings',['smtp_host · from_name','Параметры почты']),('user_activity',['user_id · last_activity','Структура активности'])]
 for i,(name,lines) in enumerate(items):c.box(30+(i%4)*295,150+(i//4)*220,255,118,name,lines)
 c.arrow(157,268,157,370);c.arrow(157,268,452,370,via=[(157,320),(452,320)])
 c.arrow(157,150,1042,150,via=[(157,118),(1042,118)]);c.arrow(1042,268,1042,370)
 c.arrow(285,209,325,209,dashed=True);c.arrow(580,209,620,209,dashed=True)
 c.text(345,1085,'Сплошная: FOREIGN KEY в SQL',18,True,color=TEAL);c.text(345,1120,'Пунктир: логическая связь приложения',18,color=TEAL);c.text(345,1155,'Направление: родительская → дочерняя',17,color=MUTED)
 c.text(40,1210,'Все165столбцов и ограничения: docs/DATABASE.md',17,color=MUTED);c.save('readme-er.svg')
def technologies():
 c=Canvas('Технологии Проверки контрагентов','Основные технологии приложения и разработки • локальные логотипы Devicon',500)
 values=[('php.svg','PHP'),('mysql.svg','MySQL'),('nginx.svg','Nginx'),('javascript.svg','JavaScript'),('bootstrap.svg','Bootstrap'),('html5.svg','HTML5'),('css3.svg','CSS3'),('linux.svg','Linux'),('git.svg','Git'),('github.svg','GitHub')]
 for i,(file,title) in enumerate(values):
  x=40+(i%5)*235;y=130+(i//5)*155;c.parts.append(f'<rect x="{x}" y="{y}" width="180" height="130" rx="12" fill="white" stroke="{BLUE}"/>');logo(c,file,x+57,y+14,66);c.text(x+90,y+108,title,18,True,anchor='middle')
 c.text(40,470,'Devicon · MIT · редакция54cfe13ac10eaa1ef817a343ab0a9437eb3c2e08 · источники локальные.',15,color=MUTED);c.save('readme-technologies.svg')
if __name__=='__main__':
 platform();server();tree();er();technologies()
 for p in ASSETS.glob('readme-*.svg'):
  s=p.read_text(encoding='utf8');s=re.sub(r'(?<=[0-9])(?=[А-Яа-яЁё])|(?<=[А-Яа-яЁё])(?=[0-9])',' ',s);s=re.sub(r'(<text\b[^>]*>)(.*?)(</text>)',lambda m:m[1]+re.sub(r'([,:•])(?=\S)',r'\1 ',m[2])+m[3],s);s=s.replace('MySQL8','MySQL 8').replace('PHP-FPM8','PHP-FPM 8').replace('Nginx1','Nginx 1');p.write_text(s,encoding='utf8',newline='\n')
