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
            return redirect()->intended('/page1');
        } else {
            // return redirect()->intended('/page1');
            return redirect('/page1')->withErrors([
                'loginError' => 'The provided credentials do not match our records.',
            ]);
        }
    }

    public function logout(Request $request)
    {
        // log out the user
        auth()->logout();
        // redirect to login page
        return redirect('/');
    }

}
