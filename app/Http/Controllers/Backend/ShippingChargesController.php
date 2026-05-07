<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ShippingCharge;


class ShippingChargesController extends Controller
{
    public function ShippingChargesShow(){
        $data =  ShippingCharge::findOrFail(1);
        return view('backend.shipping_chages.shipping_chages_show', compact('data'));
    }


    public function ShippingChargesUpdate(Request $request){
         $data =  ShippingCharge::findOrFail(1);

         $data->flat_rate = $request->flat_rate ?? 0;
         $data->free_above = $request->free_above ?? null;
         $data->status = $request->status ?? 1;
        $data->save();

        $notifiction = [
            'alert-type' => 'success',
            'message'  => 'Charges updated'
        ];

        return redirect()->back()->with($notifiction);

    }
}
