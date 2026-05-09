<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PriceHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'vegetable_id',
        'user_id',
        'price_per_unit',
        'effective_date',
    ];

    protected $casts = [
        'effective_date' => 'date',
        'price_per_unit' => 'decimal:2',
    ];

    public function vegetable()
    {
        return $this->belongsTo(Vegetable::class, 'vegetable_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}