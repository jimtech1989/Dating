<?php

/*
|---------------------------------------------------------------------------
| AMOUR.COM — pre-install environment check (plain PHP, no framework)
|---------------------------------------------------------------------------
|
| Rendered by public_html/index.php when trustheart_app/vendor/autoload.php
| does not exist yet. Laravel — including the /install wizard — cannot boot
| without Composer dependencies, so this page diagnoses the layout and shows
| the exact ways to get vendor/ in place on cPanel/Hostinger (no SSH needed).
|
| This file is intentionally dependency-free: it must work before Composer
| has ever run on the server.
|
*/

declare(strict_types=1);

/** @var \Throwable|null $bootError Captured by the front controller when boot failed. */
$bootError = isset($bootError) && $bootError instanceof \Throwable ? $bootError : null;

http_response_code(503);
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');

/** @param array{ok: bool, label: string, detail: string} $checks */
$renderRow = static function (array $check): string {
    $badge = $check['ok']
        ? '<span class="badge ok">OK</span>'
        : '<span class="badge bad">MISSING</span>';

    return '<tr><td class="label">'.htmlspecialchars($check['label'], ENT_QUOTES)
        .'</td><td>'.$badge.'</td><td class="detail">'
        .htmlspecialchars($check['detail'], ENT_QUOTES).'</td></tr>';
};

// --- Collect diagnostics ----------------------------------------------------

$base = defined('TRUSTHEART_BASE_PATH') ? TRUSTHEART_BASE_PATH : dirname(__DIR__).'/trustheart_app';
$splitCandidate = dirname(__DIR__).'/trustheart_app';
$fullCandidate = dirname(__DIR__);

$checks = [];

$checks[] = [
    'ok' => version_compare(PHP_VERSION, '8.2', '>='),
    'label' => 'PHP >= 8.2',
    'detail' => 'Current: '.PHP_VERSION,
];

$missingExt = [];
foreach (['bcmath', 'curl', 'exif', 'fileinfo', 'gd', 'intl', 'mbstring', 'openssl', 'pdo_mysql', 'zip'] as $ext) {
    if (! extension_loaded($ext)) {
        $missingExt[] = $ext;
    }
}
$checks[] = [
    'ok' => $missingExt === [],
    'label' => 'PHP extensions',
    'detail' => $missingExt === [] ? 'All required extensions loaded' : 'Missing: '.implode(', ', $missingExt),
];

$checks[] = [
    'ok' => is_dir($splitCandidate.'/bootstrap'),
    'label' => 'Split-install app root',
    'detail' => $splitCandidate.'/bootstrap — '.(is_dir($splitCandidate.'/bootstrap') ? 'found' : 'not found'),
];
$checks[] = [
    'ok' => is_dir($fullCandidate.'/bootstrap'),
    'label' => 'Full-install app root',
    'detail' => $fullCandidate.'/bootstrap — '.(is_dir($fullCandidate.'/bootstrap') ? 'found' : 'not found'),
];
$vendorMissing = ! is_file($base.'/vendor/autoload.php');
$checks[] = [
    'ok' => ! $vendorMissing,
    'label' => 'Composer dependencies (vendor/autoload.php)',
    'detail' => $base.'/vendor/autoload.php — '.($vendorMissing ? 'MISSING (this is why the site cannot boot)' : 'present'),
];
$checks[] = [
    'ok' => is_file($base.'/.env'),
    'label' => '.env configuration file',
    'detail' => $base.'/.env — '.(is_file($base.'/.env') ? 'present (created by the installer)' : 'not present yet — the installer creates it'),
];
foreach (['storage', 'bootstrap/cache'] as $path) {
    $full = $base.'/'.$path;
    $checks[] = [
        'ok' => is_dir($full) && is_writable($full),
        'label' => 'Writable: '.$path.'/',
        'detail' => is_dir($full) ? (is_writable($full) ? 'writable' : 'NOT writable — chmod 775') : 'directory not found',
    ];
}
$checks[] = [
    'ok' => is_file(__DIR__.'/index.php') && is_file(__DIR__.'/.htaccess'),
    'label' => 'Webroot entry files',
    'detail' => 'index.php '.(is_file(__DIR__.'/index.php') ? '✓' : '✗').', .htaccess '.(is_file(__DIR__.'/.htaccess') ? '✓' : '✗')
        .' in '.rtrim(__DIR__, '/'),
];

$rows = implode('', array_map($renderRow, $checks));
$serverRoot = htmlspecialchars((string) ($_SERVER['DOCUMENT_ROOT'] ?? '(unknown)'), ENT_QUOTES);
$selfDir = htmlspecialchars(rtrim(__DIR__, '/'), ENT_QUOTES);
$baseShown = htmlspecialchars(rtrim($base, '/'), ENT_QUOTES);

$intro = $bootError !== null
    ? '<p class="sub">The dependencies are installed, but the application failed to boot. The exception is below, together with the full environment check.</p>'
    : ($vendorMissing
        ? '<p class="sub">The site is reachable and the webserver is serving the front controller correctly. The application itself cannot boot yet because Composer dependencies (<code>vendor/</code>) have not been installed on the server. This page checks everything else up front.</p>'
        : '<p class="sub">Environment check for the LoveConnect installer.</p>');

$errorCard = '';
if ($bootError !== null) {
    $trace = substr($bootError->getTraceAsString(), 0, 3000);
    $msg = get_class($bootError).': '.$bootError->getMessage()."\n"
        .$bootError->getFile().':'.$bootError->getLine()."\n\n".$trace;
    $errorCard = '<div class="card"><h2>Application boot exception</h2>'
        .'<pre>'.htmlspecialchars($msg, ENT_QUOTES).'</pre>'
        .'<div class="note">Full log: <code>'.$baseShown.'/storage/logs/laravel.log</code>.</div></div>';
}

$fixSection = '';
if ($vendorMissing) {
    $fixSection = <<<HTML
  <div class="card">
    <h2>Fix &mdash; install <code>vendor/</code> (pick one)</h2>
    <ol>
      <li><strong>No SSH, no local PHP &mdash; easiest:</strong>
        download the ready-made dependencies archive from this repository
        (<strong>GitHub &rarr; Releases &rarr; <code>vendor-latest</code> &rarr;
        <code>vendor-no-dev.zip</code></strong>, also attached to every green
        CI run under Artifacts). Then in <strong>cPanel &rarr; File Manager</strong>
        open the <em>App root in use</em> folder shown above, click <em>Upload</em>,
        upload the zip, right-click it and choose <em>Extract</em> so that
        <code>{$baseShown}/vendor/autoload.php</code> exists.</li>
      <li><strong>cPanel &rarr; Terminal:</strong>
        <pre>cd {$baseShown}
composer install --no-dev --optimize-autoloader</pre></li>
      <li><strong>On your own computer (PHP 8.2+):</strong>
        run <code>composer install --no-dev --optimize-autoloader</code> inside
        <code>trustheart_app/</code>, then upload the generated
        <code>vendor/</code> folder into <code>{$baseShown}/</code> on the server.</li>
    </ol>
    <div class="note">After <code>vendor/</code> is in place, open
      <a href="/install">/install</a> to run the 8-step installer (database,
      admin account, payments). It locks itself when finished. Full guide:
      <code>docs/DEPLOYMENT_CPANEL.md</code>.</div>
  </div>
HTML;
} elseif ($bootError === null) {
    $fixSection = '<div class="card"><h2>Next</h2><div class="note">Everything looks ready &mdash; open <a href="/install">/install</a> to run the 8-step installer (database, admin account, payments). It locks itself when finished.</div></div>';
}

echo <<<HTML
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>LoveConnect — installation check</title>
<style>
  :root { --brand:#E4293F; --deep:#B3122B; --ink:#22293A; --soft:#FFF1F3; --ok:#157F3D; --bad:#B3122B; }
  * { box-sizing:border-box; }
  body { margin:0; font:15px/1.6 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif; color:var(--ink); background:#faf7f8; }
  .wrap { max-width:860px; margin:0 auto; padding:32px 20px 64px; }
  .brand { display:flex; align-items:center; gap:12px; margin-bottom:8px; }
  .brand .dot { width:38px; height:38px; border-radius:12px; background:linear-gradient(135deg,var(--brand),var(--deep)); }
  .brand h1 { font-size:22px; margin:0; letter-spacing:.3px; }
  .sub { color:#6b7280; margin:0 0 24px; }
  .card { background:#fff; border:1px solid #f0dfe3; border-radius:14px; padding:22px; margin-bottom:20px; box-shadow:0 6px 22px rgba(179,18,43,.06); }
  h2 { font-size:16px; margin:0 0 14px; color:var(--deep); }
  table { width:100%; border-collapse:collapse; }
  td { padding:9px 10px; border-top:1px solid #f3e7ea; vertical-align:top; }
  tr:first-child td { border-top:0; }
  td.label { font-weight:600; width:34%; }
  td.detail { font-family:ui-monospace,SFMono-Regular,Menlo,monospace; font-size:12.5px; color:#4b5563; word-break:break-all; }
  .badge { display:inline-block; padding:2px 10px; border-radius:999px; font-size:11.5px; font-weight:700; letter-spacing:.4px; }
  .badge.ok { background:#e7f6ec; color:var(--ok); }
  .badge.bad { background:var(--soft); color:var(--bad); }
  ol { margin:0; padding-left:20px; }
  li { margin-bottom:12px; }
  code, pre { background:#f6f1f3; border-radius:8px; }
  code { padding:2px 7px; font-size:13px; }
  pre { padding:12px 14px; overflow-x:auto; font-size:13px; margin:8px 0; }
  .note { background:var(--soft); border-left:4px solid var(--brand); border-radius:0 10px 10px 0; padding:12px 16px; margin:16px 0 0; font-size:14px; }
  a { color:var(--deep); }
</style>
</head>
<body>
<div class="wrap">
  <div class="brand"><div class="dot"></div><h1>LoveConnect &mdash; installation check</h1></div>
  {$intro}

  {$errorCard}

  <div class="card">
    <h2>Environment &amp; layout</h2>
    <table>
      {$rows}
    </table>
    <div class="note"><strong>Where things are:</strong><br>
      Document root: <code>{$serverRoot}</code><br>
      This file: <code>{$selfDir}</code><br>
      App root in use: <code>{$baseShown}</code></div>
  </div>

  {$fixSection}
</div>
</body>
</html>
HTML;
