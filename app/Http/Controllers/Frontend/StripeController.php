<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Stripe\Checkout\Session as StripeSession; // ✅ This is required
use Stripe\Stripe;
use App\Models\Order;
use App\Models\Cart;
use App\Models\CartItem;


class StripeController extends Controller
{
    public function pay($orderId){

        $order = Order::findOrFail($orderId); // throws 404 if not found
          
        //security
        if($order->user_id !== auth()->id()){
            abort(403);
        }


        Stripe::setApiKey(config('services.stripe.secret'));

        $session = StripeSession::create([
             'payment_method_types' => ['card'],
             'mode' => 'payment' ,
             
             'line_items' => [[
                'price_data'  => [
                     'currency' => 'inr',
                     'product_data' => [
                         'name' => 'Order #' . $order->id,
                     ],
                   'unit_amount' => (int) round($order->total * 100),
                ],
                'quantity' => 1,
             ]],

             'success_url' => route('stripe.success') .'?session_id={CHECKOUT_SESSION_ID}',
             'cancel_url' => route('stripe.cancel'),

             'metadata' => [
                'order_id' => $order->id,
             ],
        ]);



  // optional but recommended
    $order->update([
        'stripe_session_id' => $session->id,
    ]);


        
        return redirect($session->url);
    }




public function success(Request $request){
        $sessionId = $request->query('session_id');
        
        if (!$sessionId) {
              return redirect()->route('checkout')->with('error', 'Invalid session.');
         }

    Stripe::setApiKey(config('services.stripe.secret'));

    // Retrieve the full Stripe session
    $session = StripeSession::retrieve($sessionId);

    $customerEmail =
        $session->customer_email
        ?? ($session->customer_details->email ?? 'N/A');

    // Optional: retrieve order using metadata
    $order = Order::find($session->metadata->order_id);

    if (!$order) {
       return redirect()->route('checkout')->with('error', 'Order not found.');
    }


        // payment success
    if ($session->payment_status === 'paid') {

      $order->update([
            'payment_status' => 'paid',
            'status' => 'processing',
            'stripe_session_id' => $session->id,
        ]);

        $cart = Cart::where('user_id', auth()->id())->first();
        if ($cart) {
            CartItem::where('cart_id', $cart->id)->delete();
        }
        session()->forget('coupon');

    }


    return view('frontend.checkout.stripe_success', compact('session', 'order' , 'customerEmail'));

    }

    public function cancel(){
        return view('frontend.checkout.stripe_cancel');
    }


}
