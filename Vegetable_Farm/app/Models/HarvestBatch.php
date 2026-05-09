<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HarvestBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'vegetable_id',
        'batch_code',
        'harvest_date',
        'quality_status',
    ];

    protected $casts = [
        'harvest_date' => 'date',
    ];

    public function vegetable()
    {
        return $this->belongsTo(Vegetable::class, 'vegetable_id');
    }

    public function stockIns()
    {
        return $this->hasMany(StockIn::class, 'batch_id');
    }
}