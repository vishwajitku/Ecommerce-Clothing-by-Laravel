<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    public function ReviewShow(Request $request){
          $reviews = Review::latest()->get();
          return view('backend.review.review_view' ,  compact('reviews'));          
    }



    //  --------------------------  active and inactive------------------------- 
public function Switch($id){
  $data = Review::findOrFail($id);
  
  if($data->status == 1){
      $data->status = 0;
      $data->update();

       $notification = array(
            'alert-type' => 'success',
            'message'  => 'Review is Inactive'
         );

        return redirect()->back()->with($notification);   

  }else{

      $data->status = 1;
      $data->update();

       $notification = array(
            'alert-type' => 'success',
            'message'  => 'Review is Active'
         );

        return redirect()->back()->with($notification);   
  }
}



}
