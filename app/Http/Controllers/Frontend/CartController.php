<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Wishlist;
use App\Models\Cart;
use App\Models\ProductVariation;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\GeneralPagesContent;


class CartController extends Controller
{
     public function AddCart(Request $request){

           $request->validate([
                   'product_id'   => 'required|exists:products,id',
                   'variation_id' => 'nullable|exists:product_variations,id',
                   'qty'          => 'required|integer|min:1'
           ]);



        //1.  checking if the user logeed in 
          $user = auth()->user();
          if(!$user){
                 return response()->json(['status' => 'login', 'message' => 'Login first']);
          }


           // 2. Get or create cart (ONE source of truth)
                $cart = Cart::firstOrCreate([
                    'user_id' => $user->id
                ]);

           // 3. Find cart item (product + variation)
                $cartItem = CartItem::where([
                    'cart_id' => $cart->id,
                    'product_id' => $request->product_id,
                    'product_variation_id' => $request->variation_id
                ])->first();    

                
                
             if ($cartItem) {
                    // 4. Increase qty correctly
                    $cartItem->qty += $request->qty;
                    $cartItem->save();
             } else {

                    // 5. Resolve price
                    if ($request->variation_id) {
                         $variation = ProductVariation::where('id', $request->variation_id)
                            ->where('product_id', $request->product_id)
                            ->firstOrFail();

                        $price = $variation->price;
                    } else {
                            $product = Product::findOrFail($request->product_id);
                            if($product->discount_price){
                                $price = $product->discount_price;
                            }else{
                                $price = $product->price;
                            }                        
                    }
                
           
                 // 6. Create cart item
                    CartItem::create([
                        'cart_id' => $cart->id,
                        'product_id' => $request->product_id,
                        'product_variation_id' => $request->variation_id,
                        'qty' => $request->qty,
                        'price' => $price
                    ]);
                }     


            return response()->json([
                'status' => 'added',
                'message' => 'Added to Cart'
            ]);

    }






public function CartView(){
    $user = auth()->user();

    if (!$user) {
        return redirect()->route('login');
    }

    $cartItems = CartItem::with([
        'product',
        'variation.variationValues.attributeValue'
        ])->whereHas('cart', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->latest()
        ->get();

         $cart_banner = GeneralPagesContent::where('page_name' , 'cart')->where('section' , 'cart_banner')->first();                   

 
        // dd($cartItems->ToArray());
    return view('frontend.cart.cart_view', compact('cartItems' , 'cart_banner'));
}



public function GetCartView(){
    $user = auth()->user();
    if(!$user){
        return response()->json([
            'status' => 'fail',
            'message' => 'Login first'
          ]);
    }

    $cartItems = CartItem::with([
        'product',
        'variation.variationValues.attributeValue'
        ])->whereHas('cart', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->latest()
        ->get();

        $cartTotal = round($cartItems->sum(function ($item) {
            return $item->price * $item->qty;
        }));

        $count = $cartItems->count();    
 
        return response()->json([
        'cartItems' => $cartItems,
        'cartTotal' => $cartTotal,
        'count'   => $count
    ]);    
    
}






public function VariationModel(Request $request){
      $product = Product::with([
        'category',
        'variations.variationValues.attributeValue.attribute'
    ])->findOrFail($request->product_id);

$groupedAttribute = [];

foreach($product->variations as $variation) {
       foreach($variation->variationValues as $variationValue) {

           
            $attr = $variationValue->attributeValue;
            if(!$attr) continue;

            $attrName  = $attr->attribute->name;
            $attrId    = $attr->id;   
            $attValue =  $attr->value;

            if(!isset($groupedAttribute[$attrName])){
                  $groupedAttribute[$attrName] =[];
            }

            $groupedAttribute[$attrName][$attrId] = $attValue;
       }
}


// for remove duplicate values
foreach ($groupedAttribute as $key => $values) {
    $groupedAttribute[$key] = array_unique($values);
}


  return response()->json([
    'product' => [
        'id'              =>  $product->id,
        'name'            => $product->name,
        'price'           => $product->price,
        'stock'           => $product->stock,
        'category'        => $product->category->category_name,
        'discount_price'  => $product->discount_price,
        'thumbnail'  => $product->thumbnail,
        
    ],
        'groupedAttribute' => $groupedAttribute
    ]); 

    }





public function CartRemove($id){
  // Make sure the cart item belongs to the current user (important!)
    $cartItem = CartItem::findOrFail($id);

    if (!$cartItem) {
        return response()->json([
            'success' => false,
            'message' => 'Item not found'
        ]);
    }

    $cartItem->delete();

    return response()->json([
        'success' => true,
        'message' => 'Item removed'
    ]);

}



public function CartUpdateQty(Request $request){
    $request->validate([
    'cart_id' => 'required',
    'qty'     => 'required|integer|min:1'
     ]);

    
   $cartItem = CartItem::with('variation')
    ->where('id', $request->cart_id)
    ->where(function ($query) use ($request) {
        $query->where('product_variation_id', $request->variation_id)
              ->orWhereNull('product_variation_id');
    })
    ->whereHas('cart', function ($query) {
        $query->where('user_id', auth()->id());
    })
    ->firstOrFail();


    if($request->product_id != null && $request->variation_id != null ){
         $variation = ProductVariation::where('id', $request->variation_id)
                            ->where('product_id', $request->product_id)
                            ->firstOrFail();

        $stock = $variation->stock;                   
    }

    

    if($request->product_id != null && $request->variation_id == null){
          $product = Product::where('id' , $request->product_id)->firstOrFail();
          $stock = $product->stock;
         
    }
          

    if($request->qty >  $stock){
         return response()->json([
            'cartItem' => [
                'qty' => $stock,
            ],     
             'success' => false,
             'message' => 'Product is out of stock'
         ]);
    }
    
     $cartItem->qty = $request->qty;
     $cartItem->save();

      return response()->json([
        'cartItem' => [
            'qty' => $cartItem->qty,
            'subtotal'=> $cartItem->qty * $cartItem->price
        ],
        'success' => true,
        'message' => 'Quantity updated'
    ]);
}

}


