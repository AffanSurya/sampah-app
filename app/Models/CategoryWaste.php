<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoryWaste extends Model
{
    use HasFactory;

    protected $table = 'category_waste';

    protected $fillable = [
        'name',
        'price_per_kg',
        'type'
    ];

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
