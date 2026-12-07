<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Admin-banned IP row (F-SEC2 hardening): checked by BlockExploitProbes
 * on every request; optional expiry for temporary blocks.
 */
class IpBlock extends Model
{
    protected $fillable = ['ip', 'reason', 'tenant_id', 'active', 'expires_at'];

    protected function casts(): array
    {
        return ['active' => 'boolean', 'expires_at' => 'datetime'];
    }
}
