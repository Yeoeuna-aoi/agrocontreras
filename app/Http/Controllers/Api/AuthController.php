<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Registro de nuevo usuario
     * POST /api/register
     */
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

        $token = $user->createToken('token-api')->plainTextToken;

        return response()->json([
            'mensaje' => 'Usuario registrado correctamente',
            'token'   => $token,
            'usuario' => $user,
        ], 201);
    }

    /**
     * Login — genera token Bearer
     * POST /api/login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'mensaje' => 'Credenciales incorrectas',
            ], 401);
        }

        $user  = Auth::user();
        $token = $user->createToken('token-api')->plainTextToken;

        return response()->json([
            'mensaje'  => 'Autenticación correcta',
            'token'    => $token,
            'usuario'  => $user,
        ]);
    }

    /**
     * Logout — elimina el token actual
     * POST /api/logout  (requiere Bearer Token)
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'mensaje' => 'Sesión cerrada correctamente',
        ]);
    }
}
