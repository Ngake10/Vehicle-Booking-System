<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\inquiries as Authenticatable;

class inquiries extends Model 
{
	use Notifiable;
    protected $fillable = ['name','email','phone','message'];
}



