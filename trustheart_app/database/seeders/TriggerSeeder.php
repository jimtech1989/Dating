<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Idempotent 150-event trigger seed (F-TRG-001…150) × 3 channels
 * (sms/email/whatsapp). Packed rows: event_key|Title.
 * Every row is admin-editable; content placeholders use {{...}} syntax.
 */
class TriggerSeeder extends Seeder
{
    public const ROWS = 'user.registered|Welcome New User
user.email_verified|Email Verified
user.phone_verified|Phone Verified
user.profile_completed|Profile Completed
user.photo_uploaded|Photo Uploaded
user.photo_approved|Photo Approved
user.photo_rejected|Photo Rejected
user.profile_suspended|Profile Suspended
user.profile_reactivated|Profile Reactivated
user.deleted|Account Deleted
user.login|New Login
user.login_failed|Failed Login
user.password_changed|Password Changed
user.password_reset_requested|Password Reset Requested
user.email_changed|Email Changed
user.phone_changed|Phone Changed
user.two_fa_enabled|Two-Factor Enabled
user.two_fa_disabled|Two-Factor Disabled
user.new_device|New Device Login
user.verification_submitted|Verification Submitted
user.verification_approved|Verification Approved
user.verification_rejected|Verification Rejected
match.new|New Match
match.like_received|Like Received
match.superlike_received|Super Like Received
match.view_received|Profile View Received
match.daily_picks_ready|Daily Picks Ready
match.compatible_nearby|Compatible Member Nearby
match.match_expiring|Match About To Expire
match.match_made|It Is A Match
message.received|New Message Received
message.first_of_day|First Message Of Day
message.unread_reminder|Unread Messages Reminder
message.voice_note_received|Voice Note Received
message.media_received|Photo Message Received
message.icebreaker_suggested|Icebreaker Suggested
message.chat_request_received|Chat Request Received
message.chat_request_accepted|Chat Request Accepted
message.chat_request_declined|Chat Request Declined
message.quota_reached|Free Message Quota Reached
message.quota_reset|Daily Message Quota Reset
message.translation_available|Message Translation Available
profile.viewed|Profile Viewed
profile.favorited|Profile Favorited
profile.unfavorited|Profile Unfavorited
profile.nearby|Someone Nearby
profile.birthday|Member Birthday
profile.inactive_revival|Inactive Member Re-engagement
boost.started|Boost Started
boost.finished|Boost Finished
boost.expiring|Boost Expiring
subscription.trial_started|Free Trial Started
subscription.trial_ending|Trial Ending Soon
subscription.trial_ended|Trial Ended
subscription.upgraded|Subscription Upgraded
subscription.downgraded|Subscription Downgraded
subscription.renewed|Subscription Renewed
subscription.renewal_failed|Renewal Payment Failed
subscription.expiring|Subscription Expiring
subscription.expired|Subscription Expired
subscription.cancelled|Subscription Cancelled
subscription.paused|Subscription Paused
subscription.resumed|Subscription Resumed
subscription.proration_applied|Proration Applied
subscription.invoice_issued|Invoice Issued
subscription.invoice_paid|Invoice Paid
subscription.payment_method_expiring|Payment Method Expiring
credits.purchased|Credits Purchased
credits.low_balance|Credit Balance Low
credits.expiring|Credits Expiring Soon
credits.expired|Credits Expired
credits.refunded|Credits Refunded
credits.bonus_added|Bonus Credits Added
credits.gifted|Credits Gifted
credits.redeemed|Credits Redeemed
credits.consumed|Credit Consumed
pass.day_purchased|Day Pass Purchased
pass.week_purchased|Week Pass Purchased
pass.expiring|Pass Expiring
pass.expired|Pass Expired
payment.initiated|Payment Initiated
payment.successful|Payment Successful
payment.failed|Payment Failed
payment.pending|Payment Pending
payment.refunded|Payment Refunded
payment.disputed|Payment Disputed
payment.chargeback_opened|Chargeback Opened
payment.webhook_received|Webhook Received
payment.fx_rate_snapshotted|FX Rate Snapshotted
payment.method_added|Payment Method Added
payment.method_removed|Payment Method Removed
gift.sent|Gift Sent
gift.received|Gift Received
gift.expiring|Gift Expiring
event.created|Event Created
event.invited|Event Invitation
event.joined|Event Joined
event.reminder|Event Reminder
event.updated|Event Updated
event.cancelled|Event Cancelled
event.photo_added|Event Photo Added
group.joined|Group Joined
group.invited|Group Invitation
group.message|Group Message
group.removed|Group Member Removed
story.published|Story Published
story.expiring|Story Expiring
story.liked|Story Liked
story.commented|Story Commented
call.incoming|Incoming Call
call.missed|Missed Call
call.completed|Call Completed
safety.strike_issued|Safety Strike Issued
safety.shadow_banned|Shadow Ban Applied
safety.banned|Account Banned
safety.appeal_submitted|Appeal Submitted
safety.appeal_resolved|Appeal Resolved
safety.report_received|Report Received
safety.report_resolved|Report Resolved
safety.block_confirmed|Block Confirmed
safety.content_flagged|Content Flagged
verification.session_scheduled|Verification Session Scheduled
verification.session_reminder|Verification Session Reminder
verification.session_completed|Verification Session Completed
export.ready|Data Export Ready
export.failed|Data Export Failed
newsletter.weekly|Weekly Newsletter
newsletter.couple|Couple Newsletter
newsletter.promo|Promotional Newsletter
blog.published|Blog Post Published
blog.trending|Trending Blog Post
forum.reply|Forum Reply
forum.mention|Forum Mention
forum.thread_trending|Thread Trending
review.invited|Review Invitation
review.submitted|Review Submitted
review.approved|Review Approved
moderation.pending|Moderation Pending
moderation.resolved|Moderation Resolved
referral.invited|Referral Invited
referral.joined|Referral Joined
referral.rewarded|Referral Rewarded
referral.expiring|Referral Reward Expiring
admin.alert|Admin Alert
system.backup_completed|Backup Completed
system.backup_failed|Backup Failed
system.storage_low|Storage Low
system.provider_degraded|Provider Degraded
security.password_breach_detected|Password Breach Detected
moderation.appeal_reminder|Appeal Status Reminder
subscription.winback_offer|Win-back Offer';

    public function run(): void
    {
        $channels = ['email', 'sms', 'whatsapp'];

        foreach (explode("\n", self::ROWS) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            [$eventKey, $title] = explode('|', $line);

            foreach ($channels as $channel) {
                DB::table('triggers')->updateOrInsert(
                    ['tenant_id' => null, 'event_key' => $eventKey, 'channel' => $channel],
                    [
                        'enabled' => true,
                        'delay_minutes' => 0,
                        'conditions' => null,
                        'content' => json_encode([
                            'subject' => $title,
                            'body' => $title.' — {{user_name}}, {{site_name}}.',
                        ]),
                        'version' => 1,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        }
    }
}
