<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'category',
    'description',
    'unit',
    'stock_quantity',
    'cost_price',
    'selling_price',
    'is_active',
])]
class VenueProduct extends Model
{
    protected function casts(): array
    {
        return [
            'stock_quantity' => 'integer',
            'cost_price' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}
