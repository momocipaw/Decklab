<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'customer_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'status',
        'subtotal',
        'shipping_cost',
        'total',
        'payment_method',
        'bank_destination',
        'payment_status',
        'shipping_address',
        'shipping_zone',
        'destination_city_id',
        'courier',
        'shipping_service',
        'shipping_etd',
        'delivery_notes',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    /**
     * Generate a unique order number: DL-YYYYMMDD-XXXX
     */
    public static function generateOrderNumber(): string
    {
        $prefix = 'DL-' . now()->format('Ymd') . '-';
        $lastOrder = self::where('order_number', 'like', $prefix . '%')
            ->orderBy('order_number', 'desc')
            ->first();

        if ($lastOrder) {
            $lastNumber = (int) substr($lastOrder->order_number, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return $prefix . $newNumber;
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format($this->total, 0, ',', '.');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Pembayaran',
            'confirmed' => 'Pembayaran Dikonfirmasi',
            'in_production' => 'Dalam Produksi',
            'quality_check' => 'Quality Check',
            'packing' => 'Packing',
            'shipped' => 'Dikirim',
            'delivered' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'warning',
            'confirmed' => 'info',
            'in_production' => 'primary',
            'quality_check' => 'info',
            'packing' => 'info',
            'shipped' => 'success',
            'delivered' => 'success',
            'cancelled' => 'danger',
            default => 'gray',
        };
    }

    public function getBankInfoAttribute(): array
    {
        return match ($this->bank_destination) {
            'mandiri' => [
                'name' => 'Bank Mandiri',
                'account_number' => '1370-0123-4567-89',
                'account_name' => 'PT. DeckLab Indonesia',
            ],
            'bca' => [
                'name' => 'Bank BCA',
                'account_number' => '012-345-6789',
                'account_name' => 'PT. DeckLab Indonesia',
            ],
            'bri' => [
                'name' => 'Bank BRI',
                'account_number' => '0987-01-012345-56-7',
                'account_name' => 'PT. DeckLab Indonesia',
            ],
            default => [
                'name' => 'Bank Transfer',
                'account_number' => '-',
                'account_name' => 'PT. DeckLab Indonesia',
            ],
        };
    }

    // Relationships
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment()
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }
}
