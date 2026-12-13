<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    public const METHODS = [
        'card' => 'Credit / Debit Card',
        'bank_transfer' => 'Bank Transfer (Virtual Account)',
        'ewallet' => 'E-Wallet / QRIS',
    ];

    protected $fillable = [
        'user_id',
        'reference',
        'plan_id',
        'billing',
        'amount',
        'method',
        'status',
        'period_starts_at',
        'period_ends_at',
    ];

    protected function casts(): array
    {
        return [
            'period_starts_at' => 'datetime',
            'period_ends_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function planName(): string
    {
        return config("plans.{$this->plan_id}.name", $this->plan_id);
    }

    public function methodName(): string
    {
        return self::METHODS[$this->method] ?? $this->method;
    }
}