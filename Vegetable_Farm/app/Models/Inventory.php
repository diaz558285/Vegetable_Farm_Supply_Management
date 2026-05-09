<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $table = 'inventories';

    protected $fillable = [
        'vegetable_id',
        'current_stock',
    ];

    protected $casts = [
        'current_stock' => 'decimal:2',
    ];

    public function vegetable()
    {
        return $this->belongsTo(Vegetable::class, 'vegetable_id');
    }

    // Check if stock is low
    public function isLowStock(): bool
    {
        return $this->current_stock < 10;
    }

    // Get available stock
    public function getAvailableStock()
    {
        return $this->current_stock;
    }
}