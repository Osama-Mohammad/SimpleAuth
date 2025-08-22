<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function registerPage()
    {
        return view('Auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:50',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|max:50',
        ]);

        $user = new User();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = bcrypt($validated['password']);

        $user->save();
        return redirect()->route('login_page');
    }

    public function loginPage()
    {
        return view('Auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8|max:50',
        ]);

        if ($user = Auth::attempt($credentials)) {
            session()->flash('success', 'Logged In Successfully');
            return redirect()->route('dashboard');
        } else {
            session()->flash('error', 'Invalid Credentials');
            return back();
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login_page');
    }
}
