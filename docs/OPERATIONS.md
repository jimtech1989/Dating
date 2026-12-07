# TrustHeart (LoveConnect) — Operations Runbook

## Daily / weekly duties

| When | Task | Where |
| --- | --- | --- |
| Daily | Check fraud console for high-risk accounts | Admin → Fraud |
| Daily | Clear the verification review queue (SLA 48h) | Admin → Verification |
| Daily | Review failed queue jobs | Admin → Error logs / `failed_jobs` |
| Weekly | Gateway reconciliation vs provider dashboards | Admin → Reconciliation |
| Weekly | Deliverability: bounce rate < 2%, complaint < 0.1% | Admin → Email logs |
| Monthly | AI/SMS/email spend vs quotas | Admin → AI usage / SMS logs |
| Quarterly | DR drills (backup restore, key rotation) | docs/SECURITY.md |

## Cron heartbeat

```bash
php artisan schedule:run          # every minute (cPanel cron)
php artisan queue:work --stop-when-empty   # every minute (cPanel cron)
```

Admin → Cron/queue health shows the last scheduler heartbeat; a stale
heartbeat (> 5 min) raises a banner.

## Maintenance mode

```bash
php artisan down --render=errors::503 --retry=60
php artisan up
```

## Backups

`php artisan backup:run` (scheduled 03:00) writes an encrypted archive of the
database + `storage/app/private` media. Restore drill:

1. Provision a clean MariaDB, import the dump.
2. Deploy `trustheart_app/` + `public_html/`, restore media.
3. `php artisan migrate --force` (no-op if current), verify `/up`.

## Incident response

1. **Scam wave:** raise `trustheart.safety.scam_phrases` additions, shadow-ban
   clusters from fraud console, notify affected members via admin broadcast.
2. **Gateway outage:** disable the gateway in Admin → Settings; the fallback
   chain routes new charges elsewhere; queued webhooks replay on recovery.
3. **Verification abuse:** lower `verification.face_match_threshold`, switch
   review mode to manual in settings.
4. **Queue backlog:** scale `queue:work` processes or temporarily raise
   `--stop-when-empty` frequency to every minute ×2 workers.

## Feature flags & settings

Runtime behaviour (free quotas, thresholds, quiet hours, gateway toggles,
provider routing) lives in the `settings` table — changeable in Admin →
Settings without a deploy. Code-level fallbacks are in `config/trustheart.php`.
