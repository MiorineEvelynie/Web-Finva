<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Workspace extends Model
{
    protected $fillable = [
        'user_id',
        'plan_id',
        'plan_name',
        'billing',
        'trial_ends_at',
        'bot_username',
        'telegram_user_id',
        'telegram_connected',
        'telegram_connected_at',
        'google_sheet_url',
        'google_sheet_name',
        'google_sheet_auto_sync',
    ];

    protected function casts(): array
    {
        return [
            'trial_ends_at' => 'datetime',
            'telegram_connected' => 'boolean',
            'telegram_connected_at' => 'datetime',
            'google_sheet_auto_sync' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}