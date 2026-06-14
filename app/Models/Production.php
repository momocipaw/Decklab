<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Production extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'order_item_id',
        'status',
        'assigned_to',
        'notes',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'queued' => 'Antrian',
            'printing' => 'Printing',
            'drying' => 'Pengeringan',
            'assembly' => 'Perakitan',
            'quality_check' => 'Quality Check',
            'done' => 'Selesai',
            'rejected' => 'Ditolak',
            default => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'queued' => 'gray',
            'printing' => 'warning',
            'drying' => 'info',
            'assembly' => 'primary',
            'quality_check' => 'info',
            'done' => 'success',
            'rejected' => 'danger',
            default => 'gray',
        };
    }
}
