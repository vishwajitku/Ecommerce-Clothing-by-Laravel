<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GeneralPagesContent;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\ReturnOrder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Notifications\OrderCancelledNotification;


class DashboardController extends Controller{

  public function Dashboard(){

    $user_id = auth()->id();
    $user =  User::findOrFail($user_id);

   $orders = Order::with('return')->where('user_id', auth()->id())
    ->latest()
    ->get();
 
    

     $pending_count = $orders->where('status', 'pending')->count();   
     $completed_count = $orders->where('status', 'completed')->count();

    $dashboard_banner = GeneralPagesContent::where('page_name' , 'dashboard')->where('section' , 'dashboard_banner')->first();            


    return view('dashboard', compact('orders' , 'pending_count' , 'completed_count' , 'user' , 'dashboard_banner'));

  }


  public function UserOrderDetails($id){
      $order = Order::findOrFail($id);
      $orderItems = OrderItem::with([
        'product',
        'variation.variationValues.attributeValue'
        ])->where('order_id' , $id)->get();


      $order_created_at =  $order->created_at->format('d M Y, h:i A');
      $order_created_at_humandiff =  $order->created_at->diffForHumans();


    return response()->json([
        'order' => $order,
        'orderItems' => $orderItems,
        'items_count' => $orderItems->count(),
        'order_created_at' => $order_created_at,
        'order_created_at_humandiff' => $order_created_at_humandiff
    ]);
  }



  public function InvoiceDownload($id){
      $order =  Order::findOrFail($id);
      $orderItems = OrderItem::where('order_id' , $id)->get();

      $admin_details = User::where('role' , 'admin')->first();
        if ($order->payment_status !== 'paid' && $order->status !== 'completed') {
        abort(403);
    }

      $pdf = Pdf::loadView('backend.order.invoice' , compact('order' , 'orderItems' , 'admin_details'))
      ->setPaper('a4');
      return $pdf->download('invoice-'.$order->order_number.'.pdf');
   }



public function ChangeAddress(Request $request){
    $user_id = auth()->id();

    $user =  User::findOrFail($user_id);
    $user->name =  $request->name;
    $user->country =  $request->country;
    $user->city =  $request->city;
    $user->state =  $request->state;
    $user->pincode =  $request->pincode;
    $user->phone =  $request->phone;
    $user->address =  $request->address;

    $user->save();

    return response()->json([
       'address' => $user
    ]);
}





public function ProfileStore(Request $request){
    $id = Auth::user()->id;

    $data = User::find($id);

    $data->name = $request->name;
    $data->email = $request->email;
    $data->phone = $request->phone;
    $data->address = $request->address;
    $data->country = $request->country;
    $data->state = $request->state;
    $data->city = $request->city;
    $data->pincode = $request->pincode;

     $oldimage = $data->image;

    if($request->hasFile('photo')){

        $file = $request->file('photo');
        $filename = time().'.'.$file->getClientOriginalExtension();
        $file->move(public_path('upload/user_images'), $filename);
        $data->image = $filename;


        if($oldimage && $oldimage !== $filename ){
            $this->deleteOldImage($oldimage);
        }

     
    }

       $data->save();
       

       $notification  = [
        'message' =>'Profile updated successfully',
        'alert-type' => 'success'
       ];

     return redirect()->back()->with($notification);

 }





public function ProfileStoreUser(Request $request){
    $id = auth()->id();

    $data = User::find($id);

    $data->name = $request->name;
    $data->email = $request->email;

     $oldimage = $data->image;

    if($request->hasFile('photo')){

        $file = $request->file('photo');
        $filename = time().'.'.$file->getClientOriginalExtension();
        $file->move(public_path('upload/user_images'), $filename);
        $data->image = $filename;


        if($oldimage && $oldimage !== $filename ){
            $this->deleteOldImage($oldimage);
        }

     
    }

       $data->save();
       
     return redirect()->back();

 }

private function deleteOldImage(string $oldimage): void{
     $fullpath = public_path('upload/user_images/'.$oldimage);
     if(file_exists($fullpath)){
        unlink($fullpath);
     }
}




public function PasswordUpdateUser(Request $request){
           
    $user =  Auth::user();
      $request->validate([
         'old_password' => 'required',
         'new_password' => 'required|confirmed'
      ]);

      if(Hash::check($request->old_password , $user->password)){
            
         User::findOrFail($user->id)->update([
            'password' => Hash::make($request->new_password)
         ]);

          return back()->with('success', 'Password has been updated');

      }else{
             return back()->with('error', 'Password is not matched');
      }


}



// <--------------- return---------------- 
public function ReturnOrder(Request $request){
     $request->validate([
        'order_id' => 'required',
        'reason' => 'required'
    ]);

    
    $order = Order::find($request->order_id);
    if($order->user_id !== auth()->id()){
        return response()->json(['success'=>false, 'message'=>'Unauthorized']);
    }

    $check_again = ReturnOrder::where('order_id', $request->order_id)->where('user_id' , auth()->id())->first();
        if($check_again){
            return response()->json([
                'success' => false,
                'message' => 'Already Requested'
            ]);
        }

    $return_order = ReturnOrder::create([
        'order_id' => $order->id,
        'user_id' => auth()->id(),
        'reason' => $request->reason,
        'note' => $request->note,
        'status' => 'pending'
    ]);

       $admins = User::where('role' , 'admin')->get();    
         foreach($admins as $admin){
            $admin->notify(new OrderCancelledNotification($order));
         }

    return response()->json(['success'=>true]);

}






}
