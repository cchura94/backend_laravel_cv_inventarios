<?php

namespace App\Http\Controllers;

use App\Models\Sucursal;
use Illuminate\Http\Request;

class SucursalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sucursales = Sucursal::with('almacenes')->get();
        return response()->json($sucursales);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validar
        $request->validate([
            "nombre" => "required",
            "direccion" => "required",
            "telefono" => "required",
            "ciudad" => "required"
        ]);
        //guardar
        $suc = new Sucursal();
        $suc->nombre = $request->nombre;
        $suc->direccion = $request->direccion;
        $suc->telefono = $request->telefono;
        $suc->ciudad = $request->ciudad;
        $suc->save();
        
        return response()->json(["mensaje" => "Sucursal registrado"], 201);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $suc = Sucursal::find($id);
        if(!isset($suc)){
            return response()->json(["mensaje" => "Sucursal no encontrado"], 404);
        }

        return response()->json($suc);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // validar
        $request->validate([
            "nombre" => "required",
            "direccion" => "required",
            "telefono" => "required",
            "ciudad" => "required"
        ]);
        //modificar
        $suc = Sucursal::find($id);
        $suc->nombre = $request->nombre;
        $suc->direccion = $request->direccion;
        $suc->telefono = $request->telefono;
        $suc->ciudad = $request->ciudad;
        $suc->update();
        return response()->json(["mensaje" => "Sucursal modificado"]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $suc = Sucursal::find($id);
         $suc->delete();

         return response()->json(["mensaje" => "Sucursal eliminado"]);
    }
}
