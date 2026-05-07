<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Http\Request;
use App\Models\User;

class GoogleController extends Controller
{
    public function redirectToGoogle(Request $request)
    {
        $redirect = $request->input('redirect_to', route('dashboard'));
        $state = base64_encode($redirect);
        
        return Socialite::driver('google')
        ->with(['state' => $state])
        ->redirect();
    }

  public function handleGoogleCallback(Request $request){

    $googleUser = Socialite::driver('google')->stateless()->user();

    // First check if user already exists by email
    $user = User::where('email', $googleUser->email)->first();

    if ($user) {
        // If exists, update google_id if not set
        if (!$user->google_id) {
            $user->update([
                'google_id' => $googleUser->id,
            ]);
        }
    } else {
        // If not exists, create new user
        $user = User::create([
            'name' => $googleUser->name,
            'email' => $googleUser->email,
            'google_id' => $googleUser->id,
            'password' => bcrypt(uniqid()),
        ]);
    }

    Auth::login($user);
   
    // Redirect to the original page or dashboard
$redirect = route('dashboard');

if ($request->has('state')) {
    $decoded = base64_decode($request->get('state'));

    // Allow only internal URLs
    if (str_starts_with($decoded, config('app.url'))) {
        $redirect = $decoded;
    }
}
    
    return redirect($redirect);
}

}
