<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'street',
        'rt',
        'rw',
        'district',
        'city',
        'province',
        'postal_code',
        'notes',
        'latitude',
        'longitude'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function wasteOrder(): HasMany
    {
        return $this->hasMany(WasteOrder::class);
    }

    // Accessor untuk mendapatkan alamat lengkap
    public function getFullAddressAttribute(): string
    {
        $parts = array_filter([
            $this->street,
            "RT {$this->rt}",
            "RW {$this->rw}",
            $this->district,
            $this->city,
            $this->province,
            $this->postal_code
        ]);
        
        return implode(', ', $parts);
    }
}
