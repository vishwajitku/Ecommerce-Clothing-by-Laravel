<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Notifications\OrderStatusNotification; // Import your notification
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\OrderItem;
use App\Models\ReturnOrder;
use App\Models\User;

class AdminOrderController extends Controller
{
   public function AdminOrder(){
        $orders = Order::latest()->get();

        // nnotifcation red dot
        $user = auth()->user();
        $notifications = $user->unreadNotifications()
        ->whereNotNull('data->order_id')
        ->where('data->type' , 'order')
        ->get()
        ->keyby('data.order_id');
             

        $orders->map(function ($order) use ($notifications) {
          $order->notification = $notifications[$order->id] ?? null;
          return $order;
          });
        
        return view('backend.order.order_view' , compact('orders' , 'notifications'));
   }



   public function AdminPaymentStatus($payment_status){      
           $orders = Order::where('payment_status' , $payment_status )->latest()->get();
          return view('backend.order.order_payment_status_filter' , compact('orders'));
    
   }

   public function AdminOrderStatus($status){
             
           // changing the order status
           $orders = Order::where('status' , $status )->latest()->get();

        

          return view('backend.order.order_status_filter' , compact('orders'));
        }




   public function AdminOrderDetails($id , Request $request){
      $order = Order::findOrFail($id);
      $orderItems = OrderItem::where('order_id' , $id)->get();


      
 // Get notification id from query
    $notificationId = $request->notification_id;

    if ($notificationId) {
        auth()->user()
            ->unreadNotifications()
            ->where('id', $notificationId)
            ->update(['read_at' => now()]);
    }
      return view('backend.order.order_details' , compact('order' , 'orderItems'));
   }



   public function OrderStatusChange(Request $request , $id){
        $order = Order::findOrFail($id);      

         //  old status for notification 
         $oldStatus = $order->status;

         // the person who change the status
         $actor = auth()->user(); // admin who changed status


          $request->validate([
               'status' => 'required',
               'payment_status' => 'required',
              ]);


          $order->status = $request->status;    
          $order->payment_status = $request->payment_status;
         $order->save();


  // notifying the admin
          // $admins = User::where('role' , 'admin')->get();
          // foreach($admins as $admin){
          //      $admin->notify(
          //           new OrderStatusNotification(
          //               $order,
          //               $actor,
          //               "Order #{$order->order_number} is now {$order->status}"
          //           )
          //      );     
          // }



            // notifiy the customer
          // if($order->user && $order->user->role !== 'admin'){
          //      $order->user->notify(
          //         new OrderStatusNotification(
          //              $order,
          //              $actor,
          //              "Your order status changed from {$oldStatus} to {$order->status}"
          //         )
          //      );
          // }


        


        $notification = [
            'alert-type' => 'success',
            'message'  => 'Order status updated'
        ];

       return back()->with($notification);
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




public function AdminOrderCancel(Request $request){

     $orders_cancel = ReturnOrder::with('order')->latest()->get();
    
        // notification red dot
        $user = auth()->user();
        $notifications = $user->unreadNotifications()
        ->whereNotNull('data->order_id')
        ->where('data->type' , 'order_cancelled')
        ->get()
        ->keyby('data.order_id');
             
        

        $orders_cancel->map(function ($order) use ($notifications) {
          $order->notification = $notifications[$order->order_id] ?? null;
          return $order;
          });

     

     return view('backend.order.cancel_request' , compact('orders_cancel' , 'notifications' ));
}



}
