<?php

namespace Database\Seeders;

use App\Models\SecuritySetting;
use Illuminate\Database\Seeder;

/**
 * Security settings seed (F-SEC2): every hardening knob as an editable row.
 * Idempotent via updateOrCreate on (tenant_id, key).
 */
class SecurityHardeningSeeder extends Seeder
{
    public const ROWS = [
        ['security.password.min_length', '10', 'Minimum password length'],
        ['security.password.require_symbol', 'true', 'Require a symbol in passwords'],
        ['security.password.history_keep', '5', 'Password history depth'],
        ['security.lockout.max_attempts', '15', 'Failed logins before lockout'],
        ['security.lockout.decay_minutes', '240', 'Lockout window (minutes)'],
        ['security.session.timeout_minutes', '120', 'Session idle timeout'],
        ['security.session.regenerate_on_login', 'true', 'Regenerate session ID on login'],
        ['security.captcha.login', 'true', 'CAPTCHA on login'],
        ['security.captcha.register', 'true', 'CAPTCHA on registration'],
        ['security.captcha.password_reset', 'true', 'CAPTCHA on password reset'],
        ['security.captcha.contact', 'true', 'CAPTCHA on contact form'],
        ['security.headers.csp', 'strict', 'CSP mode: strict|report'],
        ['security.headers.hsts', 'true', 'Send HSTS header'],
        ['security.uploads.max_mb', '8', 'Max upload size (MB)'],
        ['security.uploads.strip_exif', 'true', 'Strip EXIF from uploads (privacy)'],
        ['security.uploads.allowed_mimes', 'image/jpeg,image/png,image/webp', 'Allowed upload MIME types'],
        ['security.login.notify_new_device', 'true', 'Email on new-device login'],
        ['security.login.max_sessions', '5', 'Concurrent sessions per user'],
        ['security.api.rate_per_minute', '60', 'API rate limit'],
        ['security.blocklist.auto_ban_threshold', '20', 'Auto-IP-ban after N exploit probes'],
        ['security.admin.step_up_reauth', 'true', 'Require fresh password for destructive admin actions'],
        ['security.privacy.chat_encryption', 'true', 'Encrypt chat content at rest'],
        ['security.privacy.media_signed_urls', 'true', 'Serve media via signed URLs only'],
        ['security.audit.retention_days', '3650', 'Audit-log retention (10 years)'],
    ];

    public function run(): void
    {
        foreach (self::ROWS as [$key, $value, $description]) {
            SecuritySetting::query()->updateOrCreate(
                ['tenant_id' => null, 'key' => $key],
                ['value' => $value, 'description' => $description]
            );
        }
    }
}
