<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Booking;

class Service extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'status'
    ];

    public function bookings(){
        return $this->hasMany(Booking::class);
    }
}
