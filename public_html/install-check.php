<?php

/*
|---------------------------------------------------------------------------
| AMOUR.COM — pre-install environment check (plain PHP, no framework)
|---------------------------------------------------------------------------
|
| Rendered by public_html/index.php when vendor/autoload.php cannot be
| resolved, when PHP is too old, or when application boot fails before the
| installer has finished. Diagnoses the layout, shows where durable state
| lives, and explains the ways to install dependencies on cPanel/Hostinger.
|
*/

declare(strict_types=1);

/** @var \Throwable|null $bootError Captured by the front controller when boot failed. */
$bootError = isset($bootError) && $bootError instanceof \Throwable ? $bootError : null;

/** @var string $provisionStatus Result of the automatic vendor self-provision. */
$provisionStatus = isset($provisionStatus) && is_string($provisionStatus) ? $provisionStatus : '';

// Path helpers (safe to require twice).
if (! function_exists('trustheart_shared_root')) {
    foreach ([
        dirname(__DIR__).'/trustheart_app/bootstrap/deploy_paths.php',
        dirname(__DIR__).'/bootstrap/deploy_paths.php',
    ] as $deployPaths) {
        if (is_file($deployPaths)) {
            require $deployPaths;
            break;
        }
    }
}

http_response_code(503);
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');

/** @param array{ok: bool, label: string, detail: string} $check */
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

$hasFns = function_exists('trustheart_vendor_autoload');
$shared = $hasFns ? trustheart_shared_root() : null;
$sharedTarget = $hasFns ? trustheart_shared_target() : null;
$vendorAutoload = $hasFns ? trustheart_vendor_autoload() : null;
$storageRoot = $hasFns ? trustheart_storage_root() : $base.'/storage';
$envPath = $hasFns ? trustheart_env_path() : $base.'/.env';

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

$checks[] = [
    'ok' => $vendorAutoload !== null,
    'label' => 'Composer dependencies (vendor/autoload.php)',
    'detail' => $vendorAutoload !== null
        ? $vendorAutoload.' — in use'
        : 'MISSING in every location (this is why the site cannot boot)',
];

$checks[] = [
    'ok' => $shared !== null,
    'label' => 'Durable shared directory (survives redeploys)',
    'detail' => $shared !== null
        ? $shared.' — active (vendor/storage/.env here are safe from git deploys)'
        : 'not present — self-provision creates '.($sharedTarget ?? '(no writable location)').' so state survives redeploys',
];

$checks[] = [
    'ok' => is_dir($storageRoot) && is_writable($storageRoot),
    'label' => 'Storage root in use',
    'detail' => $storageRoot.' — '.(is_dir($storageRoot) ? (is_writable($storageRoot) ? 'writable' : 'NOT writable — chmod 775') : 'not found'),
];
$checks[] = [
    'ok' => is_dir($base.'/bootstrap/cache') && is_writable($base.'/bootstrap/cache'),
    'label' => 'Writable: bootstrap/cache/',
    'detail' => $base.'/bootstrap/cache',
];

$checks[] = [
    'ok' => is_file($envPath),
    'label' => '.env configuration file',
    'detail' => $envPath.' — '.(is_file($envPath) ? 'present (created by the installer)' : 'not present yet — the installer creates it here'),
];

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
$sharedShown = htmlspecialchars($sharedTarget ?? ($shared ?? '(unavailable)'), ENT_QUOTES);

$intro = $bootError !== null
    ? '<p class="sub">The dependencies are installed, but the application failed to boot. The exception is below, together with the full environment check.</p>'
    : ($vendorAutoload !== null
        ? '<p class="sub">Environment check for the LoveConnect installer.</p>'
        : '<p class="sub">The site is reachable and the webserver is serving the front controller correctly. The application cannot boot yet because Composer dependencies (<code>vendor/</code>) could not be found in any location. This page checks everything else up front.</p>');

$provisionNote = '';
if ($provisionStatus !== '') {
    $ok = $provisionStatus === 'ok';
    $provisionNote = '<div class="card"><h2>Automatic dependency provisioning</h2><div class="note">'
        .($ok
            ? 'Dependencies were downloaded and installed into the durable shared directory. <strong>Reload this page</strong> to continue to the installer.'
            : 'Automatic provisioning did not complete: '.htmlspecialchars($provisionStatus, ENT_QUOTES).'. Use one of the manual options below.')
        .'</div></div>';
}

$errorCard = '';
if ($bootError !== null) {
    $trace = substr($bootError->getTraceAsString(), 0, 3000);
    $msg = get_class($bootError).': '.$bootError->getMessage()."\n"
        .$bootError->getFile().':'.$bootError->getLine()."\n\n".$trace;
    $errorCard = '<div class="card"><h2>Application boot exception</h2>'
        .'<pre>'.htmlspecialchars($msg, ENT_QUOTES).'</pre>'
        .'<div class="note">Full log: <code>'.htmlspecialchars($storageRoot, ENT_QUOTES).'/logs/laravel.log</code>.</div></div>';
}

$logCard = '';
$logFile = $storageRoot.'/logs/laravel.log';
if (is_file($logFile)) {
    $log = (string) @file_get_contents($logFile);

    // The entry MESSAGE (timestamp + "production.ERROR: ...") is at the TOP of
    // the entry while the trace floods the tail — show the message first so the
    // root error is never lost again.
    $message = '';
    if (preg_match_all('/\[\d{4}-\d{2}-\d{2}[^\]]*\]\s+\w+\.(ERROR|CRITICAL|EMERGENCY|ALERT):/m', $log, $mm, PREG_OFFSET_CAPTURE)) {
        $offset = end($mm[0])[1];
        $chunk = substr($log, $offset, 3000);
        $cut = strpos($chunk, ' {"exception"');
        $message = trim($cut !== false ? substr($chunk, 0, $cut) : $chunk);
    }

    $logTail = substr($log, -3000);
    if ($message !== '' || trim($logTail) !== '') {
        $logCard = '<div class="card"><h2>Latest application error</h2>';
        if ($message !== '') {
            $logCard .= '<pre>'.htmlspecialchars($message, ENT_QUOTES).'</pre>';
        }
        $logCard .= '<details style="margin-top:10px"><summary style="cursor:pointer">Full log tail</summary>'
            .'<pre style="margin-top:8px">'.htmlspecialchars($logTail, ENT_QUOTES).'</pre></details>'
            .'<div class="note">This log contains the ROOT error even when error rendering itself fails.</div></div>';
    }
}

$fixSection = '';
if ($vendorAutoload === null) {
    $fixSection = <<<HTML
  <div class="card">
    <h2>Fix &mdash; install <code>vendor/</code> (pick one)</h2>
    <ol>
      <li><strong>Easiest &mdash; reload this page.</strong> While the app is
        not yet installed, the front controller downloads the ready-made
        dependencies archive from this repository's GitHub Release
        (<code>vendor-latest &rarr; vendor-no-dev.zip</code>) and installs it
        into the durable shared directory automatically.</li>
      <li><strong>Manual upload:</strong> download
        <code>vendor-no-dev.zip</code> from <strong>GitHub &rarr; Releases &rarr;
        <code>vendor-latest</code></strong>. In <strong>cPanel &rarr; File
        Manager</strong> go to <code>{$sharedShown}</code> (create the folder
        if needed &mdash; it must sit <em>outside</em> the Git deployment
        directory so redeploys never delete it), upload the zip and
        <em>Extract</em> it there so that
        <code>{$sharedShown}/vendor/autoload.php</code> exists.</li>
      <li><strong>cPanel &rarr; Terminal:</strong>
        <pre>cd {$baseShown}
composer install --no-dev --optimize-autoloader
mkdir -p {$sharedShown} &amp;&amp; mv vendor {$sharedShown}/</pre></li>
    </ol>
    <div class="note">After <code>vendor/autoload.php</code> resolves, open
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

  {$provisionNote}
  {$errorCard}
  {$logCard}

  <div class="card">
    <h2>Environment &amp; layout</h2>
    <table>
      {$rows}
    </table>
    <div class="note"><strong>Where things are:</strong><br>
      Document root: <code>{$serverRoot}</code><br>
      This file: <code>{$selfDir}</code><br>
      App root in use: <code>{$baseShown}</code><br>
      Durable shared target: <code>{$sharedShown}</code></div>
  </div>

  {$fixSection}
</div>
</body>
</html>
HTML;
