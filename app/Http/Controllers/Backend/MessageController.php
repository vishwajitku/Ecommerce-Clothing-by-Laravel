<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Message;

class MessageController extends Controller{
    
  public function store(Request $request){
        Message::create([
            'sender_id' => auth()->id(),
            'receiver_id'  => $request->receiver_id,
            'message'   =>  $request->message,
            'order_id'  => $request->order_id,
        ]);

        return response()->json([
            'status' => 'ok'
        ]);

     }



  public function fetch(Request $request){
       $messages = Message::where(function($q) use($request){
         $q->where('sender_id' , auth()->id())
        ->where('receiver_id' , $request->receiver_id);
       })->orWhere(function($q) use($request){
           $q->where('sender_id' , $request->receiver_id)
           ->where('receiver_id' , auth()->id());
       })
       ->where('order_id' , $request->order_id)
       ->orderBy('created_at')
       ->get();

       return response()->json($messages);
  }   


  public function markAsRead(Request $request){
          Message::where('receiver_id' , auth()->id())
          ->where('sender_id' , $request->sender_id)
          ->where('order_id' , $request->order_id)
          ->whereNull('read_at')
          ->update([
             'read_at' => now()
          ]);

          return response()->json([
             'status' => 'ok'
          ]);
  }

}
