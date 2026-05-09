<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'contact_number',
        'address',
        'position',
        'date_hired',
        'status',
    ];

    protected $casts = [
        'date_hired' => 'date',
    ];

    public function user()
    {
        return $this->hasOne(User::class, 'employee_id');
    }

    public function harvestBatches()
    {
        return $this->hasMany(HarvestBatch::class, 'employee_id');
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }
}