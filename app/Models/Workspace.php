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
        'plan_ends_at',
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
            'plan_ends_at' => 'datetime',
            'telegram_connected' => 'boolean',
            'telegram_connected_at' => 'datetime',
            'google_sheet_auto_sync' => 'boolean',
        ];
    }

        public function isTrial(): bool
    {
        return $this->plan_id === 'free-trial';
    }

    /** Tanggal paket berakhir: akhir trial atau akhir periode yang sudah dibayar. */
    public function accessEndsAt()
    {
        return $this->isTrial() ? $this->trial_ends_at : $this->plan_ends_at;
    }

    /** Dipakai web dan whitelist bot: paket boleh dipakai sekarang atau tidak. */
    public function isActive(): bool
    {
        $endsAt = $this->accessEndsAt();

        return $endsAt !== null && $endsAt->isFuture();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}