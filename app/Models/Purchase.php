<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_number',
        'supplier_id',
        'purchase_date',
        'total_cost',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
            'total_cost'    => 'decimal:2',
        ];
    }

    // ── Auto-generate purchase number ─────────────────────────────

    protected static function booted(): void
    {
        static::creating(function (Purchase $purchase) {
            if (empty($purchase->purchase_number)) {
                $purchase->purchase_number = static::generatePurchaseNumber();
            }
        });

        // Handle stock adjustments when status changes
        static::updating(function (Purchase $purchase) {
            $originalStatus = $purchase->getOriginal('status');
            $newStatus = $purchase->status;

            if ($originalStatus === $newStatus) {
                return;
            }

            // Status changed TO 'received' → add stock
            if ($newStatus === 'received' && $originalStatus !== 'received') {
                $purchase->adjustStock('add');
            }

            // Status changed FROM 'received' to something else → remove stock
            if ($originalStatus === 'received' && $newStatus !== 'received') {
                $purchase->adjustStock('subtract');
            }
        });

        // Subtract stock if a received purchase is deleted
        static::deleted(function (Purchase $purchase) {
            if ($purchase->status === 'received') {
                $purchase->adjustStock('subtract');
            }
        });
    }

    /**
     * Generate a unique purchase number: PUR-YYYYMMDD-XXX
     */
    public static function generatePurchaseNumber(): string
    {
        $today = now()->format('Ymd');
        $prefix = "PUR-{$today}-";

        $lastNumber = static::where('purchase_number', 'like', "{$prefix}%")
            ->orderBy('purchase_number', 'desc')
            ->value('purchase_number');

        if ($lastNumber) {
            $sequence = (int) substr($lastNumber, -3) + 1;
        } else {
            $sequence = 1;
        }

        return $prefix . str_pad($sequence, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Add or subtract stock for all items in this purchase.
     */
    public function adjustStock(string $direction): void
    {
        foreach ($this->items as $item) {
            $product = $item->product;
            if (!$product) {
                continue;
            }

            if ($direction === 'add') {
                $product->increment('stock', $item->quantity);
            } else {
                $product->decrement('stock', $item->quantity);
            }
        }
    }

    /**
     * Recalculate total_cost from all items.
     */
    public function recalculateTotal(): void
    {
        $this->total_cost = $this->items()->sum('subtotal');
        $this->saveQuietly();
    }

    // ── Relationships ─────────────────────────────────────────────

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function items()
    {
        return $this->hasMany(PurchaseItem::class);
    }

    // ── Accessors ─────────────────────────────────────────────────

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending'   => 'Menunggu',
            'received'  => 'Diterima',
            'cancelled' => 'Dibatalkan',
            default     => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending'   => 'warning',
            'received'  => 'success',
            'cancelled' => 'danger',
            default     => 'gray',
        };
    }
}
