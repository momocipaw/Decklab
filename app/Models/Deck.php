<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deck extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sku',
        'size',
        'price',
        'stock',
        'length',
        'width',
        'wheelbase',
        'nose',
        'tail',
        'description',
        'image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'size' => 'decimal:2',
            'price' => 'decimal:2',
            'length' => 'decimal:3',
            'width' => 'decimal:3',
            'wheelbase' => 'decimal:3',
            'nose' => 'decimal:3',
            'tail' => 'decimal:3',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }
}
