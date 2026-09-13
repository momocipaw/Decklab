<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'order_id',
        'order_number',
        'subject',
        'message',
        'status',
        'admin_notes',
    ];

    /**
     * Status labels in Indonesian.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'open'      => 'Menunggu Tinjauan',
            'in_review' => 'Sedang Ditinjau',
            'resolved'  => 'Terselesaikan',
            'closed'    => 'Ditutup',
            default     => ucfirst($this->status),
        };
    }

    /**
     * Status badge color class (Tailwind).
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'open'      => 'bg-amber-100 text-amber-800',
            'in_review' => 'bg-blue-100 text-blue-800',
            'resolved'  => 'bg-green-100 text-green-800',
            'closed'    => 'bg-gray-100 text-gray-800',
            default     => 'bg-gray-100 text-gray-800',
        };
    }

    // ── Relationships ──────────────────────────────────────────────────────────

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
