<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ["name" , "price" , "sale" , "count"] ;




    public function image(){

       return  $this->hasMany(Image::class) ;
    }
}
