<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth as Auth;

class Login extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        //validaye the input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        //attempt to login
        if (Auth::attempt($credentials, $request->boolean('remember'))){
            // regenerate session for security
            $request->session()->regenerate();

            // redirect to intended page or home
            return redirect()->intended('/')->with('success','welcome back!');

        };

        //if login fails,redirect back with error
        return back()
        ->withEttors(['email'=> 'the provided credentals donot match our records.'])
        ->onlyInput('email');
    }
}
