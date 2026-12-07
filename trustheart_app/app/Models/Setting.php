<?php

namespace App\Models;

use App\Support\Secrets;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'group',
        'is_encrypted',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'array',
            'is_encrypted' => 'boolean',
        ];
    }

    /** Get a setting value with decryption of secrets. */
    public static function read(string $key, mixed $default = null): mixed
    {
        $setting = static::query()->where('key', $key)->first();

        if ($setting === null) {
            return $default;
        }

        if ($setting->is_encrypted) {
            return Secrets::decryptValue($setting->value['secret'] ?? null);
        }

        return $setting->value;
    }

    /** Persist a setting; secrets are encrypted at rest. */
    public static function write(string $key, mixed $value, string $group = 'general', bool $encrypt = false): static
    {
        return static::query()->updateOrCreate(
            ['key' => $key],
            [
                'value' => $encrypt ? ['secret' => Secrets::encryptValue((string) $value)] : ['data' => $value],
                'group' => $group,
                'is_encrypted' => $encrypt,
            ]
        );
    }
}
