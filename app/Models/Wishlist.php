<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    protected  $guarded = [];


        // Wishlist belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Wishlist belongs to a product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Wishlist may belong to a product variation
    public function variation()
    {
        return $this->belongsTo(ProductVariation::class, 'product_variation_id');
    }

}
