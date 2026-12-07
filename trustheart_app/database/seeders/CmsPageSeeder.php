<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use Illuminate\Database\Seeder;

class CmsPageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            'terms-of-service' => [
                'title' => 'Terms of Service',
                'body' => "<h2>Welcome to LoveConnect</h2>"
                    .'<p>By using LoveConnect you agree to these terms. You must be 18 or older. '
                    .'One account per person. Never send money to other members — solicitation of money '
                    .'is a permanent ban offence. No impersonation, no explicit content without consent.</p>'
                    .'<p>Violations follow our strike system: warning → shadow-ban → permanent ban. '
                    .'Appeals are reviewed within 14 days.</p>',
            ],
            'privacy-policy' => [
                'title' => 'Privacy Policy',
                'body' => "<h2>Your privacy matters</h2>"
                    .'<p>This policy complies with the EU GDPR and the Kenya Data Protection Act 2019. '
                    .'We encrypt personal data at rest, store media outside the webroot and serve it via '
                    .'signed expiring URLs. You may export or delete your data at any time from Settings.</p>'
                    .'<p>Verification frames are retained for 30 days solely for fraud prevention and are '
                    .'then permanently deleted.</p>',
            ],
            'safety-tips' => [
                'title' => 'Safety Tips',
                'body' => "<h2>Stay safe on LoveConnect</h2>"
                    .'<ul><li>Never send money or gifts cards to anyone.</li>'
                    .'<li>Keep conversations on LoveConnect until you meet.</li>'
                    .'<li>Meet in public places and tell a friend.</li>'
                    .'<li>Report suspicious behaviour immediately.</li></ul>',
            ],
            'trust-center' => [
                'title' => 'Trust Center',
                'body' => "<h2>Verified real people only</h2>"
                    .'<p>Every profile with a ✓ has passed live face motion verification — no static '
                    .'selfies accepted. Our AI liveness pipeline requires head turns (left, right, up, down) '
                    .'and blocks screen replays, printed photos and masks.</p>',
            ],
        ];

        foreach ($pages as $slug => $page) {
            CmsPage::query()->updateOrCreate(
                ['slug' => $slug, 'locale' => 'en'],
                $page + ['is_published' => true, 'meta_title' => $page['title']],
            );
        }
    }
}
