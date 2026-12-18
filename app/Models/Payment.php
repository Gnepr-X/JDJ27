<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    public const TYPE_REGISTRATION = 'inscription';
    public const TYPE_TSHIRT = 'tshirt';

    public const STATUS_PENDING = 'en_attente';
    public const STATUS_VALIDATED = 'valide';
    public const STATUS_REJECTED = 'rejete';

    protected $fillable = [
        'pilgrim_id',
        'tshirt_order_id',
        'type',
        'method',
        'amount',
        'proof',
        'status',
        'validated_at',
    ];

    protected $casts = [
        'validated_at' => 'datetime',
    ];

    public function pilgrim(): BelongsTo
    {
        return $this->belongsTo(Pilgrim::class);
    }

    public function tshirtOrder(): BelongsTo
    {
        return $this->belongsTo(TshirtOrder::class);
    }

    public function getMethodLabelAttribute(): string
    {
        return config("jdj.payment_methods.{$this->method}.label", $this->method);
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->type === self::TYPE_REGISTRATION ? 'Inscription' : 'T-shirt';
    }

    public function hasProof(): bool
    {
        return (bool) $this->proof;
    }

    public function isValidated(): bool
    {
        return $this->status === self::STATUS_VALIDATED;
    }

    /**
     * Un paiement ne peut être validé ou rejeté que s'il est en attente
     * ET que le pèlerin a envoyé une preuve.
     */
    public function canBeReviewed(): bool
    {
        return $this->status === self::STATUS_PENDING && $this->hasProof();
    }
}