<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Pilgrim extends Model
{
    public const STATUS_PENDING = 'en_attente';
    public const STATUS_CONFIRMED = 'confirme';

    protected $fillable = [
        'token',
        'pilgrim_number',
        'nom',
        'prenom',
        'date_naissance',
        'telephone',
        'doyenne_id',
        'paroisse_id',
        'maladie_allergie',
        'photo',
        'status',
    ];

    protected $casts = [
        'date_naissance' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function (Pilgrim $pilgrim) {
            if (empty($pilgrim->token)) {
                $pilgrim->token = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'token';
    }

    public function doyenne(): BelongsTo
    {
        return $this->belongsTo(Doyenne::class);
    }

    public function paroisse(): BelongsTo
    {
        return $this->belongsTo(Paroisse::class);
    }

    public function tshirtOrders(): HasMany
    {
        return $this->hasMany(TshirtOrder::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function getFullNameAttribute(): string
    {
        return strtoupper($this->nom) . ' ' . $this->prenom;
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? Storage::url($this->photo) : null;
    }

    public function isConfirmed(): bool
    {
        return $this->status === self::STATUS_CONFIRMED;
    }

    /**
     * Confirme le pèlerin et lui attribue son numéro (JDJ27-00001, ...).
     * Sans effet si le numéro existe déjà.
     */
    public function confirm(): void
    {
        DB::transaction(function () {
            $pilgrim = static::whereKey($this->getKey())->lockForUpdate()->first();

            if ($pilgrim->pilgrim_number) {
                $this->refresh();
                return;
            }

            $prefix = config('jdj.pilgrim_prefix');

            $last = static::whereNotNull('pilgrims.pilgrim_number')
                ->lockForUpdate()
                ->selectRaw('MAX(CAST(SUBSTRING(pilgrims.pilgrim_number, ?) AS UNSIGNED)) as last_number', [strlen($prefix) + 1])
                ->value('last_number');

            $pilgrim->update([
                'pilgrim_number' => $prefix . str_pad((int) $last + 1, 5, '0', STR_PAD_LEFT),
                'status' => self::STATUS_CONFIRMED,
            ]);

            $this->refresh();
        });
    }
}