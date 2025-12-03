<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;


class UserController extends Controller
{
    public function register(Request $request)
    {
        // insert the user info into mysql
        $incomingData = $request->validate([
            'name' => ['required','string', 'max:255', Rule::unique('users','name')],
            'email' => ['required','email', Rule::unique('users','email')],
            'password' => ['required','string','min:1', 'max:255'],
        ]);
        $incomingData['password'] = bcrypt($incomingData['password']);
        $user = User::create($incomingData);
        // redirect to login page
        return redirect('/');
    }


    public function login(Request $request)
    {
        $credentials = $request->validate([
            'name' => ['required','string'],
            'password' => ['required','string'],
        ]);
        if (auth()->attempt([
            'name' => $credentials['name'],
            'password' => $credentials['password'],
        ])) {
            $request->session()->regenerate(); //prevent session fixation attacks 
            // redirect to login page after authentication passed
            return redirect()->intended('/');
        }

        return redirect('/')->withErrors([
            'loginError' => 'You are not authenticated.',
        ]);
    }

}
