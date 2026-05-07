<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariationValue extends Model
{
        protected $guarded  = [];

        public function attributeValue(){
             return $this->belongsTo(AttributeValue::class);   
        }

        
}
