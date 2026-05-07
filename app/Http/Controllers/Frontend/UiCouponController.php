<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\ShippingCharge;



class UiCouponController extends Controller{

  public function CouponAvailabilty(Request $request){
    
    $request->validate([
        'code' => 'required'
    ]);
     

    // checking coupon
    $coupon = Coupon::where('code' , $request->code )
    ->where('expires_at' , '>=' , Carbon::now())
    ->where('status' , 1)
    ->first();
    
    if(!$coupon){
        return response()->json([
            'success' => false,
            'message'  => 'Invalid Coupon'
        ]); 
    }


    // min cart value
    $cart = Cart::where('user_id' , auth()->id())->first();
    $cartTotal =  CartItem::where('cart_id', $cart->id)
    ->sum(DB::raw('price * qty'));


    if($cartTotal < $coupon->min_cart_value){
          return response()->json([
            'status' => false,
            'message'  => 'Cart Must have '.' '.'$'.$coupon->min_cart_value 
        ]);
    }
    

    //  if cart is Zero $0
    if($cartTotal <= 0){
          return response()->json([
            'status' => false,
            'message'  => 'Cart Must have Items' 
        ]);
    }

    $discount = 0;

    // max discount 
        if ($coupon->type === 'percent') {
            $discount = ($coupon->value / 100) * $cartTotal;

            if (!is_null($coupon->max_discount) && $discount > $coupon->max_discount) {
                $discount = $coupon->max_discount;
            }
        }


    if($coupon->type === 'fixed'){
        $discount =  $coupon->value;
    }


    // add in session
       session([
          'coupon' => [
            'code' => $coupon->code,
            'discount' => $discount,
            'value' => $coupon->value,
            'type' =>  $coupon->type,
            'max_discount' => $coupon->max_discount ?? null,
            'min_cart_value'  => $coupon->min_cart_value ?? 0 
          ] 
       ]);

     // grandTotal
     $grandTotal = $cartTotal - $discount;  


    // discount and grant total 
      return response()->json([
        'status' => true,
        'message' => 'Coupon applied successfully',
        'code' => $coupon->code,
        'discount' => round($discount , 2),
        'grand_subtotal' => round($grandTotal , 2)
      ]);   

        
  }


  // <---------------- TOATAL CALCULATION ----------------------- 
  public function TotalCalculation(){
      $cart = Cart::where('user_id' , auth()->id())->first();
      
      // If cart doesn't exist
      if (!$cart) {
          return response()->json([
              'total' => 0
          ]);
      }

          
      $cartTotal =  CartItem::where('cart_id', $cart->id)
      ->sum(DB::raw('price * qty'));

/// if all items removed then display = 'none' the coupon
      if($cartTotal <= 0){
               if(session('coupon')){
                  return response([
                      'status' => 'remove_last_coupone'
                  ]);
              }       
      }

// min cart value min_cart_value
if (session()->has('coupon')) {
    $data = session('coupon');
    if ($cartTotal < $data['min_cart_value']) {
        return [
            'status' => 'min_value',
            'message' => 'Cart Must have $' . $data['min_cart_value']
        ];
    }
}


//  discount calculation for fixed and percent
      $discount = 0;      
      if(session()->has('coupon')){
        $data = session('coupon');
        if($data['type'] === 'percent'){
                $discount = ($data['value'] / 100) * $cartTotal;
                if (!is_null($data['max_discount']) && $discount > $data['max_discount']) {
                    $discount = $data['max_discount'];
                }
        }else{
               $discount = session('coupon')['discount'] ?? 0;
        }
      }


      $unTotal = max($cartTotal - $discount, 0);

      // calculationg shipping charges
       $s_chages = ShippingCharge::where('status' , 1)->first();
            $flat_rate = 0; // default
            $finalTotal = $unTotal;

      if ($s_chages) {

            if($s_chages->free_above == null){
                    
                    $flat_rate = $s_chages->flat_rate;
                    $finalTotal = $unTotal  +  $flat_rate;

            }elseif($s_chages->free_above  && $unTotal >= $s_chages->free_above){
                    $flat_rate = 0;
                    $finalTotal = $unTotal  +  $flat_rate;

            }elseif($s_chages->free_above  && $unTotal < $s_chages->free_above){
                    
                    $flat_rate = $s_chages->flat_rate;
                    $finalTotal = $unTotal  +  $flat_rate;

            } 

    }
       
    // if cart total becomes zero then still on ui cart  the shipping charges visible as something like $100
    if($unTotal == 0){
        $flat_rate = 0;
        $finalTotal = 0;
    }

    // updating session becoz we want shipping charges for order table
    // session(['coupon.shipping' => $flat_rate]);

  

      return response()->json([
         'subtotal' => round($cartTotal),
         'discount' => round($discount),
         'shipping_charges' => round($flat_rate),
          'total' => round($finalTotal)
      ]);
 }


 public function RemoveCoupon(){
     if(session('coupon')){
        session()->forget('coupon');
     }  

    
     return response()->json([
      'status' => 'success',
      'message' => 'Coupon Removed'
     ]);
 }

}
