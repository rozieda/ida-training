<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return \Illuminate\Support\Facades\View::file(resource_path('views/login/login.js/login.blade.php'));
    }

    /**
     * Handle the login request.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = \App\Models\User::where('email', $credentials['email'])->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'wrong email',
            ])->withInput();
        }

        if (!Auth::attempt($credentials, $request->has('remember'))) {
            return back()->withErrors([
                'password' => 'the password is incorrect please try again',
            ])->withInput();
        }

        $token = \PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth::fromUser(Auth::user());
        cookie()->queue('token', $token, 30); // 30 minutes

        $request->session()->regenerate();

        if ($user->user_type == 1) {
            return redirect()->intended('/dashboard/admin');
        }
        elseif ($user->user_type == 2) {
            return redirect()->intended('/dashboard/hr');
        }
        elseif ($user->user_type == 3) {
            return redirect()->intended('/dashboard/employees');
        }

        return redirect()->intended('/dashboard');
    }

    /**
     * Log the user out.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
