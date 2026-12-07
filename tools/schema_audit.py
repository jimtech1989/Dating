#!/usr/bin/env python3
"""Schema completeness audit.

Cross-checks the database schema created by database/migrations/ against every
table + column the application actually uses:

  - Eloquent models       ($table, $fillable, casts() keys)
  - seeders               (updateOrCreate / updateOrInsert / insert / create keys,
                           DB::table('x') references)
  - factories             (definition() keys)

Reports (per table):
  MISSING TABLES   referenced in code, never created by a migration
  MISSING COLUMNS  used in code, never created by a migration
  DRIFTED KEYS     used by a seeder but not in the model's fillable and not
                   created by any migration (likely a seeder/schema mismatch)

Run: python3 tools/schema_audit.py
"""

import re
import sys
from pathlib import Path
from collections import defaultdict

ROOT = Path(__file__).resolve().parent.parent
APP = ROOT / 'trustheart_app'
MIGRATIONS = APP / 'database' / 'migrations'
MODELS = APP / 'app' / 'Models'
SEEDERS = APP / 'database' / 'seeders'
FACTORIES = APP / 'database' / 'factories'

# Blueprint column-creating macros: ->type('name', ...) or ->type('name')
COLUMN_MACRO = re.compile(
    r"\$table->(?!index|unique|foreign\b|primary|drop|rename|fullText|spatialIndex)"
    r"([A-Za-z]+)\(\s*(?:'([^']+)'|\"([^\"]+)\")?"
)
TIMESTAMP_COLS = {'timestamps': ['created_at', 'updated_at'],
                  'timestampsTz': ['created_at', 'updated_at'],
                  'softDeletes': ['deleted_at'],
                  'softDeletesTz': ['deleted_at'],
                  'rememberToken': ['remember_token']}
MORPH = re.compile(r"\$table->(?:morphs|nullableMorphs|uuidMorphs|nullableUuidMorphs)\(\s*'([^']+)'")
TABLE_CREATE = re.compile(r"Schema::create\(\s*'([^']+)'")
TABLE_ALTERT = re.compile(r"Schema::table\(\s*'([^']+)'")
DROPCOL = re.compile(r"->dropColumn\(\s*'([^']+)'")
RENAME = re.compile(r"->renameColumn\(\s*'([^']+)'(?:\s*,\s*'([^']+)')?")


def parse_migrations():
    tables = defaultdict(lambda: {'cols': set(), 'dropped': set()})
    for f in sorted(MIGRATIONS.glob('*.php')):
        src = f.read_text()
        # Analyse up() only — down() dropColumn() calls are not live schema.
        cut = re.search(r'\n\s*public function down\b', src)
        if cut:
            src = src[:cut.start()]
        for m in TABLE_CREATE.finditer(src):
            t = m.group(1)
            # body until matching ');' of Schema::create — approximate: next "\n        });" or end
            body = src[m.start():]
            end = body.find('\n        });')
            body = body[:end if end > 0 else len(body)]
            for c in COLUMN_MACRO.finditer(body):
                macro, n1, n2 = c.group(1), c.group(2), c.group(3)
                name = n1 or n2
                if macro in TIMESTAMP_COLS:
                    tables[t]['cols'].update(TIMESTAMP_COLS[macro])
                elif name:
                    tables[t]['cols'].add(name)
            for c in MORPH.finditer(body):
                tables[t]['cols'].add(c.group(1) + '_type')
                tables[t]['cols'].add(c.group(1) + '_id')
        for m in TABLE_ALTERT.finditer(src):
            t = m.group(1)
            body = src[m.start():]
            end = body.find('\n        });')
            body = body[:end if end > 0 else len(body)]
            for c in COLUMN_MACRO.finditer(body):
                macro, n1, n2 = c.group(1), c.group(2), c.group(3)
                name = n1 or n2
                if macro in TIMESTAMP_COLS:
                    tables[t]['cols'].update(TIMESTAMP_COLS[macro])
                elif name:
                    tables[t]['cols'].add(name)
            for c in MORPH.finditer(body):
                tables[t]['cols'].add(c.group(1) + '_type')
                tables[t]['cols'].add(c.group(1) + '_id')
            for c in DROPCOL.finditer(body):
                tables[t]['dropped'].add(c.group(1))
        # spatie permission tables (config-driven names)
        if "config('permission.table_names')" in src:
            for t in ('roles', 'permissions', 'model_has_roles',
                      'model_has_permissions', 'role_has_permissions'):
                tables[t]['cols'].add('id')
    for t, d in tables.items():
        d['cols'] -= d['dropped']
    return tables


def model_table(cls: str) -> str:
    # Laravel default: StudlyCase -> snake plural (approximation; good enough
    # for gap detection — irregulars added below).
    irregular = {'media': 'media', 'sheep': 'sheep'}
    snake = re.sub(r'(?<!^)(?=[A-Z])', '_', cls).lower()
    if snake in irregular:
        return irregular[snake]
    if snake.endswith('s'):
        return snake
    if snake.endswith(('ch', 'sh', 's', 'x', 'z')):
        return snake + 'es'
    if snake.endswith('y') and not snake.endswith(('ay', 'ey', 'oy', 'uy')):
        return snake[:-1] + 'ies'
    return snake + 's'


def parse_models():
    out = {}  # table -> {'cols': set, 'model': cls}
    for f in sorted(MODELS.glob('*.php')):
        src = f.read_text()
        m = re.search(r'class\s+(\w+)', src)
        if not m:
            continue
        cls = m.group(1)
        tm = re.search(r"protected\s+\$table\s*=\s*'([^']+)'", src)
        table = tm.group(1) if tm else model_table(cls)
        cols = set()
        fm = re.search(r'protected\s+\$fillable\s*=\s*\[(.*?)\];', src, re.S)
        if fm:
            cols.update(re.findall(r"'([^']+)'", fm.group(1)))
        # casts(): array method (Laravel 12 style) and $casts property
        for cm in re.finditer(r"'([a-z_]+)'\s*=>\s*'(?:array|json|boolean|integer|int|float|decimal|datetime|date|immutable_datetime|collection|hashed|encrypted)'", src):
            cols.add(cm.group(1))
        out.setdefault(table, {'cols': set(), 'models': set()})['cols'].update(cols)
        out[table]['models'].add(cls)
    return out


ARRAY_KEYS = re.compile(r"'([a-z_][a-z0-9_]*)'\s*=>")


def parse_seeders():
    tables = defaultdict(set)   # table -> cols
    refs = defaultdict(set)     # table -> file
    for f in sorted(SEEDERS.glob('*.php')):
        src = f.read_text()
        for m in re.finditer(r"DB::table\('([^']+)'\)", src):
            refs[m.group(1)].add(f.name)
        # Model::query()->updateOrCreate / ->create( assoc arrays
        for m in re.finditer(r"(?:updateOrCreate|updateOrInsert|firstOrCreate|firstOrNew|insert|create)\(\s*\[", src):
            # capture balanced brackets from the two arrays (crudely: next 2000 chars)
            seg = src[m.end() - 1:m.end() + 2000]
            depth = 0
            arrays = []
            cur = []
            for ch in seg:
                if ch == '[':
                    depth += 1
                    if depth == 1:
                        cur = []
                    elif depth >= 2:
                        cur.append(ch)  # keep nested-array brackets for stripping
                elif ch == ']':
                    if depth >= 2:
                        cur.append(ch)
                    if depth == 1:
                        arrays.append(''.join(cur))
                    depth -= 1
                    if depth == 0 and len(arrays) >= 2:
                        break
                elif depth >= 1:
                    cur.append(ch)
            keys = set()
            for a in arrays[:2]:
                # strip nested arrays (json sub-documents like ['branding' => [...]])
                prev = None
                while prev != a:
                    prev = a
                    a = re.sub(r'\[[^\[\]]*\]', '', a)
                keys.update(ARRAY_KEYS.findall(a))
            # guess table from the model name right before the call
            pre = src[max(0, m.start() - 220):m.start()]
            mm = re.findall(r'([A-Z]\w+)::query\(\)|([A-Z]\w+)::(?:create|insert|updateOrCreate)', pre)
            model = (mm[-1][0] or mm[-1][1]) if mm else None
            table = model_table(model) if model else None
            if model and table:
                tables[table] |= keys
                refs[table].add(f.name)
        # explicit Model::create([...]) etc. also covered above.
    return tables, refs


def parse_factories():
    out = defaultdict(set)
    if not FACTORIES.exists():
        return out
    for f in sorted(FACTORIES.glob('*.php')):
        src = f.read_text()
        tm = re.search(r"protected\s+\$model\s*=\s*\\\\?([\w\\\\]+)::class", src)
        cls = tm.group(1).split('\\')[-1] if tm else f.stem.replace('Factory', '')
        table = model_table(cls)
        dm = re.search(r'public function definition\(\)[^{]*\{(.*?)\n    \}', src, re.S)
        if dm:
            out[table] |= set(ARRAY_KEYS.findall(dm.group(1)))
    return out


def main():
    mig = parse_migrations()
    models = parse_models()
    seed_cols, seed_refs = parse_seeders()
    fact = parse_factories()

    created = set(mig.keys())
    print(f"migrations create {len(created)} tables\n")

    # --- missing tables ---
    used_by = defaultdict(set)
    for t, d in models.items():
        for mo in d['models']:
            used_by[t].add(f"model:{mo}")
    for t, files in seed_refs.items():
        for fo in files:
            used_by[t].add(f"seeder:{fo}")
    for t in fact:
        used_by[t].add('factory')

    missing_tables = {t: used_by[t] for t in used_by if t not in created}
    print('=== MISSING TABLES (used in code, never created) ===')
    for t in sorted(missing_tables):
        print(f"  {t:32s} {sorted(missing_tables[t])}")
    if not missing_tables:
        print('  (none)')
    print()

    # --- missing columns ---
    print('=== MISSING COLUMNS (used in code, never created) ===')
    any_missing = False
    for t in sorted(set(models) | set(seed_cols) | set(fact)):
        have = mig.get(t, {}).get('cols', set())
        if t not in created:
            continue  # reported above
        want = set()
        srcs = defaultdict(set)
        for c in models.get(t, {}).get('cols', set()):
            want.add(c); srcs[c].add('model')
        for c in seed_cols.get(t, set()):
            want.add(c); srcs[c].add('seeder')
        for c in fact.get(t, set()):
            want.add(c); srcs[c].add('factory')
        missing = sorted(want - have - {'id'})
        if missing:
            any_missing = True
            print(f"  {t}:")
            for c in missing:
                print(f"    - {c:32s} ({','.join(sorted(srcs[c]))})")
    if not any_missing:
        print('  (none)')
    print()

    # --- seeder keys outside model fillable (drift detector) ---
    print('=== SEEDER/SCHEMA DRIFT (seeder keys with no model fillable + no migration col) ===')
    drift = False
    for t in sorted(seed_cols):
        fill = models.get(t, {}).get('cols', set())
        have = mig.get(t, {}).get('cols', set())
        odd = sorted(c for c in seed_cols[t] if c not in fill and c not in have and c != 'id')
        if odd:
            drift = True
            print(f"  {t}: {odd}")
    if not drift:
        print('  (none)')


if __name__ == '__main__':
    main()
