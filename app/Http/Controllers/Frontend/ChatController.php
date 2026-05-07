<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function userChat(){
       $adminId = 1; // fixed admin
    return view('frontend.chat.index', compact('adminId'));
  }

}
