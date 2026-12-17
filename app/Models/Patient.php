<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable ;
use Laravel\Sanctum\HasApiTokens;

class Patient extends  Authenticatable
{
     use HasApiTokens;

protected $fillable = [
'first_name',
'last_name',
'phone',
'email',
'password',
'date_of_birth',
'gender',
'address'
];
 protected $hidden = ['password'];
 public function appointments(){
return $this->hasMany(Appointment::class);
    }
}
