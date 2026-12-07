<?php

namespace App\Support;

/**
 * Canonical audit-event names (F-AUD-001…100). Every write path references
 * these constants so the audit stream is complete and greppable. Audit is
 * deterministic — no AI involvement (F-FIN-005).
 */
final class AuditEvents
{
    // Auth & account (F-AUD-001…014)
    public const USER_REGISTERED = 'user.registered';
    public const EMAIL_VERIFIED = 'user.email.verified';
    public const PHONE_VERIFIED = 'user.phone.verified';
    public const LOGIN_SUCCESS = 'auth.login.success';
    public const LOGIN_FAILURE = 'auth.login.failure';
    public const LOGOUT = 'auth.logout';
    public const PASSWORD_CHANGED = 'user.password.changed';
    public const EMAIL_CHANGED = 'user.email.changed';
    public const PHONE_CHANGED = 'user.phone.changed';
    public const TWO_FA_ENABLED = 'user.2fa.enabled';
    public const TWO_FA_DISABLED = 'user.2fa.disabled';
    public const RECOVERY_CODE_USED = 'user.2fa.recovery_used';
    public const DEVICE_TRUSTED = 'user.device.trusted';
    public const DEVICE_REVOKED = 'user.device.revoked';

    // Verification (F-AUD-015…019)
    public const VERIFICATION_SUBMITTED = 'verification.submitted';
    public const VERIFICATION_PASSED = 'verification.approved';
    public const VERIFICATION_FAILED = 'verification.failed';
    public const VERIFICATION_REVERIFY_TRIGGERED = 'verification.reverify';
    public const VERIFICATION_ID_SUBMITTED = 'verification.id.submitted';

    // Profile & social (F-AUD-020…034)
    public const PROFILE_UPDATED = 'profile.updated';
    public const PHOTO_UPLOADED = 'photo.uploaded';
    public const PHOTO_DELETED = 'photo.deleted';
    public const PHOTO_FLAGGED = 'photo.flagged';
    public const PROFILE_VIEWED = 'profile.viewed';
    public const SEARCH_PERFORMED = 'search.performed';
    public const MATCH_CREATED = 'match.created';
    public const MATCH_REMOVED = 'match.removed';
    public const MESSAGE_SENT = 'message.sent';
    public const MESSAGE_EDITED = 'message.edited';
    public const MESSAGE_DELETED = 'message.deleted';
    public const MESSAGE_REPORTED = 'message.reported';
    public const USER_BLOCKED = 'user.blocked';
    public const USER_UNBLOCKED = 'user.unblocked';
    public const USER_REPORTED = 'user.reported';

    // Trust & safety (F-AUD-035…043)
    public const REPORT_REVIEWED = 'report.reviewed';
    public const REPORT_ACTIONED = 'report.actioned';
    public const REPORT_DISMISSED = 'report.dismissed';
    public const STRIKE_ISSUED = 'safety.strike.issued';
    public const SHADOW_BAN_ISSUED = 'safety.shadow_ban.issued';
    public const HARD_BAN_ISSUED = 'safety.ban.issued';
    public const BAN_APPEALED = 'safety.ban.appealed';
    public const BAN_UPHELD = 'safety.ban.upheld';
    public const BAN_REVERSED = 'safety.ban.reversed';

    // Billing (F-AUD-044…059)
    public const PACKAGE_PURCHASED = 'billing.package.purchased';
    public const SUBSCRIPTION_STARTED = 'billing.subscription.started';
    public const SUBSCRIPTION_RENEWED = 'billing.subscription.renewed';
    public const SUBSCRIPTION_CANCELLED = 'billing.subscription.cancelled';
    public const REFUND_ISSUED = 'billing.refund.issued';
    public const CREDIT_GRANTED = 'billing.credit.granted';
    public const CREDIT_CONSUMED = 'billing.credit.consumed';
    public const COUPON_REDEEMED = 'billing.coupon.redeemed';
    public const REFERRAL_CREDITED = 'billing.referral.credited';
    public const PAYMENT_INITIATED = 'billing.payment.initiated';
    public const PAYMENT_SUCCEEDED = 'billing.payment.succeeded';
    public const PAYMENT_FAILED = 'billing.payment.failed';
    public const WEBHOOK_RECEIVED = 'billing.webhook.received';
    public const WEBHOOK_SIGNATURE_FAILED = 'billing.webhook.signature_failed';
    public const CURRENCY_CONVERTED = 'billing.currency.converted';
    public const FX_RATE_UPDATED = 'billing.fx.updated';

    // Messaging providers (F-AUD-060…068)
    public const SMS_SENT = 'notify.sms.sent';
    public const SMS_FAILED = 'notify.sms.failed';
    public const EMAIL_SENT = 'notify.email.sent';
    public const EMAIL_FAILED = 'notify.email.failed';
    public const PUSH_SENT = 'notify.push.sent';
    public const AI_CALLED = 'ai.provider.called';
    public const AI_FAILED = 'ai.provider.failed';
    public const AI_PROVIDER_DISABLED = 'ai.provider.disabled';
    public const AI_KILL_SWITCH = 'ai.kill_switch.toggled';

    // Admin (F-AUD-069…086)
    public const ADMIN_LOGIN = 'admin.login';
    public const ADMIN_LOGIN_FAILURE = 'admin.login.failure';
    public const ADMIN_IMPERSONATION = 'admin.impersonation';
    public const ADMIN_USER_EDITED = 'admin.user.edited';
    public const ADMIN_USER_BANNED = 'admin.user.banned';
    public const ADMIN_USER_UNBANNED = 'admin.user.unbanned';
    public const ADMIN_REFUND = 'admin.refund';
    public const ADMIN_CREDIT_GRANT = 'admin.credit.grant';
    public const ADMIN_COUPON_CREATED = 'admin.coupon.created';
    public const ADMIN_PACKAGE_CREATED = 'admin.package.created';
    public const ADMIN_CMS_UPDATED = 'admin.cms.updated';
    public const ADMIN_TEMPLATE_UPDATED = 'admin.template.updated';
    public const ADMIN_PROVIDER_TOGGLED = 'admin.provider.toggled';
    public const ADMIN_FEATURE_FLAG_TOGGLED = 'admin.feature_flag.toggled';
    public const ADMIN_MAINTENANCE_MODE = 'admin.maintenance.toggled';
    public const ADMIN_EXPORT_PERFORMED = 'admin.export.performed';
    public const ADMIN_BULK_SMS_SENT = 'admin.bulk_sms.sent';
    public const ADMIN_BULK_EMAIL_SENT = 'admin.bulk_email.sent';

    // Privacy & compliance (F-AUD-087…091)
    public const DATA_EXPORT_REQUESTED = 'privacy.export.requested';
    public const DATA_DELETION_REQUESTED = 'privacy.deletion.requested';
    public const DATA_DELETION_COMPLETED = 'privacy.deletion.completed';
    public const CONSENT_GIVEN = 'privacy.consent.given';
    public const CONSENT_WITHDRAWN = 'privacy.consent.withdrawn';

    // Installer & ops (F-AUD-092…100)
    public const INSTALLER_RUN = 'installer.run';
    public const INSTALLER_COMPLETED = 'installer.completed';
    public const INSTALLER_LOCKED = 'installer.locked';
    public const BACKUP_CREATED = 'ops.backup.created';
    public const RESTORE_PERFORMED = 'ops.restore.performed';
    public const QUEUE_RETRY = 'ops.queue.retry';
    public const CRON_RUN = 'ops.cron.run';
    public const SCHEDULER_FAILURE = 'ops.scheduler.failure';
    public const SECURITY_HEADER_VIOLATION = 'ops.security.header_violation';

    /**
     * Every registered event name (for coverage tests + admin filters).
     *
     * @return list<string>
     */
    public static function all(): array
    {
        return array_values(array_filter(
            (new \ReflectionClass(self::class))->getConstants(),
            fn ($value) => is_string($value)
        ));
    }
}
