<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tymon\JWTAuth\Facades\JWTAuth;
use Carbon\Carbon;
use App\Mail\OtpMail;

class AuthController extends Controller
{
    Public function register(Request $request)
    {


        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:usuarios',
            'password' => 'required|min:6',
            'rol' =>'required'
        ]);

        $usuario = Usuario::create([
            'nombre' => $request->nombre,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'rol' => $request->rol,
            'saldo' => 0
            
        ]);

        return response()->json([
            'message' => 'Usuario registrado.', 'usuario'=>$usuario
        ], 201);
    }

    
    public function login(Request $request)
    {
        $credentials = $request->only('email','password');

        if(!auth()->attempt($credentials)){
            return response()->json([
                'message'=>'Credenciales inválidas'
            ],401);
        }

        $usuario = auth()->user();

        $otp = rand(100000,999999);

        $usuario->otp_code = $otp;
        $usuario->otp_expires_at = now()->addMinutes(5);
        $usuario->save();

        Mail::to($usuario->email)->send(new OtpMail($otp));

        return response()->json([
            'message'=>'OTP enviado a tu correo'
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required'
        ]);

        $usuario = Usuario::where('email', $request->email)->first();

        if(!$usuario){
            return response()->json([
                'message' => 'Usuario no encontrado'
            ],404);
        }

        // Validar OTP
        if($usuario->otp_code != $request->otp){
            return response()->json([
                'message' => 'OTP inválido'
            ],401);
        }

        // Verificar expiración
        if(now()->gt($usuario->otp_expires_at)){
            return response()->json([
                'message' => 'OTP expirado'
            ],401);
        }

        // Generar token JWT
        $token = auth()->login($usuario);

        // Limpiar OTP usado
        $usuario->otp_code = null;
        $usuario->otp_expires_at = null;
        $usuario->save();

        return response()->json([
            'message' => 'Login exitoso',
            'token' => $token
        ]);
    }
    // Obtener usuario autenticado
    public function profile()
    {
        return response()->json([
            'usuario' => auth()->user()
        ]);
    }

    public function logout()
    {
        auth()->logout();

        return response()->json([
            'message' => 'Sesión cerrada correctamente'
        ]);
    }
}