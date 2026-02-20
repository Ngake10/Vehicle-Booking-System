<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\components as Authenticatable;

class vehicles extends Model 
{
	use Notifiable;
       // Fields that can be mass assigned
       protected $fillable = [
        'registration_number',
        'make',
        'model',
        'year',
        'passenger_capacity',
        'fuel_efficiency',
        'maintenance_cost_per_km',
        'availability',
    ];
}



