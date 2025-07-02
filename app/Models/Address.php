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
}
