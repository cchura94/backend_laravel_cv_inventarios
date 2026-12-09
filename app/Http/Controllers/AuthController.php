<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function funLogin(Request $request){
        // validacion
        $credenciales = $request->validate([
            "email" => "required|email",
            "password" => "required|min:6"
        ]);

        // autenticación
        if(!Auth::attempt($credenciales)){
            return response()->json(["message" => "Credenciales Incorrectas"]);
        }

        // generar token
        $token = $request->user()->createToken('tokenAuth')->plainTextToken;
        
        $usuario = $request->user();
        //responder
        return response()->json([
            'access_token' => $token,
            "usuario" => $usuario

        ]);
    }

    public function funRegistro(Request $request){
        // validacion
        $request->validate([
            "name" => "required",
            "email" => "required|email",
            "password" => "required|min:6"
        ]);

        $usuario = new User();
        $usuario->name = $request->name;
        $usuario->email = $request->email;
        $usuario->password = $request->password;
        $usuario->save();

        return response()->json(["mensaje" => "Usuario Registrado"]);
    }

    public function funPerfil(Request $request){
        return response()->json($request->user());
    }

    public function funSalir(Request $request){
        $request->user()->tokens()->delete();

        return response()->json(['mensaje' => 'Logout']);
    }

}
