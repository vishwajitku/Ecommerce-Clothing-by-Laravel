<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Newsletter;

class AdminNewsletterController extends Controller
{
    public function NewsletterShow(){
        $newsletter =  Newsletter::latest()->get(); 
        
        return view('backend.newsletter.newsletter_view' , compact('newsletter'));
    }

    public function NewsletterDelete($id){
        Newsletter::findOrFail($id)->delete();
        $notification = array(
            'alert-type' => 'success',
            'message'  => 'Newsletter deleted'
         );

        return redirect()->back()->with($notification);   
 
    }
}
