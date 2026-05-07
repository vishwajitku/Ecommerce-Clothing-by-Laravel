<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderPlacedCustomer;
use App\Mail\OrderPlacedAdmin; // if 
use App\Notifications\BookedOrderNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Cart;
use App\Models\GeneralPagesContent;
use App\Models\User;
use App\Models\CartItem;
use App\Models\ShippingCharge;
use App\Models\Order;
use App\Models\OrderItem;


class CheckoutController extends Controller
{
    public function Checkout(){

         $cart = Cart::where('user_id', auth()->id())->first();

         if(!$cart){
              return redirect()->route('login');             
         }

         $cartTotal =  CartItem::where('cart_id', $cart->id)
            ->sum(DB::raw('price * qty'));



         if ($cartTotal <= 0) {
            return redirect()->route('index')->with('error', 'Your cart is empty!');
         }                
            

        // all cart items 
        $cartItems = CartItem::with([
            'product',
            'variation.variationValues.attributeValue'
        ])->where('cart_id' , $cart->id )->latest()->get(); 

        $checkout_banner = GeneralPagesContent::where('page_name' , 'checkout')->where('section' , 'checkout_banner')->first();                   

        return view('frontend.checkout.checkout_view' , compact('cartItems' , 'checkout_banner'));
    }



    public function CheckoutPayment(Request $request){

        $request->validate([
                'name'           => 'required|string',
                'country'        => 'required|string',
                'address1'       => 'required|string',
                'address2'       => 'nullable|string',
                'city'           => 'required|string',
                'state'          => 'required|string',
                'pincode'        => 'required',
                'phone'          => 'required',
                'notes'          => 'nullable|string',
                'payment_method' => 'required',
            ]);


          $cart = Cart::where('user_id' , auth()->id())->first();
          if(!$cart){
             return back()->with('error' , 'Cart is empty');
          }

          $cartItems = CartItem::where('cart_id' , $cart->id )->get();
          if($cartItems->isEmpty()){
             return back()->with('error' , 'Cart is empty');
          }




          $cartTotal = $cartItems->sum(fn($item) => $item->price * $item->qty);          
        /// if all items removed then display = 'none' the coupon
            if($cartTotal <= 0){
                    if(session('coupon')){
                        return response([
                            'status' => 'remove_last_coupone'
                        ]);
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
    if($cartTotal == 0){
        $flat_rate = 0;
        $finalTotal = 0;
    }


  // order 
     $order = Order::create([
            'user_id' => auth()->id(),
            'name'  => $request->name,
            'phone'  => $request->phone,
            'email'   => auth()->user()->email,
            'order_number'   => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
            'country'  => $request->country,
            'state'  => $request->state,
            'city'  => $request->city,
            'address1'  => $request->address1,
            'address2'  => $request->address2,
            'notes'     => $request->notes,
            'pincode'  => $request->pincode,
            'subtotal'  => $cartTotal,
            'discount'  => $discount,
            'shipping'  => $flat_rate,
            'total'  => $finalTotal,
            'payment_method'  => $request->payment_method,
            'payment_status'  => $request->payment_method === 'cash_on_delivery' ? 'pending' : 'unpaid',
            'status'  => 'pending',
          ]);

     foreach($cartItems as $item){
        
         OrderItem::create([
              'order_id'  => $order->id,
              'product_id'  => $item->product_id,
              'product_variation_id'  => $item->product_variation_id,
              'product_name'  => $item->product->name,
              'price'  => $item->price,
              'qty'  => $item->qty,
              'total'  => $item->price * $item->qty,

         ]);
     }
     
//      Mail::to(auth()->user()->email)->send(new OrderPlacedCustomer($order));
//    // Send admin email dynamically
//         $admins = User::where('role', 'admin')->get();
//         foreach($admins as $admin){
//             Mail::to($admin->email)->queue(new OrderPlacedAdmin($order));
//         }

      if($request->payment_method === 'cash_on_delivery'){

         // notification for admin
         $admins = User::where('role' , 'admin')->get();
         
         foreach($admins as $admin){
            $admin->notify(new BookedOrderNotification($order));
         }

 

         // deleting cartitems
         CartItem::where('cart_id' , $cart->id)->delete();
         session()->forget('coupon');

        return redirect()->route('order.success', $order->id);
      }
        

       
        
        if ($request->payment_method === 'stripe') {
            return redirect()->route('stripe.pay', $order->id);
        }

    }




// <----------------------------- order success page -------------------------- 
   public function orderSuccess($id){

    $order = Order::findOrFail($id);
    // Security: only owner can see their order
    if ($order->user_id !== auth()->id()) {
        abort(403);
    }

    return view('frontend.checkout.order_success', compact('order'));
}



}
