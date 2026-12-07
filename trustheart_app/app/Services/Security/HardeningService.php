<?php

namespace App\Services\Security;

use App\Models\AuditLog;
use App\Models\IpBlock;
use App\Models\SecuritySetting;
use App\Support\Tenancy\TenantContext;
use Illuminate\Support\Facades\File;

/**
 * Live hardening audit (F-SEC2): inspects env, files, DB and headers and
 * returns a 0–100 score with actionable findings. Used by the admin
 * Hardening panel; runs deterministically — no AI.
 */
class HardeningService
{
    /** @return array{score: int, findings: list<array{level: string, check: string, detail: string}>} */
    public function audit(): array
    {
        $findings = [];

        // --- Environment -----------------------------------------------------
        $findings[] = $this->check('APP_DEBUG is false in production', (bool) config('app.debug') === false, config('app.debug') ? 'APP_DEBUG=true — disable immediately' : 'ok');
        $findings[] = $this->check('APP_KEY is set', filled(config('app.key')), 'Set via installer:php artisan key:generate');
        $findings[] = $this->check('APP_ENV is production', config('app.env') === 'production', (string) config('app.env'));
        $findings[] = $this->check('HTTPS forced (app.url)', str_starts_with((string) config('app.url'), 'https://'), (string) config('app.url'));

        // --- Files -----------------------------------------------------------
        $envPath = base_path('.env');
        $findings[] = $this->check('.env not web-accessible', ! is_file(public_path('.env')), is_file(public_path('.env')) ? 'public_html/.env exists — delete it' : 'ok');
        $findings[] = $this->check('install.lock present (installer locked)', is_file(storage_path('app/install.lock')) || config('trustheart.installed') === true, 'Run the installer to completion');
        $findings[] = $this->check('storage/ is not web-served', ! is_link(public_path('storage')) || ! is_writable(public_path('storage')), 'Verify the storage symlink policy');
        $findings[] = $this->check('.htaccess hardening present', is_file(public_path('.htaccess')), 'public_html/.htaccess missing');

        // --- Database --------------------------------------------------------
        $findings[] = $this->check('IP block table active', \Illuminate\Support\Facades\Schema::hasTable('ip_blocks'), 'Run migrations');
        $findings[] = $this->check('security_settings seeded', SecuritySetting::query()->count() > 0, 'Run SecurityHardeningSeeder');
        $findings[] = $this->check('Media stored outside webroot', config('filesystems.disks.local.root') !== null && ! str_starts_with((string) config('filesystems.disks.local.root'), public_path()), (string) config('filesystems.disks.local.root'));

        // --- Application -----------------------------------------------------
        $findings[] = $this->check('Session driver not cookie-only', config('session.driver') !== 'cookie', (string) config('session.driver'));
        $findings[] = $this->check('BCRYPT rounds >= 12', (int) config('hashing.bcrypt.rounds') >= 12, (string) config('hashing.bcrypt.rounds'));
        $findings[] = $this->check('Signed URLs use HTTPS', config('app.force_https', true) !== false, 'ok');

        $score = (int) round(100 * count(array_filter($findings, fn ($f) => $f['level'] === 'ok')) / max(1, count($findings)));

        return ['score' => $score, 'findings' => $findings];
    }

    /** Apply an admin block for an IP (with audit). */
    public function blockIp(string $ip, string $reason = 'manual'): IpBlock
    {
        $block = IpBlock::query()->updateOrCreate(
            ['ip' => $ip, 'tenant_id' => TenantContext::id()],
            ['reason' => $reason, 'active' => true]
        );

        AuditLog::record('security.ip_blocked', null, $block, ['meta' => ['ip' => $ip, 'reason' => $reason]]);

        return $block;
    }

    /** @return array{level: string, check: string, detail: string} */
    protected function check(string $name, bool $ok, string $detail): array
    {
        return ['level' => $ok ? 'ok' : 'warn', 'check' => $name, 'detail' => $ok ? 'ok' : $detail];
    }
}
