<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class admin extends Authenticatable
{
    protected $fillable = ["name" , "email" , "password" , "gender" , "permisstion"] ;

    protected $hidden = ["password"] ;

      protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }





    public function setPermisstionAttribute($per){
        return $this->attributes['permisstion'] = implode("+" , $per) ;
    }


    public function getPermisstionAttribute($per){
        return explode("+" , $per) ;
    }
}
