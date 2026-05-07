<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariation;
use Carbon\Carbon;
use App\Models\Message;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function AdminLogin(){
    // If already logged in as admin, redirect to dashboard
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }else{
            return view('auth.admin_login');
        }

 }

    public function AdminLoginSubmit(Request $request){
        $request->validate([
             'email' => 'required|email',
             'password' => 'required'
        ]);

        $check = Auth::attempt([
                'email' => $request->email,
                'password' => $request->password,
                'role' => 'admin',
                'status' => 'active'  
        ]);


        if($check){

            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');

        }else{

            return back()->withErrors([
                'email' => 'No Credentials Found'
            ]);
        }

    }


    public function Admindashboard(){
        
       $userId = auth()->id();
       $unreadMessageCount = Message::where('receiver_id', $userId)
        ->whereNull('read_at')
        ->count();
    
        $total_revenue = Order::where('payment_status', 'paid')
                        ->sum('total');

        $monthly_revenue =  Order::where('payment_status' , 'paid')
                              ->whereMonth('created_at' ,  Carbon::now()->month)
                              ->whereYear('created_at' , Carbon::now()->year)
                              ->sum('total');

        $monthly_order = Order::whereMonth('created_at' , Carbon::now()->month)
                           ->whereYear('created_at' , Carbon::now()->year)
                           ->count();                      
                              
        $monthly_users = User::where('status' , 'active')
                           ->whereMonth('created_at' , Carbon::now()->month)
                           ->whereYear('created_at' , Carbon::now()->year)
                           ->count();                      
                              
        $monthly_order_cancel = Order::where('status' , 'cancelled')
                           ->whereMonth('created_at' , Carbon::now()->month)
                           ->whereYear('created_at' , Carbon::now()->year)
                           ->count();                      
                              
        // monthly growth FOR ORDERS
        $current_orders = Order::whereBetween('created_at', [
        now()->startOfMonth(),
        now()->endOfMonth()
         ])
       ->count();

       $last_orders = Order::whereBetween('created_at', [
        now()->subMonth()->startOfMonth(),
        now()->subMonth()->endOfMonth()
       ])
       ->count();

       $order_growth = $last_orders > 0
      ? round((($current_orders - $last_orders) / $last_orders) * 100, 2)
       : 0;


    //    Montly growth for revenue 
    $current_revenue = Order::where('payment_status', 'paid')
    ->whereBetween('created_at', [
        now()->startOfMonth(),
        now()->endOfMonth()
    ])
    ->sum('total');

    $last_revenue = Order::where('payment_status', 'paid')
    ->whereBetween('created_at', [
        now()->subMonth()->startOfMonth(),
        now()->subMonth()->endOfMonth()
    ])
    ->sum('total');


    $revenue_growth = $last_revenue > 0
    ? round((($current_revenue - $last_revenue) / $last_revenue) * 100, 2)
    : 0;



                   
    // chart for mont


$months = collect();

for ($i = 5; $i >= 0; $i--) {

    $month = Carbon::now()->subMonths($i);

    $months->put(
        $month->format('Y-m'),
        [
            'date'  => $month->format('M y'),
            'total' => 0
        ]
    );
}

$orders = Order::whereBetween('created_at', [
        now()->subMonths(5)->startOfMonth(),
        now()->endOfMonth()
    ])
    ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as total')
    ->groupBy('month')
    ->pluck('total', 'month');

foreach ($orders as $month => $total) {

    if ($months->has($month)) {

        $item = $months->get($month);

        $item['total'] = $total;

        $months->put($month, $item);
    }
}

$orders_chart = $months->values();    
    // <------------ recent orders------------------- 

    $recent_order =  Order::latest()->limit(5)->get();
     $user = auth()->user();
        $notifications = $user->unreadNotifications;
        // we want also those have order id
        $notifications = $notifications->where('data.order_id' , '!=' , null);

    // <----------------- top products----------------- 
    //    top rated products
       $top_products =  OrderItem::selectRaw('product_id , SUM(qty) as total_sold' )
       ->groupBy('product_id')
       ->orderByDesc('total_sold')
       ->with('product')
       ->take(5)
       ->get();

    // <---------------------- less on stock-------------------------------  
     $product_stock =  Product::where('stock' , '<=', 5 )->orderBy('stock' , 'asc')->limit(20)->get();
      
    //   <-----------------------variation less on stock----------------- 
    $variation_stock = ProductVariation::whereBetween('stock', [0, 5])
    ->orderBy('stock', 'asc')
    ->with('product' ,'values.attribute') // load parent product
    ->limit(20)
    ->get();
        

        return view('backend.admin_dashboard', compact(
            'unreadMessageCount' , 'total_revenue' , 
            'monthly_revenue' ,'monthly_order' , 
            'monthly_users' , 'monthly_order_cancel' , 'order_growth' , 'revenue_growth'
            ,'orders_chart' , 'recent_order','notifications' , 'top_products',
            'product_stock','variation_stock'
            ));
    }

    public function AdminLogout(Request $request){
        Auth::logout();
        
       $request->session()->invalidate(); // invalidate session
       $request->session()->regenerateToken(); // regenerate CSR

        return redirect()->route('admin.login')->with('success', 'Logged out successfully');

    }


  // <--------------------------------------- profile 
public function AdminProfile(){

    $id  = Auth::user()->id;

    $profileData = User::find($id);

    return view('backend.admin_profile' , compact('profileData'));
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



private function deleteOldImage(string $oldimage): void{
     $fullpath = public_path('upload/user_images/'.$oldimage);
     if(file_exists($fullpath)){
        unlink($fullpath);
     }
}



public function PasswordUpdate(Request $request){
           
    $user =  Auth::user();

    
      $request->validate([
         'old_password' => 'required',
         'new_password' => 'required|confirmed'
      ]);

      

      if(Hash::check($request->old_password , $user->password)){
            
         User::findOrFail($user->id)->update([
            'password' => Hash::make($request->new_password)
         ]);

          $notification = array(
             'message' => 'Password is updated',
             'alert-type' => 'success',
           );

          return redirect()->back()->with($notification);

      }else{
           $notification = array(
             'message' => 'Password is Incorrect',
             'alert-type' => 'error',
           );

           return redirect()->back()->with($notification);
      }


}









  
}
