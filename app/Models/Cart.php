<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
     protected $guarded  = [];

     public function cartItem(){
        return $this->hasMaany( CartItem::class , 'cart_id');
     }
}
