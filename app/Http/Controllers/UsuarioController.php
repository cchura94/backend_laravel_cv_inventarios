<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class UsuarioController extends Controller
{
    public function funListar(){
    // ejecucion de Consultas (SQL) - se requiere la Clase DB
        // $usuarios = DB::select("select * from users");
    // ejecucion de Consultas (Query Builder) - se requiere la Clase DB
        // $usuarios = DB::table("users")->get();   
    // ejecucion de Consultas (Eloquent ORM)
         $usuarios= User::get();


        return response()->json($usuarios);

    }
    
    public function funGuardar(Request $request){

        // validar
        $request->validate([
            "name" => "required",
            "email" => "required|email",
            "password" => "required"
        ]);

        // guardamod

        $usuario = new User();
        $usuario->name = $request->name;
        $usuario->email = $request->email;
        $usuario->password = $request->password;
        $usuario->save();

        return response()->json($usuario);

    }

    public function funMostrar($id){
        $usuario = User::find($id);

        return response()->json($usuario);

    }

    public function funModificar($id, Request $request) {
        $usuario = User::find($id);
        $usuario->name = $request->name;
        $usuario->email = $request->email;
        $usuario->password = $request->password;
        $usuario->update();

        return response()->json($usuario);
    }

    public function funEliminar($id){
        $usuario = User::find($id);
        $usuario->delete();
        return response()->json(["mensaje" => "Usuario Eliminado"]);
    }
}
