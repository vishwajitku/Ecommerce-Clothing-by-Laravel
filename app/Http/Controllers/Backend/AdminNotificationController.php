<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminNotificationController extends Controller
{
    public function AdminNotifications(Request $request){
         $user = auth()->user();
    // Capture unread IDs FIRST
 
         $notifications = $user->notifications;

         $user->unreadNotifications->markAsRead();

         return view('backend.notification.notification_view' , compact('notifications'));
   }


   
}
