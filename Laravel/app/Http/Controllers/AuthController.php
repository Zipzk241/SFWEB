<?php

namespace App\Http\Controllers;

use App\Models\User;
use Firebase\JWT\JWT;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login', ['title' => 'Вхід']);
    }

    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors('Невірний email або пароль');
        }

        $token = JWT::encode(['email' => $user->email, 'role' => $user->role, 'exp' => time() + 3600], config('app.key'), 'HS256');

        return redirect()->route('room-types.index')->cookie('token', $token, 60);
    }

    public function registerForm()
    {
        return view('auth.register', ['title' => 'Реєстрація']);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:4',
        ]);
        User::create($data);

        return redirect()->route('login');
    }

    public function logout()
    {
        return redirect()->route('login')->withoutCookie('token');
    }
}
