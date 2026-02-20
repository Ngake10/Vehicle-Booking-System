<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\trip_costs as Authenticatable;

class trip_costs extends Model 
{
	use Notifiable;
        // Fields that are mass assignable
        protected $fillable = [
            'trip_id',
            'trip_purpose',
            'destination',
            'manager_email',
            'passenger_count',
            'vehicle_id',
            'make',
            'model',
            'registration_number',
            'distance_km',
            'fuel_efficiency',
            'total_fuel_cost',
            'total_maintenance_cost',
            'total_cost',
        ];
}



