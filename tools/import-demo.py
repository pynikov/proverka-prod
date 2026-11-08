#!/usr/bin/env python3
"""Импортирует демонстрационный SQL только в существующую пустую базу."""
from pathlib import Path
import argparse, hashlib, json, re, subprocess, sys

ROOT = Path(__file__).resolve().parents[1]
parser = argparse.ArgumentParser(description=__doc__)
parser.add_argument('--database', required=True, help='Имя новой пустой базы')
parser.add_argument('--defaults-file', required=True, type=Path, help='Внешний MySQL client config')
parser.add_argument('--mysql', default='mysql', help='Путь к MySQL CLI')
parser.add_argument('--apply', action='store_true', help='Выполнить импорт после проверки')
args = parser.parse_args()
if not re.fullmatch(r'[A-Za-z0-9_]{1,64}', args.database):
    sys.exit('Недопустимое имя базы.')
credentials = args.defaults_file.resolve()
if not credentials.is_file() or credentials.is_relative_to((ROOT / 'web').resolve()):
    sys.exit('Укажите существующий MySQL client config вне web/.')
manifest = json.loads((ROOT / 'database/MANIFEST.json').read_text(encoding='utf8'))
dump = ROOT / 'database/demo.sql'
if hashlib.sha256(dump.read_bytes()).hexdigest() != manifest['files']['demo.sql']['sha256']:
    sys.exit('SQL не совпадает с контрольной суммой поставки.')
command = [args.mysql, '--defaults-extra-file=' + str(credentials), '--batch', '--skip-column-names', '--raw', args.database]
def query(sql):
    result = subprocess.run(command, input=sql, capture_output=True, text=True)
    if result.returncode:
        raise RuntimeError('Не удалось выполнить запрос: проверьте MySQL, права и внешний client config.')
    return result.stdout.strip()
try:
    existing = query('SHOW TABLES;')
    if existing:
        sys.exit('Импорт запрещён: база содержит таблицы. Подготовьте новую пустую базу.')
    if not args.apply:
        print(json.dumps({'status': 'ready', 'mode': 'dry-run', 'tables': len(manifest['tables']), 'rows': sum(manifest['tables'].values())}, ensure_ascii=False))
        sys.exit(0)
    # Repeat immediately before DDL; no existing tables are dropped intentionally.
    if query('SHOW TABLES;'):
        sys.exit('Импорт запрещён: база больше не пуста.')
    # Keep the distributed dump intact; never execute its DROP statements.
    sql = re.sub(rb'(?m)^DROP TABLE IF EXISTS [^;\r\n]+;\r?\n', b'', dump.read_bytes())
    result = subprocess.run(command, input=sql, stdout=subprocess.DEVNULL, stderr=subprocess.PIPE)
    if result.returncode:
        sys.exit('Импорт прерван. Частично созданные таблицы не очищены; проверьте причину и подготовьте новую пустую базу.')
    actual = sorted(query('SHOW TABLES;').splitlines())
    if actual != sorted(manifest['tables']):
        sys.exit('Состав восстановленной базы не совпал с поставкой.')
    counts = {}
    for table in actual:
        if not re.fullmatch(r'[a-z_]+', table): raise RuntimeError('Недопустимое имя таблицы.')
        counts[table] = int(query('SELECT COUNT(*) FROM `' + table + '`;'))
    if counts != manifest['tables']:
        sys.exit('Количество восстановленных записей не совпало с поставкой.')
    print(json.dumps({'status': 'ok', 'tables': len(counts), 'rows': sum(counts.values())}, ensure_ascii=False))
except (RuntimeError, OSError) as error:
    sys.exit(str(error))
