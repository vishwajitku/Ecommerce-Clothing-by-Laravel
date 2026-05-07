<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\ContactUs;
use App\Models\User;

class AdminMessageController extends Controller
{
  public function AdminChats(){
    
        $adminId  = auth()->id();
    
         $messages = Message::where('sender_id', $adminId)
            ->orWhere('receiver_id', $adminId)
            ->orderBy('created_at')
            ->get();

          $grouped = $messages->groupBy(function($msg) use($adminId){
                   return $msg->sender_id == $adminId ? $msg->receiver_id : $msg->sender_id;          
          });

          $lastMessages = $grouped->map(fn($msgs) =>
                $msgs->sortByDesc('created_at')->first()
            );
        
          $userIds  =  $lastMessages->keys();

          $users = User::whereIn('id' , $userIds)
                    ->where('id', '!=', $adminId)   // 👈 exclude admin         
                    ->get()
                    ->map(function ($user) use ($lastMessages){
                        $user->last_message = $lastMessages[$user->id]->message ?? null;
                        return $user;
                    });
      /// ------------------------
   $unreadCounts =  Message::selectRaw('sender_id, COUNT(*) as total')
                           ->where('receiver_id' , auth()->id())
                           ->whereNull('read_at')
                           ->groupBy('sender_id')
                           ->pluck('total', 'sender_id');    

    return view('backend.chat.chat_view', compact('users' , 'unreadCounts'));

    }
       //  show users
        public function chatUsers(){
            $users = User::where('role', 'user')->latest()->get();

            return view('backend.chat.chat_view', compact('users'));
        }    


   // send message
    public function AdminSendMessage(Request $request){
          $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string',
          ]);
      
      
         Message::create([
            'sender_id' => auth()->id(),
            'receiver_id'  => $request->receiver_id,
            'message'   =>  $request->message,
        ]);

        return response()->json([
            'status' => 'ok'
        ]);

     }


         // 3️⃣ Fetch messages
    public function fetchMessages(Request $request){
        $request->validate([
            'receiver_id' => 'required'
        ]);

        $messages = Message::where(function ($q) use ($request) {
            $q->where('sender_id', auth()->id())
              ->where('receiver_id', $request->receiver_id);
        })->orWhere(function ($q) use ($request) {
            $q->where('sender_id', $request->receiver_id)
              ->where('receiver_id', auth()->id());
        })
        ->orderBy('created_at', 'asc')
        ->get();

        return response()->json($messages);
    }


 // mark as read
 public function markMessagesAsRead(Request $request){

        $request->validate([
            'sender_id' => 'required|exists:users,id',
        ]);

        Message::where('sender_id', $request->sender_id)
            ->where('receiver_id', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        

        return response()->json(['status' => 'success']);
    }






// <--------------------------------------------------- contact message-------------------------------------------- 

public function ContactMessage(Request $request){
      $data  = ContactUs::latest()->get();
      $notifications = auth()->user()->unreadNotifications()
      ->where('data->type' , 'contact_message')
      ->get();

      $notifications->markAsRead();

      return view('backend.contactMessage.contact' , compact('data'));
 
}


public function ContactDetails($id){
    $data = ContactUs::findOrFail($id);

      return view('backend.contactMessage.details' , compact('data'));
}



public function ContactDelete($id){
     $data = ContactUs::findOrFail($id)->delete();

     $notification = [
        'alert-type' => 'success',
        'message'  => 'Message is deleted'
     ];
     return redirect()->back()->with($notification);
}










}
