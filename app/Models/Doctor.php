<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable ;
use laravel\Sanctum\HasApiTokens;
class Doctor extends Authenticatable
{
    use HasApiTokens;
          protected $fillable=[
'specialization_id',
'first_name',
'last_name',
'phone',
'email',
'password',
'specialization_id'
    ];
    protected $hidden = ['password'];
    protected $attributes=[
'is_active'=>true,
    ];
protected function casts():array
{
    return[
        'password'=>'hashed',
        'is_active'=>'boolean'
    ];
}
    public function specialization(){
return $this->belongsTo(Specialization::class);
    }
     public function appointments(){
return $this->hasMany(Appointment::class);
    }
}
