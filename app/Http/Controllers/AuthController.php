<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {

            cache(['auth_user' => $user], now()->addMinutes(120));
            return redirect('/dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function dashboard()
    {
        $user = cache('auth_user');

        if (!$user) {
            return redirect('/login');
        }


        $tasks = \App\Models\MainTask::where('user_id', $user->id)->get();

        return view('dashboard', compact('user', 'tasks'));
    }

    public function logout()
    {
        cache()->forget('auth_user');
        return redirect('/login');
    }
}
