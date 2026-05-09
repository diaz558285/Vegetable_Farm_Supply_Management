<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_code',
        'customer_name',
        'customer_type',
        'address',
        'contact_number',
    ];

    public function stockOuts()
    {
        return $this->hasMany(StockOut::class, 'customer_id');
    }
}