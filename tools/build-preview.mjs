#!/usr/bin/env node
/*
 * build-preview.mjs — renders a static preview of the LoveConnect homepage
 * from the Blade sources (layout + home) so the design can be viewed without
 * a PHP runtime. The Blade constructs used in these two templates are
 * deliberately simple: @extends/@section/@yield, @php blocks, one @foreach,
 * @csrf/@auth/@else/@endauth and {{ ... }} echoes.
 */

import { readFileSync, writeFileSync, mkdirSync, copyFileSync, existsSync, readdirSync } from 'node:fs';
import { dirname, join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = dirname(fileURLToPath(import.meta.url));
const root = resolve(__dirname, '..');
const views = join(root, 'trustheart_app', 'resources', 'views');
const outDir = join(root, 'preview');

mkdirSync(join(outDir, 'images'), { recursive: true });
mkdirSync(join(outDir, 'css'), { recursive: true });
mkdirSync(join(outDir, 'js'), { recursive: true });

// Showcase members (mirrors the @php block in home.blade.php)
const showcase = [
    { name: 'Mary254, 28', city: 'Nairobi', img: 'member-mary.jpg' },
    { name: 'BrianJ, 32', city: 'Nairobi', img: 'member-brian.jpg' },
    { name: 'Grace K, 29', city: 'Mombasa', img: 'member-grace.jpg' },
    { name: 'DavidK, 34', city: 'Kisumu', img: 'member-david.jpg' },
    { name: 'Faith M, 31', city: 'Nakuru', img: 'member-faith.jpg' },
    { name: 'JamesK, 30', city: 'Eldoret', img: 'member-james.jpg' },
];

function renderBlade(src, ctx = {}) {
    let out = src;

    // @php ... @endphp blocks are removed (data is provided by this builder).
    out = out.replace(/@php[\s\S]*?@endphp/g, '');

    // @foreach ($showcase as $member) ... @endforeach
    out = out.replace(/@foreach\s*\(\s*\$showcase\s+as\s+\$(\w+)\s*\)([\s\S]*?)@endforeach/g, (_, itemName, body) =>
        showcase.map((item) => {
            let chunk = body;
            // {{ $member['key'] }} → literal value
            chunk = chunk.replace(new RegExp(`\\{\\{\\s*\\$${itemName}\\['(\\w+)'\\]\\s*\\}\\}`, 'g'), (m, key) => item[key] ?? '');
            // bare $member['key'] inside larger expressions (e.g. asset())
            chunk = chunk.replace(new RegExp(`\\$${itemName}\\['(\\w+)'\\]`, 'g'), (m, key) => item[key] ?? '');
            return chunk.trim();
        }).join('\n')
    );

    // Echoes with preview defaults
    out = out.replace(/\{\{\s*csrf_token\(\)\s*\}\}/g, 'preview-csrf');
    out = out.replace(/\{\{\s*str_replace\([^}]*\)\s*\}\}/g, 'en');
    out = out.replace(/\{\{\s*asset\('([^']+)'\)\s*\}\}/g, '$1');
    // {{ __('...') }} → literal English text for the static preview
    out = out.replace(/\{\{\s*__\('((?:[^'\\]|\\.)*)'\)\s*\}\}/g, (m, s) => s.replace(/\\'/g, "'"));
    out = out.replace(/\{\{\s*route\('home'\)\s*\}\}/g, '/');
    out = out.replace(/\{\{\s*route\('(\w[\w.-]*)'\)\s*\}\}/g, '#$1');
    out = out.replace(/\{\{\s*config\('app\.name',\s*'([^']+)'\)\s*\}\}/g, '$1');
    out = out.replace(/\{\{\s*config\('app\.name'\)\s*\}\}/g, 'LoveConnect');
    out = out.replace(/\{\{[^}]*\}\}/g, '');

    // Blade directives
    out = out.replace(/@csrf/g, '<input type="hidden" name="_token" value="preview-csrf">');
    // @include('partials.seo-meta') → static SEO block for the preview
    out = out.replace(/@include\('partials\.seo-meta'[^)]*\)/g, [
        '<link rel="canonical" href="./">',
        '<link rel="alternate" hreflang="en" href="./">',
        '<link rel="alternate" hreflang="sw" href="./">',
        '<link rel="alternate" hreflang="x-default" href="./">',
        '<meta name="twitter:card" content="summary_large_image">',
    ].join('\n'));
    out = out.replace(/@auth[\s\S]*?@else([\s\S]*?)@endauth/g, '$1');
    out = out.replace(/@yield\('(?:title|meta_description|og_title)',\s*'((?:[^'\\]|\\.)*)'\)/g, (m, d) => d.replace(/\\'/g, "'"));
    out = out.replace(/@yield\('content'\)/g, () => ctx.content ?? '');
    out = out.replace(/@stack\('scripts'\)/g, '');
    out = out.replace(/@section\('(?:title|meta_description|og_title)',\s*'([^']*)'\)/g, '');
    out = out.replace(/@section\('content'\)/g, '');
    out = out.replace(/@endsection/g, '');
    out = out.replace(/@\w+(\([^)]*\))?/g, '');

    return out;
}

// ---- build -----------------------------------------------------------------
const layout = readFileSync(join(views, 'layouts', 'app.blade.php'), 'utf8');
const home = readFileSync(join(views, 'home.blade.php'), 'utf8');

const content = renderBlade(home, {});
const page = renderBlade(layout, { content });

writeFileSync(join(outDir, 'index.html'), page);

// Copy compiled assets + PWA/SEO files + every image present in public_html/images.
for (const file of ['css/app.css', 'js/app.js', 'js/pwa.js', 'images/favicon.svg', 'images/app-icon.png', 'manifest.json', 'sw.js', 'offline.html', 'sitemap.xml', 'robots.txt']) {
    const src = join(root, 'public_html', file);
    if (existsSync(src)) copyFileSync(src, join(outDir, file));
}

const imgDir = join(root, 'public_html', 'images');
const needed = new Set([
    'hero-couple.jpg', 'member-mary.jpg', 'member-brian.jpg', 'member-grace.jpg',
    'member-david.jpg', 'member-faith.jpg', 'member-james.jpg', 'about-couple.jpg',
    'testimonial-sarah.jpg', 'testimonial-peter.jpg', 'testimonial-amina.jpg',
    'story-soulmates.jpg', 'story-wedding.jpg', 'story-distance.jpg',
    'blog-online-date.jpg', 'blog-true-love.jpg',
]);

for (const name of needed) {
    const src = join(imgDir, name);
    const dst = join(outDir, 'images', name);
    if (existsSync(src)) {
        copyFileSync(src, dst);
    } else if (existsSync(join(imgDir, 'about-couple.jpg'))) {
        copyFileSync(join(imgDir, 'about-couple.jpg'), dst); // temporary stand-in
        console.log(`stand-in used for ${name}`);
    }
}

console.log('preview/index.html written');
