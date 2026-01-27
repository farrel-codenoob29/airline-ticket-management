<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'user_id',
        'flight_id',
        'passenger_title',
        'passenger_name',
        'passenger_email',
        'seat_number',
        'status',
        'payment_status',
        'payment_method',
        'payment_proof',
        'payment_expires_at',
        'paid_at',
        'ticket_class',
        'total_price',
    ];

    public function flight()
    {
        return $this->belongsTo(Flight::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
