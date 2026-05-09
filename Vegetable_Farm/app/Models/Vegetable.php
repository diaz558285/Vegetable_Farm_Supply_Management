<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vegetable extends Model
{
    use HasFactory;

    protected $fillable = [
        'vegetable_code',
        'vegetable_name',
        'unit',
        'description',
    ];

    public function harvestBatches()
    {
        return $this->hasMany(HarvestBatch::class, 'vegetable_id');
    }

    public function stockIns()
    {
        return $this->hasMany(StockIn::class, 'vegetable_id');
    }

    public function stockOuts()
    {
        return $this->hasMany(StockOut::class, 'vegetable_id');
    }

    public function inventory()
    {
        return $this->hasOne(Inventory::class, 'vegetable_id');
    }

    public function priceHistories()
    {
        return $this->hasMany(PriceHistory::class, 'vegetable_id');
    }

    public function currentPrice()
    {
        return $this->priceHistories()
            ->whereDate('effective_date', '<=', now())
            ->orderBy('effective_date', 'desc')
            ->first();
    }
}