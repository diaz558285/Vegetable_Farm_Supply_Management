<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockIn extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'vegetable_id',
        'batch_id',
        'quantity',
        'date_recorded',
    ];

    protected $casts = [
        'date_recorded' => 'date',
        'quantity' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vegetable()
    {
        return $this->belongsTo(Vegetable::class, 'vegetable_id');
    }

    public function batch()
    {
        return $this->belongsTo(HarvestBatch::class, 'batch_id');
    }
}