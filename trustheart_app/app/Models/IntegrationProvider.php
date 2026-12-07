<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;

/**
 * Provider registry row (F-CAP-013 / F-WA-010 / F-HARD-009/010): kind =
 * captcha|whatsapp|sms|email|ai|payment. Credentials stored ENCRYPTED.
 */
class IntegrationProvider extends Model
{
    protected $fillable = ['tenant_id', 'kind', 'driver', 'enabled', 'credentials', 'config'];

    protected $hidden = ['credentials'];

    protected function casts(): array
    {
        return ['enabled' => 'boolean', 'config' => 'array'];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /** Decrypted credentials — never logged (F-SEC2-002). */
    public function credentialsArray(): array
    {
        try {
            return (array) json_decode((string) Crypt::decryptString((string) $this->credentials), true);
        } catch (\Throwable) {
            return [];
        }
    }

    public function putCredentials(array $credentials): void
    {
        $this->forceFill([
            'credentials' => Crypt::encryptString(json_encode($credentials)),
        ])->save();
    }
}
