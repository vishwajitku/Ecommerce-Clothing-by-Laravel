<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;

class CouponController extends Controller
{
    public function CouponShow(){
        $coupons =  Coupon::latest()->get();
        return view('backend.coupon.coupon_show' , compact('coupons'));
    }


    public function CouponAdd(){
           return view('backend.coupon.coupon_add');
    }

    public function CouponStore(Request $request){
         $request->validate([
            'code' => 'required|unique:coupons,code',
            'type' => 'required',
            'value' => 'required|numeric|min:1',
            'min_cart_value' => 'nullable|numeric|min:0',
            'max_discount'  =>  'nullable|numeric|min:0',
            'expires_at'   => 'date'
         ]);

         Coupon::create([
             'code'           => $request->code,
             'type'           => $request->type,
             'value'          => $request->value,
             'min_cart_value' => $request->min_cart_value,
             'max_discount'   => $request->max_discount,
             'expires_at'     => $request->expires_at,
             'status'         => '1', // default active
         ]);

        $notification = [
            'alert-type' => 'success',
            'message'  =>  'Coupon Created'
        ];

    return redirect()->route('coupon.show')->with($notification);

    }



 public function CouponEdit($id){
        $coupon =  Coupon::findOrFail($id);
        return view('backend.coupon.coupon_edit' , compact('coupon'));
    }

 public function CouponEditStore(Request $request){

     $request->validate([
           'code' => 'required|unique:coupons,code,' . $request->id,
            'type' => 'required',
            'value' => 'required|numeric|min:1',
            'min_cart_value' => 'nullable|numeric|min:0',
            'max_discount'  =>  'nullable|numeric|min:0',
            'expires_at'   => 'date'
         ]);


        $coupon =  Coupon::findOrFail($request->id);
        $coupon->code = $request->code;
        $coupon->type = $request->type;
        $coupon->value = $request->value;
        $coupon->min_cart_value = $request->min_cart_value ?? 0;
        if($request->type === 'fixed'){
           $coupon->max_discount = null;
        }else{
             $coupon->max_discount = $request->max_discount;
        }
        $coupon->expires_at = $request->expires_at;
        $coupon->status = $request->status;
        $coupon->save();

        $notification = [
            'alert-type' => 'success',
            'message'  =>  'Coupon Updated'
        ];

    return redirect()->route('coupon.show')->with($notification);
 }   

 public function CouponDelete($id){
        $coupon =  Coupon::findOrFail($id);
        $coupon->delete();

        $notification = [
            'alert-type' => 'success',
            'message'  =>  'Coupon Deleted'
        ];

    return redirect()->route('coupon.show')->with($notification);
 }

}
