<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\trip_requests as Authenticatable;

class trip_requests extends Model 
{
	use Notifiable;
        // Fields that are mass assignable
        protected $fillable = [
            'trip_id',
            'supervisor_id',
            'department_id',
            'trip_purpose',
            'from_location',
            'return_date',
            'vehicle_description',
            'destination',
            'passenger_count',
            'distance_km',
            'request_date',
            'status',
            'cost',
            'updated_at',
            'created_at'
        ];
}



