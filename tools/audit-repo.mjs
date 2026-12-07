#!/usr/bin/env node
/*
 * audit-repo.mjs — deterministic repository audit (CI check + local).
 * Verifies: FEATURES.md integrity, generator sync, admin menu routes,
 * route→controller→view chains, factory/HasFactory wiring, composer deps.
 * Exit 0 = pass; exit 1 = failures printed. No external dependencies.
 */

import { readdirSync, readFileSync, statSync, existsSync } from 'node:fs';
import { join, dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import { execFileSync } from 'node:child_process';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const app = join(root, 'trustheart_app');
const fails = [];
const ok = (label, detail = '') => console.log(`✅ ${label}${detail ? ' — ' + detail : ''}`);
const fail = (label, detail) => { fails.push(`${label}: ${detail}`); console.log(`❌ ${label} — ${detail}`); };

const walk = (dir, ext = '.php', out = []) => {
    for (const entry of readdirSync(dir)) {
        const p = join(dir, entry);
        if (statSync(p).isDirectory()) walk(p, ext, out);
        else if (p.endsWith(ext)) out.push(p);
    }
    return out;
};

// --- 1. FEATURES.md integrity -----------------------------------------------
const features = readFileSync(join(root, 'FEATURES.md'), 'utf8');
const items = (features.match(/^- \[ \] /gm) || []).length;
const ids = [...features.matchAll(/\*\*(F-[A-Z0-9-]+-\d+)\*\*/g)].map((m) => m[1]);
const dupes = ids.length - new Set(ids).size;
if (dupes > 0) fail('FEATURES.md duplicate IDs', String(dupes));
else ok('FEATURES.md IDs unique', `${ids.length} IDs / ${items} items`);
if (ids.length !== items) fail('FEATURES.md ID coverage', `${ids.length} IDs for ${items} items`);
else ok('FEATURES.md ID coverage', 'every item has an ID');

// --- 2. Generator sync -------------------------------------------------------
try {
    execFileSync('node', [join(root, 'tools', 'generate-features.mjs')], { stdio: 'pipe' });
    const diff = execFileSync('git', ['diff', '--exit-code', 'FEATURES.md'], { cwd: root, stdio: 'pipe' });
    ok('FEATURES.md in sync with generator');
} catch {
    fail('FEATURES.md generator sync', 'run `node tools/generate-features.mjs` and commit FEATURES.md');
}

// --- 3. Route names ----------------------------------------------------------
const routesSrc = readFileSync(join(app, 'routes', 'web.php'), 'utf8');
const rawNames = [...routesSrc.matchAll(/->name\('([^']+)'\)/g)].map((m) => m[1]);
const prefixes = rawNames.filter((n) => n.endsWith('.'));
const leaves = rawNames.filter((n) => !n.endsWith('.'));
const routeNames = new Set([...leaves, ...prefixes.flatMap((p) => leaves.map((l) => p + l))]);
ok('routes parsed', `${leaves.length} named routes`);

// --- 4. Admin menu chain -----------------------------------------------------
const layout = readFileSync(join(app, 'resources', 'views', 'admin', 'layout.blade.php'), 'utf8');
const menuRoutes = [...new Set([...layout.matchAll(/route\('([^']+)'/g)].map((m) => m[1]))];
const missingMenu = menuRoutes.filter((r) => r !== 'logout' && !routeNames.has(r));
if (missingMenu.length) fail('admin menu routes', missingMenu.join(', '));
else ok('admin menu routes resolve', `${menuRoutes.length} routes`);

// --- 5. Controller methods + views ------------------------------------------
const aliasToFqcn = {};
for (const m of routesSrc.matchAll(/use ([\w\\]+)(?: as (\w+))?;/g)) {
    aliasToFqcn[m[2] || m[1].split('\\').pop()] = m[1];
}
for (const m of routesSrc.matchAll(/\[(\w+)::class, '(\w+)'\]/g)) {
    const fqcn = aliasToFqcn[m[1]];
    if (!fqcn) { fail('route alias', m[1]); continue; }
    const path = join(app, fqcn.replace(/^App\\/, 'app/').replace(/\\/g, '/') + '.php');
    if (!existsSync(path)) fail('controller missing', fqcn);
    else if (!readFileSync(path, 'utf8').includes(`function ${m[2]}(`)) fail('controller method', `${fqcn}::${m[2]}`);
}
ok('route→controller→method chain');

for (const ctrl of walk(join(app, 'app', 'Http', 'Controllers'))) {
    for (const m of readFileSync(ctrl, 'utf8').matchAll(/view\('([^']+)'/g)) {
        const name = m[1];
        if (name.endsWith('.') || name.endsWith('-')) continue; // dynamic prefixes
        const p = join(app, 'resources', 'views', ...name.split('.')) + '.blade.php';
        if (!existsSync(p)) fail('view missing', name);
    }
}
ok('controller→view chain');

// --- 6. Factories + HasFactory ----------------------------------------------
const factoryDir = join(app, 'database', 'factories');
const factories = new Set(readdirSync(factoryDir).map((f) => f.replace('.php', '')));
const phpFiles = [...walk(join(app, 'database', 'seeders')), ...walk(join(app, 'tests'))];
for (const f of phpFiles) {
    const src = readFileSync(f, 'utf8');
    for (const m of src.matchAll(/(\w+)::factory\(\)/g)) {
        if (!factories.has(`${m[1]}Factory`)) fail('factory missing', `${m[1]}Factory (used in ${f.split('/').pop()})`);
    }
}
ok('factory references', `${factories.size} factories`);

for (const f of [...walk(join(app, 'database', 'factories')), ...walk(join(app, 'tests'))]) {
    const src = readFileSync(f, 'utf8');
    for (const m of src.matchAll(/(\w+)::factory\(\)/g)) {
        const modelPath = join(app, 'app', 'Models', `${m[1]}.php`);
        if (existsSync(modelPath) && !readFileSync(modelPath, 'utf8').includes('HasFactory')) {
            fail('HasFactory missing', `${m[1]} (used by ${f.split('/').pop()})`);
        }
    }
}
ok('HasFactory wiring');

// --- 7. Composer dependencies ------------------------------------------------
const composer = JSON.parse(readFileSync(join(app, 'composer.json'), 'utf8'));
const required = ['laravel/framework', 'livewire/livewire', 'laravel/reverb', 'laravel/sanctum',
    'spatie/laravel-permission', 'spatie/laravel-medialibrary', 'guzzlehttp/guzzle',
    'predis/predis', 'maxmind-db/reader', 'pestphp/pest'];
for (const dep of required) {
    if (!(dep in composer.require) && !(dep in (composer['require-dev'] || {}))) fail('composer dep missing', dep);
}
ok('composer dependencies', `${Object.keys(composer.require).length} require + ${Object.keys(composer['require-dev'] || {}).length} dev`);

// --- Result ------------------------------------------------------------------
console.log('');
if (fails.length) {
    console.log(`AUDIT FAILED — ${fails.length} problem(s)`);
    process.exit(1);
}
console.log('AUDIT PASSED ✅');
