<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customization extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_type',
        'product_id',
        'color',
        'uploaded_image',
        'image_settings',
        'text_content',
        'font_size',
        'text_color',
        'effect',
        'effect_price',
        'preview_image',
    ];

    protected function casts(): array
    {
        return [
            'image_settings' => 'array',
            'effect_price' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getProductAttribute()
    {
        return match ($this->product_type) {
            'deck' => Deck::find($this->product_id),
            'wheel' => Wheel::find($this->product_id),
            'griptape' => Griptape::find($this->product_id),
            default => null,
        };
    }

    public function getTotalCustomizationPriceAttribute(): float
    {
        return (float) $this->effect_price;
    }
}
