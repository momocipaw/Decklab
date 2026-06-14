<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemCustomization extends Model
{
    protected $fillable = [
        'order_item_id',
        'base_color',
        'uploaded_image',
        'offset_x',
        'offset_y',
        'scale',
        'rotation',
        'repeat',
        'text_content',
        'font_size',
        'text_color',
        'effect',
        'effect_price',
    ];

    protected function casts(): array
    {
        return [
            'repeat'       => 'boolean',
            'effect_price' => 'decimal:2',
        ];
    }

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }
}
