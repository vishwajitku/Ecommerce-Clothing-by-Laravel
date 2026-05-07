<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\AttributeValue;
use App\Models\Attribute;
use App\Models\ProductVariation;
use App\Models\ProductVariationValue;

class ProductVariationController extends Controller
{
    public function index(){
        
        $variations = ProductVariation::with('values.attribute' , 'product')->latest()->get();
        return view('backend.product_variations.index' , compact('variations' ));

    }

    public function add(){
        $attributes = Attribute::with('values')->get();
        $products = Product::latest()->get();
        return view('backend.product_variations.product_variations_add' , compact('products','attributes'));
    }

    public function store(Request $request){
        $request->validate([
        'product_id' => 'required|exists:products,id',
        'attributes' => 'required|array',
        'price' => 'required|numeric',
        'stock'  => 'required|numeric'
       ]);


     
     $attributeValuesArrays = array_values($request->input('attributes'));
     $combinations = $this->generateCombinations($attributeValuesArrays);



        foreach ($combinations as $combo) {
            
        // not adding the already variations
            $exists = ProductVariation::where('product_id', $request->product_id)
                ->whereHas('variationValues', function ($q) use ($combo) {
                    $q->whereIn('attribute_value_id', $combo);
                }, '=', count($combo))
                ->exists();

            if ($exists) {
                continue;
            }

            // Create variation
            $variation = ProductVariation::create([
                'product_id' => $request->product_id,
                'price' => $request->price,
                'stock' => $request->stock,
            ]);

            // Save values
            foreach ($combo as $valueId) {
                ProductVariationValue::create([
                    'product_variation_id' => $variation->id,
                    'attribute_value_id' => $valueId,
                ]);
            }
        }




     $notification = [
        'alert-type' => 'success',
        'message' => 'Product variation added successfully'
    ];
    return redirect()->route('product.variations.index')->with($notification);
      
    }


  // helper function
  private function generateCombinations(array $arrays){
    $result = [[]];

    foreach ($arrays as $values) {
        $temp = [];
        foreach ($result as $res) {
            foreach ($values as $value) {
                $temp[] = array_merge($res, [$value]);     
            }
        }
        $result = $temp;
    }

    return $result;

}



    public function edit($id){ 
        $variation = ProductVariation::with('variationValues.attributeValue' , 'product')->findOrFail($id);
        return response()->json($variation);
    }


    public function update(Request $request){
      
      $id = $request->variation_id;
      $request->validate([
        'variation_id' => 'required|exists:product_variations,id',
        'price' => 'required|numeric',
        'stock' => 'required|numeric',
    ]);

        $variation = ProductVariation::findOrFail($request->variation_id);

        $variation->update([
                'price' => $request->price,
                'stock' => $request->stock,
            ]);

     $notification = [
        'alert-type' => 'success',
        'message' => 'Product variation Updated'
    ];

return redirect()->to($request->input('redirect_to', route('product.variations.index')))
                 ->with($notification);
      
    }


    public function destroy($id){
     
            $variation = ProductVariation::findOrFail($id);
    // This automatically deletes all related product_variation_values
      $variation->delete();

         $notification = [
        'alert-type' => 'success',
        'message' => 'Product variation Deleted'
      ];

       return redirect()->back()->with($notification);
    
    }


}
