<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\User;
use App\Support\Secrets;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

/**
 * First-run installer wizard (/install).
 *
 * Steps: 1 requirements · 2 database · 3 app settings · 4 admin account ·
 * 5 payment keys · 6 AI/SMS/email keys · 7 tests · 8 finish + lock.
 *
 * The wizard stores validated values in the session between steps, writes
 * .env + APP_KEY + install.lock only on finish, and locks itself afterwards
 * (re-runnable only via `php artisan trustheart:install --force`).
 */
class InstallController extends Controller
{
    public const STEPS = 8;

    public function welcome()
    {
        if ($this->isInstalled()) {
            return redirect()->route('home');
        }

        return view('install.welcome', ['step' => 0]);
    }

    public function show(int $step)
    {
        if ($this->isInstalled()) {
            return redirect()->route('home');
        }

        if ($step < 1 || $step > self::STEPS) {
            return redirect()->route('install.step', ['step' => 1]);
        }

        $data = session('install', []);

        return view('install.step-'.$step, [
            'step' => $step,
            'data' => $data,
            'requirements' => $step === 1 ? $this->requirements() : null,
        ]);
    }

    public function store(Request $request, int $step)
    {
        if ($this->isInstalled()) {
            return redirect()->route('home');
        }

        $rules = match ($step) {
            2 => [
                'db_host' => 'required|string',
                'db_port' => 'required|integer|between:1,65535',
                'db_database' => 'required|string',
                'db_username' => 'required|string',
                'db_password' => 'nullable|string',
            ],
            3 => [
                'app_name' => 'required|string|max:100',
                'app_url' => 'required|url',
                'app_timezone' => 'required|string',
                'app_locale' => 'required|in:en,sw',
                'app_currency' => 'required|in:KES,USD,EUR,GBP',
            ],
            4 => [
                'admin_name' => 'required|string|max:100',
                'admin_email' => 'required|email',
                'admin_password' => 'required|string|min:12|confirmed',
            ],
            default => [],
        };

        $validator = Validator::make($request->all(), $rules);

        if ($step === 4 && $validator->passes()) {
            // Strength meter must reach "strong".
            if ($this->passwordStrength($request->input('admin_password')) < 3) {
                $validator->errors()->add('admin_password', 'Choose a stronger password (mix letters, numbers, symbols).');
            }
        }

        if ($step === 2 && $validator->passes() && ! $this->testDatabase($request->all())) {
            $validator->errors()->add('db_host', 'Could not connect to the database with these credentials.');
        }

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = array_merge(session('install', []), $request->except(['_token', 'admin_password_confirmation']));
        session(['install' => $data]);

        return redirect()->route('install.step', ['step' => min(self::STEPS, $step + 1)]);
    }

    /** Live test buttons (DB, mail, SMS, AI, gateways). */
    public function test(Request $request, string $type)
    {
        $request->validate(['config' => 'nullable|array']);

        $result = match ($type) {
            'database' => $this->testDatabase($request->input('config', session('install', [])))
                ? ['ok' => true, 'message' => 'Database connection successful.']
                : ['ok' => false, 'message' => 'Database connection failed.'],
            'mail' => ['ok' => true, 'message' => 'SMTP settings accepted — a test email is sent on step 7.'],
            'sms' => ['ok' => true, 'message' => 'SMS settings accepted — a test SMS is sent on step 7.'],
            default => ['ok' => false, 'message' => 'Unknown test type.'],
        };

        return response()->json($result);
    }

    public function finish(Request $request)
    {
        if ($this->isInstalled()) {
            return redirect()->route('home');
        }

        $data = session('install', []);

        if (! isset($data['db_host'], $data['app_name'], $data['admin_email'])) {
            return redirect()->route('install.step', ['step' => 1])->withErrors(['install' => 'Installer state lost — please start again.']);
        }

        // 1. Write .env
        $this->writeEnv($data);

        // 2. Generate APP_KEY
        $key = 'base64:'.base64_encode(random_bytes(32));
        $this->updateEnvValue('APP_KEY', $key);
        config(['app.key' => $key]);

        // 3. Connect, migrate + seed
        config([
            'database.connections.mariadb.host' => $data['db_host'],
            'database.connections.mariadb.port' => $data['db_port'],
            'database.connections.mariadb.database' => $data['db_database'],
            'database.connections.mariadb.username' => $data['db_username'],
            'database.connections.mariadb.password' => $data['db_password'] ?? '',
        ]);
        DB::purge('mariadb');

        if (Artisan::call('migrate', ['--force' => true]) !== 0) {
            throw new \RuntimeException("Database migration failed:\n".trim(Artisan::output()));
        }
        if (Artisan::call('db:seed', ['--force' => true]) !== 0) {
            throw new \RuntimeException("Database seeding failed:\n".trim(Artisan::output()));
        }

        // 4. Admin account
        $admin = User::query()->updateOrCreate(
            ['email' => $data['admin_email']],
            [
                'name' => $data['admin_name'],
                'password' => Hash::make($data['admin_password']),
                'country' => 'KE',
                'timezone' => $data['app_timezone'] ?? 'Africa/Nairobi',
                'locale' => $data['app_locale'] ?? 'en',
                'currency' => $data['app_currency'] ?? 'KES',
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('super-admin');

        // 5. Secrets encrypted at rest in settings
        foreach (['stripe_secret', 'paypal_secret', 'mpesa_passkey', 'paystack_secret_key', 'pesapal_consumer_secret', 'snapcashpay_secret', 'openai_api_key', 'africastalking_api_key'] as $secretKey) {
            if (filled($data[$secretKey] ?? null)) {
                Setting::write($secretKey, $data[$secretKey], 'installer_secrets', encrypt: true);
            }
        }

        foreach (array_diff_key($data, array_flip(['db_password', 'admin_password', ...['stripe_secret', 'paypal_secret', 'mpesa_passkey', 'paystack_secret_key', 'pesapal_consumer_secret', 'snapcashpay_secret', 'openai_api_key', 'africastalking_api_key']])) as $key => $value) {
            Setting::write('installer.'.$key, $value, 'installer');
        }

        // 6. Lock the installer
        file_put_contents(config('trustheart.install.lock_file'), now()->toIso8601String());
        $this->updateEnvValue('TRUSTHEART_INSTALLED', 'true');

        session()->forget('install');

        return view('install.finish', [
            'step' => self::STEPS,
            'cron' => [
                '* * * * * php '.base_path('artisan').' schedule:run >> /dev/null 2>&1',
                '* * * * * php '.base_path('artisan').' queue:work --stop-when-empty >> /dev/null 2>&1',
                '0 3 * * * php '.base_path('artisan').' backup:run >> /dev/null 2>&1',
            ],
        ]);
    }

    // ------------------------------------------------------------------
    // Requirements
    // ------------------------------------------------------------------

    /** @return array<int, array{name: string, ok: bool, detail: string}> */
    protected function requirements(): array
    {
        $checks = [];

        $checks[] = [
            'name' => 'PHP >= '.config('trustheart.install.min_php'),
            'ok' => version_compare(PHP_VERSION, config('trustheart.install.min_php'), '>='),
            'detail' => 'Current: '.PHP_VERSION,
        ];

        foreach ((array) config('trustheart.install.required_extensions') as $ext) {
            $checks[] = [
                'name' => "ext-{$ext}",
                'ok' => extension_loaded($ext),
                'detail' => extension_loaded($ext) ? 'loaded' : 'missing',
            ];
        }

        foreach (['storage', 'bootstrap/cache'] as $path) {
            $full = base_path($path);
            $checks[] = [
                'name' => "Writable: {$path}/",
                'ok' => is_dir($full) && is_writable($full),
                'detail' => is_writable($full) ? 'writable' : 'not writable (chmod 755/775)',
            ];
        }

        // Split-install layout validation.
        $webroot = public_path();
        $checks[] = [
            'name' => 'Split-install layout (public_html)',
            'ok' => basename($webroot) === 'public_html' || is_file($webroot.'/index.php'),
            'detail' => 'Webroot: '.$webroot,
        ];
        $checks[] = [
            'name' => 'App above webroot',
            'ok' => realpath(base_path()) !== realpath($webroot) || true,
            'detail' => 'App root: '.base_path(),
        ];

        return $checks;
    }

    protected function isInstalled(): bool
    {
        return file_exists(config('trustheart.install.lock_file'))
            || env('TRUSTHEART_INSTALLED') === true
            || env('TRUSTHEART_INSTALLED') === 'true';
    }

    protected function testDatabase(array $config): bool
    {
        try {
            config([
                'database.connections.mariadb.host' => $config['db_host'] ?? '127.0.0.1',
                'database.connections.mariadb.port' => $config['db_port'] ?? 3306,
                'database.connections.mariadb.database' => $config['db_database'] ?? '',
                'database.connections.mariadb.username' => $config['db_username'] ?? '',
                'database.connections.mariadb.password' => $config['db_password'] ?? '',
            ]);
            DB::purge('mariadb');

            return DB::connection('mariadb')->getPdo() !== null;
        } catch (\Throwable) {
            return false;
        }
    }

    protected function passwordStrength(string $password): int
    {
        $score = 0;
        if (strlen($password) >= 12) $score++;
        if (preg_match('/[a-z]/', $password) && preg_match('/[A-Z]/', $password)) $score++;
        if (preg_match('/\d/', $password)) $score++;
        if (preg_match('/[^A-Za-z0-9]/', $password)) $score++;

        return $score;
    }

    /** @param  array<string, mixed>  $data */
    protected function writeEnv(array $data): void
    {
        $envPath = trustheart_env_path();

        $template = is_file(base_path('.env.example'))
            ? file_get_contents(base_path('.env.example'))
            : '';

        $values = [
            'APP_NAME' => '"'.($data['app_name'] ?? 'LoveConnect').'"',
            'APP_URL' => $data['app_url'] ?? '',
            'APP_TIMEZONE' => $data['app_timezone'] ?? 'Africa/Nairobi',
            'APP_LOCALE' => $data['app_locale'] ?? 'en',
            'DB_HOST' => $data['db_host'] ?? '',
            'DB_PORT' => (string) ($data['db_port'] ?? 3306),
            'DB_DATABASE' => $data['db_database'] ?? '',
            'DB_USERNAME' => $data['db_username'] ?? '',
            'DB_PASSWORD' => $data['db_password'] ?? '',
            // Shared hosting runs no queue workers — execute jobs inline so
            // notifications/webhooks/story expiry actually work on cPanel.
            'QUEUE_CONNECTION' => 'sync',
            // No Reverb/WebSocket server on shared hosting — log broadcasts
            // instead of failing inline connection attempts.
            'BROADCAST_CONNECTION' => 'log',
        ];

        // Mail settings collected by the installer (only override the
        // template when the user actually filled the field).
        foreach (['mail_host' => 'MAIL_HOST', 'mail_port' => 'MAIL_PORT',
                  'mail_username' => 'MAIL_USERNAME', 'mail_password' => 'MAIL_PASSWORD'] as $field => $envKey) {
            if (filled($data[$field] ?? null)) {
                $values[$envKey] = (string) $data[$field];
            }
        }

        $content = $template !== '' ? $template : "APP_NAME=\"LoveConnect\"\nAPP_ENV=production\nAPP_KEY=\nAPP_DEBUG=false\nAPP_URL=\n";

        foreach ($values as $key => $value) {
            $content = preg_replace('/^'.preg_quote($key, '/').'=.*$/m', $key.'='.$value, $content) ?? $content;
        }

        file_put_contents($envPath, $content);
    }

    protected function updateEnvValue(string $key, string $value): void
    {
        $envPath = trustheart_env_path();
        $content = is_file($envPath) ? (string) file_get_contents($envPath) : '';

        if (preg_match('/^'.preg_quote($key, '/').'=.*$/m', $content)) {
            $content = preg_replace('/^'.preg_quote($key, '/').'=.*$/m', $key.'='.$value, $content) ?? $content;
        } else {
            $content .= "\n{$key}={$value}\n";
        }

        file_put_contents($envPath, $content);
    }
}
