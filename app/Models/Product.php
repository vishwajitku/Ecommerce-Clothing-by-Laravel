<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded  = [];

    protected $casts = [
        'badges' => 'array',
    ];

    public function multiImage(){
        return $this->hasMany(MultiImage::class , 'product_id');
    }

    public function category(){
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function subcategory(){
        return $this->belongsTo(Subcategory::class, 'subcategory_id');
    }

    public function variations(){
        return $this->hasMany(ProductVariation::class , 'product_id');
    }


    public function reviews(){
        return $this->hasMany(Review::class);
    }


    public function scopeBaseShop($query){
    return $query
        ->withAvg('reviews', 'review')
        ->withCount('reviews')
        ->where('status', 'active');
    }
}
