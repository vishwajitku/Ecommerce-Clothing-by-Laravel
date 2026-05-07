<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function AddWishlist(Request $request){
          $user  = Auth::user();

        // if not authenticated
        if(!$user){
                 return response()->json([
                    'status' => 'login',
                    'message' => 'Please login first'
                ]);
           }

        //   user exists 
         $exist =  Wishlist::where('product_id' , $request->product_id)->where('user_id' , $user->id)->exists();

        if ($exist) {
            return response()->json([
                'status' => 'exists',
                'message' => 'Already in wishlist'
            ]);
        }



         //adding product 
         Wishlist::create([
            'product_id' => $request->product_id,
            'user_id' => $user->id
         ]);
        
         return response()->json([
                'status' => 'added',
                'message' => 'Added in wishlist'
            ]);    
    }



public function WishlistView(){
    if(Auth::check()){
        	return view('frontend.wishlist.wishlist_view');
    }else{
            return redirect()->route('login');
    }
 }

public function WishlistViewFetch(){
     $user = auth()->user();
    if (!$user) {
        return response()->json(['status' => 'login'], 401);
    }

    $data = Wishlist::with('product')
        ->where('user_id', $user->id)
        ->latest()
        ->get();

            return response()->json($data);
}


public function WishlistRemove($productId)
{
    $deleted = Wishlist::where('user_id', auth()->id())
        ->where('product_id', $productId)
        ->delete();

    return response()->json([
        'status' => $deleted ? 'removed' : 'not_found'
    ]);
}



}
