<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    /** @use HasFactory<\Database\Factories\OrderItemFactory> */
    use HasFactory;

    protected $fillable = [
        'waste_order_id',
        'category',
        'weight',
        'nasabah_points',
        'petugas_points'
    ];

    public function wasteOrder(): BelongsTo
    {
        return $this->belongsTo(WasteOrder::class);
    }
}
