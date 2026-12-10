<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // listar
        $listaUsuarios = DB::select("Select * from categorias");
        return response()->json($listaUsuarios);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // guardar
        DB::insert("insert into categorias (nombre, descripcion, observacion) values('$request->nombre', '$request->descripcion', '$request->observacion')");
        return response()-> json(["mensaje" => "Categoria registrada"]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // mostrar
        $categoria = DB::select("Select * from categorias where id = $id");
        return response()->json($categoria);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // modificar
        DB::update("Update categorias set nombre='$request->nombre', descripcion='$request->descripcion', observacion='$request->observacion' where id=$id");
        return response()-> json(["mensaje" => "Categoria actualizada"]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // eliminar
        DB::delete("DELETE FROM categorias where id=$id");
        return response()-> json(["mensaje" => "Categoria eliminada"]);

    }
}
