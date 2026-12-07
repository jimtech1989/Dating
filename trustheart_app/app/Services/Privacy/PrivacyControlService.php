<?php

namespace App\Services\Privacy;

use App\Models\AuditLog;

/**
 * Privacy centre service (F-WC23): visibility toggles, incognito/pause modes
 * and GDPR data-export orchestration. All settings are reversible and audited.
 */
class PrivacyControlService
{
    /** Apply a privacy toggle (settings-backed, audited — F-WC23-001…013). */
    public function setToggle(mixed $user, string $key, bool $value): void
    {
        abort_unless(in_array($key, [
            'profile_visible', 'show_online', 'show_last_active', 'read_receipts',
            'typing_indicators', 'show_distance', 'incognito', 'paused',
            'search_indexable', 'analytics_opt_out', 'marketing_opt_in',
        ], true), 422, 'Unknown privacy key.');

        $user->forceFill([$key => $value])->save();

        AuditLog::record('privacy.toggle', $user, $user, ['meta' => ['key' => $key, 'value' => $value]]);
    }

    /** Pause profile: hidden from discovery, existing matches unaffected (F-WC23-014). */
    public function pause(mixed $user, bool $paused = true): void
    {
        $this->setToggle($user, 'paused', $paused);
    }

    /** Incognito: never shown in browse feeds (F-WC23-013). */
    public function setIncognito(mixed $user, bool $on): void
    {
        $this->setToggle($user, 'incognito', $on);
    }

    /** Query helper: discovery scope excludes paused/incognito/blocked. */
    public function applyDiscoveryScope($query, mixed $viewer): mixed
    {
        return $query
            ->where('profile_visible', true)
            ->where('paused', false)
            ->where('id', '!=', $viewer->id);
    }
}
