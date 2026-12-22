<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Almacen;

class AlmacenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {   
        if(isset($request->sucursal_id)){
            $almacenes = Almacen::where('sucursal_id' ,'=', $request->sucursal_id)->with('sucursal')->get();
            return response()->json($almacenes);
        }
        $almacenes = Almacen::with('sucursal')->get();
        return response()->json($almacenes);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validación
       $request->validate([
           "nombre" => "required",
           "sucursal_id"=> "required"
       ]);

       $alm = new Almacen();
       $alm->nombre = $request->nombre;
       $alm->codigo = $request->codigo;
       $alm->descripcion =$request->descripcion;
       $alm->sucursal_id =$request->sucursal_id;
       $alm->save();

       return response()->json(["mensaje" => "guardar"]);


    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $almacen = Almacen::find($id);
        return response()->json($almacen);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         // validación
       $request->validate([
           "nombre" => "required",
           "sucursal_id"=> "required"
       ]);

        $alm = Almacen::find($id);
        $alm->nombre = $request->nombre;
        $alm->codigo = $request->codigo;
        $alm->descripcion =$request->descripcion;
        $alm->sucursal_id =$request->sucursal_id;
        $alm->save();
     
        return response()->json(["mensaje" => "Producto actualizado"]);   
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $alm = Almacen::find($id);
        $alm->delete();
        return response()->json(["mensaje" => "Producto eliminado"]);   

    }
}
