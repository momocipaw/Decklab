<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_type',
        'product_id',
        'quantity',
        'unit_price',
        'customization_price',
        'customization_data',
        'total_price',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'customization_price' => 'decimal:2',
            'total_price' => 'decimal:2',
            'customization_data' => 'array',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function customization()
    {
        return $this->hasOne(ItemCustomization::class);
    }

    public function getProductAttribute()
    {
        return match ($this->product_type) {
            'deck' => Deck::find($this->product_id),
            'wheel' => Wheel::find($this->product_id),
            'truck' => Truck::find($this->product_id),
            'griptape' => Griptape::find($this->product_id),
            default => null,
        };
    }

    public function getProductNameAttribute(): string
    {
        $product = $this->product;
        return $product ? $product->name : 'Unknown Product';
    }
}
