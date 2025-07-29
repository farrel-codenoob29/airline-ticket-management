<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Airport extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'city',
        'country',
    ];

    public function departures()
    {
        return $this->hasMany(Flight::class, 'from_airport_id');
    }

    public function arrivals()
    {
        return $this->hasMany(Flight::class, 'to_airport_id');
    }
}
