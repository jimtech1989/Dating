#!/usr/bin/env python3
"""Live site diagnostics over FTP.

Reads the deployed pal.2bd.net state — the ACTUAL error on the live site —
so fixes are driven by production reality instead of guesses. Prints:

  * which git commit is deployed (public_html/.git)
  * the message of the LAST error entry in laravel.log (the root cause —
    the stack tail alone always hides it)
  * recent log lines
  * .env health (values masked; only safe keys shown in clear)
  * install.lock / auto-migrate lock state
  * deployed migration files

Credentials come from the environment (FTP_HOST / FTP_USER / FTP_PASSWORD /
FTP_PORT, optional FTP_ROOT) and are redacted from all output. Never commit
credentials to this file.
"""

import ftplib
import os
import re
import sys

HOST = (os.environ.get('FTP_HOST') or '').strip()
USER = (os.environ.get('FTP_USER') or '').strip()
PASSWORD = os.environ.get('FTP_PASSWORD') or ''
PORT = int(os.environ.get('FTP_PORT') or '21')
ROOT_OVERRIDE = (os.environ.get('FTP_ROOT') or '').strip()

SECRETS = [s for s in (PASSWORD, USER) if s]

ROOT_CANDIDATES = [
    ROOT_OVERRIDE,
    'domains/pal.2bd.net',
    'pal.2bd.net',
    'public_html/domains/pal.2bd.net',
    '',
]

HOST_FALLBACKS = ['ftp.pal.2bd.net', 'pal.2bd.net', 'ftp.pal.2bd.net']

SAFE_ENV_KEYS = {
    'APP_NAME', 'APP_ENV', 'APP_URL', 'APP_LOCALE', 'APP_TIMEZONE',
    'DB_HOST', 'DB_PORT', 'DB_DATABASE', 'DB_CONNECTION',
    'SESSION_DRIVER', 'CACHE_STORE', 'QUEUE_CONNECTION', 'MAIL_MAILER',
    'BROADCAST_CONNECTION', 'TRUSTHEART_INSTALLED',
}


def redact(text: str) -> str:
    for s in SECRETS:
        text = text.replace(s, '***')
    return text


def log(msg: str = '') -> None:
    print(redact(msg), flush=True)


def connect():
    last = None
    hosts = []
    for h in [HOST] + HOST_FALLBACKS:
        if h and h not in hosts:
            hosts.append(h)
    for host in hosts:
        for tls in (True, False):
            try:
                ftp = ftplib.FTP_TLS() if tls else ftplib.FTP()
                ftp.connect(host, PORT, timeout=25)
                ftp.login(USER, PASSWORD)
                if tls:
                    ftp.prot_p()
                ftp.set_pasv(True)
                return ftp, f'{"explicit FTPS" if tls else "plain FTP"} @ {host}'
            except Exception as e:  # noqa: BLE001 — try the next mode/host
                last = e
    raise last


def grab(ftp, path, limit=None, binary=True):
    chunks = []
    try:
        if limit:
            try:
                size = ftp.size(path)
            except Exception:  # noqa: BLE001
                size = None
            rest = max(0, (size or 0) - limit) if size else 0
            ftp.retrbinary('RETR ' + path, chunks.append, rest=rest)
        else:
            ftp.retrbinary('RETR ' + path, chunks.append)
        data = b''.join(chunks)
        return data.decode('utf-8', 'replace') if binary else data
    except Exception as e:  # noqa: BLE001
        log(f'   (could not fetch {path}: {e})')
        return None


def exists(ftp, path) -> bool:
    try:
        ftp.size(path)
        return True
    except Exception:  # noqa: BLE001
        try:
            names = ftp.nlst(path)
            return bool(names)
        except Exception:  # noqa: BLE001
            return False


def main() -> int:
    if not (USER and PASSWORD):
        log('FTP credentials missing. Expected repository variables/secrets named:')
        log('  HOSTINGER_FTP_USERNAME (or HOSTINGER_FTP_USER / FTP_USER)')
        log('  HOSTINGER_FTP_PASSWORD (or HOSTINGER_FTP_PASS / FTP_PASSWORD)')
        log('  optional: HOSTINGER_FTP_HOST (defaults to ftp.pal.2bd.net),')
        log('            HOSTINGER_FTP_PORT (default 21), HOSTINGER_FTP_ROOT')
        return 2

    log(f'== Live diagnostics for {HOST} ==')
    ftp, mode = connect()
    log(f'connected via {mode}')

    base = None
    for cand in ROOT_CANDIDATES:
        try:
            if cand:
                ftp.cwd(cand)
            base = cand
            listing = ftp.nlst()
            if any(n.rstrip('/').endswith('trustheart_shared') for n in listing) or any(
                n.rstrip('/').endswith('public_html') for n in listing
            ):
                break
        except Exception:  # noqa: BLE001
            continue
    log(f'remote base: "{base or "/"}"')

    prefix = (base + '/') if base else ''

    log('\n== Deployed git state ==')
    for p in ('public_html/.git/HEAD', '.git/HEAD'):
        head = grab(ftp, prefix + p, limit=400)
        if head:
            log(f'  {p}: {head.strip()}')
            branch = head.strip().split('ref: refs/heads/')[-1] if 'ref:' in head else ''
            if branch:
                ref = grab(ftp, prefix + f'public_html/.git/refs/heads/{branch}', limit=200) or grab(
                    ftp, prefix + f'.git/refs/heads/{branch}', limit=200
                )
                if ref:
                    log(f'  deployed commit: {ref.strip()}')
            break

    log('\n== Migration files deployed ==')
    for d in ('public_html/trustheart_app/database/migrations', 'trustheart_app/database/migrations'):
        try:
            ftp.cwd(prefix + d)
            names = sorted(n for n in ftp.nlst() if n.endswith('.php'))
            log(f'  {d}: {len(names)} files')
            for n in names[-4:]:
                log(f'    … {n}')
            ftp.cwd('/')
            if base:
                ftp.cwd(base)
            break
        except Exception:  # noqa: BLE001
            continue

    log('\n== Locks / install state ==')
    for p in (
        'trustheart_shared/storage/app/install.lock',
        'trustheart_shared/storage/framework/.automigrate.lock',
    ):
        log(f'  {p}: {"present" if exists(ftp, prefix + p) else "absent"}')

    log('\n== .env (masked) ==')
    env = grab(ftp, prefix + 'trustheart_shared/.env', limit=120000)
    if env:
        for line in env.splitlines():
            line = line.strip()
            if not line or line.startswith('#') or '=' not in line:
                continue
            k, v = line.split('=', 1)
            if k.strip() in SAFE_ENV_KEYS:
                log(f'  {k.strip()}={v.strip()}')
            else:
                log(f'  {k.strip()}=***')

    log('\n== LAST ERROR (message) ==')
    logtext = grab(ftp, prefix + 'trustheart_shared/storage/logs/laravel.log', limit=220_000)
    if logtext:
        matches = list(
            re.finditer(
                r'\[\d{4}-\d{2}-\d{2}[^\]]*\]\s+\w+\.(ERROR|CRITICAL|EMERGENCY|ALERT):',
                logtext,
            )
        )
        if matches:
            off = matches[-1].start()
            chunk = logtext[off: off + 3000]
            cut = chunk.find(' {"exception"')
            msg = chunk if cut == -1 else chunk[:cut]
            log(msg.rstrip())
            tail = logtext[off:]
            if len(tail) > 2500:
                tail = tail[:1200] + '\n   … \n' + tail[-1200:]
            log('\n== LAST ERROR (context/tail) ==')
            log(tail.rstrip())
        else:
            log('  (no ERROR entries found in the fetched log window)')
        lines = [l for l in logtext.splitlines() if l.strip()]
        log('\n== Log tail (last 25 lines) ==')
        for l in lines[-25:]:
            log(l)
    else:
        log('  laravel.log not found at trustheart_shared/storage/logs/')

    ftp.quit()
    return 0


if __name__ == '__main__':
    sys.exit(main())
