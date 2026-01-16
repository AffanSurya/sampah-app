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
        'category_waste_id',
        'weight',
        'nasabah_saldo',

    ];

    public function wasteOrder(): BelongsTo
    {
        return $this->belongsTo(WasteOrder::class);
    }

    public function categoryWaste(): BelongsTo
    {
        return $this->belongsTo(CategoryWaste::class);
    }
}
