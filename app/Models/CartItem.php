<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'product_type',
        'product_id',
        'customization_id',
        'quantity',
        'unit_price',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
        ];
    }

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function customization()
    {
        return $this->belongsTo(Customization::class);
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

    public function getTotalPriceAttribute(): float
    {
        $customPrice = $this->customization ? $this->customization->total_customization_price : 0;
        return ($this->unit_price + $customPrice) * $this->quantity;
    }
}
