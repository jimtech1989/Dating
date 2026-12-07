<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Security configuration row (F-SEC2): every hardening knob is a DB row,
 * admin-editable and audit-revisioned — zero-hardcode policy applies.
 */
class SecuritySetting extends Model
{
    protected $fillable = ['tenant_id', 'key', 'value', 'description'];
}
