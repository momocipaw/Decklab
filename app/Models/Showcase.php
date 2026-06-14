<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Showcase extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customer_id',
        'submitted_by',
        'title',
        'image',
        'description',
        'likes',
        'is_featured',
        'is_approved',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_approved' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the display name of whoever uploaded this showcase.
     */
    public function getUploaderNameAttribute(): string
    {
        if ($this->customer) {
            return $this->customer->name;
        }

        if ($this->submitted_by) {
            return $this->submitted_by;
        }

        if ($this->user) {
            return $this->user->name . ' (Admin)';
        }

        return 'Anonymous';
    }

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopePending($query)
    {
        return $query->where('is_approved', false);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
