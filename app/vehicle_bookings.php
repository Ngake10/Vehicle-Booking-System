<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\consumables as Authenticatable;

class vehicle_bookings extends Model 
{
	use Notifiable;
    protected $fillable = [
        'trip_id',
        'vehicle_id',
        'booking_status',
        'suggestion_reason',
        'approval_date',
    ];
}



