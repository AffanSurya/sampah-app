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
        'waste_item_is',
        'weight'
    ];

    public function wasteOrder(): BelongsTo
    {
        return $this->belongsTo(WasteOrder::class);
    }
    public function wasteItem(): BelongsTo
    {
        return $this->belongsTo(WasteItem::class);
    }
}
