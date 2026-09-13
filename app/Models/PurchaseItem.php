<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class PurchaseItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_id',
        'product_type',
        'product_id',
        'quantity',
        'unit_cost',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'quantity'  => 'integer',
            'unit_cost' => 'decimal:2',
            'subtotal'  => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (PurchaseItem $item) {
            $item->purchase->recalculateTotal();
        });

        static::deleted(function (PurchaseItem $item) {
            $item->purchase->recalculateTotal();
        });
    }

    // ── Relationships ─────────────────────────────────────────────

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    public function product(): MorphTo
    {
        return $this->morphTo();
    }

    // ── Accessors ─────────────────────────────────────────────────

    /**
     * Human-readable product type label.
     */
    public function getProductTypeLabelAttribute(): string
    {
        return match ($this->product_type) {
            'App\Models\Deck'     => 'Deck',
            'App\Models\Wheel'    => 'Wheel',
            'App\Models\Truck'    => 'Truck',
            'App\Models\Griptape' => 'Griptape',
            default               => class_basename($this->product_type),
        };
    }
}
