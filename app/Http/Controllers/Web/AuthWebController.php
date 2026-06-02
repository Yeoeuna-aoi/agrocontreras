<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthWebController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = [
            'email'    => $request->email,
            'password' => $request->password,
        ];

        if (!Auth::attempt($credentials)) {
            return back()->with('error', 'Credenciales incorrectas');
        }

        $user  = Auth::user();
        $token = $user->createToken('token-web')->plainTextToken;

        session(['token' => $token]);

        return redirect()->route('dashboard');
    }

    public function logout()
    {
        if (Auth::check() && Auth::user()->currentAccessToken()) {
            Auth::user()->currentAccessToken()->delete();
        }

        session()->forget('token');
        Auth::logout();

        return redirect()->route('login.form');
    }

    // ─── Registro de usuario desde formulario web ─────────────────────────────
    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken('token-web')->plainTextToken;
        session(['token' => $token]);

        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Usuario registrado correctamente. ¡Bienvenido!');
    }
}
