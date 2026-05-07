<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $guarded = [];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function product(){
        return $this->belongsTo(Product::class);
    }

    public function checkedlike(){
        return $this->hasMany(LikeOrDislike::class)->where('like' , 1);
    }

    public function checkeddislike(){
        return $this->hasMany(LikeOrDislike::class)->where('dislike' , 1);
    }
}
