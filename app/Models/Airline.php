<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Airline extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'country',
        'capacity_economy',
        'capacity_business',
        'capacity_first_class',
        'total_capacity',
    ];

    public function flights()
    {
        return $this->hasMany(Flight::class);
    }
}
