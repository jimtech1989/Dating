#!/usr/bin/env node
/*
 * lint-php.mjs — parses every .php file in trustheart_app/ with glayzzle's
 * php-parser and reports syntax errors (kept in tools/package.json).
 */

import { readFileSync, readdirSync, statSync } from 'node:fs';
import { dirname, join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import parser from 'php-parser';

const __dirname = dirname(fileURLToPath(import.meta.url));
const root = resolve(__dirname, '..', 'trustheart_app');

const engine = new parser.Engine({
    parser: { php7: true, suppressErrors: false },
    ast: { withPositions: true },
});

let checked = 0;
const errors = [];

function walk(dir) {
    for (const entry of readdirSync(dir)) {
        const full = join(dir, entry);
        const st = statSync(full);
        if (st.isDirectory()) {
            if (['vendor', 'node_modules'].includes(entry)) continue;
            walk(full);
        } else if (entry.endsWith('.php')) {
            checked++;
            try {
                engine.parseCode(readFileSync(full, 'utf8'), full);
            } catch (e) {
                errors.push({ file: full, message: e.message });
            }
        }
    }
}

walk(root);

console.log(`Parsed ${checked} PHP files.`);
if (errors.length === 0) {
    console.log('✅ No syntax errors.');
} else {
    for (const e of errors) {
        console.error(`❌ ${e.file}\n   ${e.message}`);
    }
    process.exitCode = 1;
}
