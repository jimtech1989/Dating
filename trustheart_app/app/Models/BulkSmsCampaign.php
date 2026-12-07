<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BulkSmsCampaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'body',
        'provider',
        'recipients_csv_path',
        'segment',
        'audience_count',
        'status',
        'scheduled_at',
        'started_at',
        'finished_at',
        'sent_count',
        'failed_count',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'segment' => 'array',
            'scheduled_at' => 'datetime',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }
}
