<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\budget_deductions as Authenticatable;

class budget_deductions extends Model 
{
	use Notifiable;
    protected $fillable = [
        'department_id',
        'trip_id',
        'amount_deducted',
        'deduction_date',
    ];
}



