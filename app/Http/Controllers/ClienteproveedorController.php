<?php

namespace App\Http\Controllers;

use App\Models\Clienteproveedor;
use Illuminate\Http\Request;

class ClienteproveedorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clienteproveedores = Clienteproveedor::all();
        return response()->json($clienteproveedores);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validar
        $request->validate([
            "tipo" => "required|in:CLIENTE,PROVEEDOR,cliente,proveedor",
            "razon_social" => "nullable|string|max:255",
            "nombre_completo" => "nullable|string|max:255",
            "nro_identificacion" => "nullable|string|max:255",
            "telefono" => "nullable|string|max:30",
            "correo" => "nullable|email|max:250",
            "estado" => "boolean"
        ]);

        // guardar
        $cp = new Clienteproveedor();
        $cp->tipo = $request->tipo;
        $cp->razon_social = $request->razon_social;
        $cp->nombre_completo = $request->nombre_completo;
        $cp->nro_identificacion = $request->nro_identificacion;
        $cp->telefono = $request->telefono;
        $cp->correo = $request->correo;
        $cp->estado = $request->has("estado") ? $request->estado : true;
        $cp->save();

        return response()->json(["mensaje" => "Cliente/Proveedor registrado"], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $cp = Clienteproveedor::find($id);

        if (!isset($cp)) {
            return response()->json(["mensaje" => "Cliente/Proveedor no encontrado"], 404);
        }

        return response()->json($cp);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // validar
        $request->validate([
            "tipo" => "required|in:CLIENTE,PROVEEDOR,cliente,proveedor",
            "razon_social" => "nullable|string|max:255",
            "nombre_completo" => "nullable|string|max:255",
            "nro_identificacion" => "nullable|string|max:255",
            "telefono" => "nullable|string|max:30",
            "correo" => "nullable|email|max:250",
            "estado" => "boolean"
        ]);

        $cp = Clienteproveedor::find($id);

        if (!isset($cp)) {
            return response()->json(["mensaje" => "Cliente/Proveedor no encontrado"], 404);
        }

        // modificar
        $cp->tipo = $request->tipo;
        $cp->razon_social = $request->razon_social;
        $cp->nombre_completo = $request->nombre_completo;
        $cp->nro_identificacion = $request->nro_identificacion;
        $cp->telefono = $request->telefono;
        $cp->correo = $request->correo;
        $cp->estado = $request->has("estado") ? $request->estado : $cp->estado;
        $cp->update();

        return response()->json(["mensaje" => "Cliente/Proveedor modificado"]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $cp = Clienteproveedor::find($id);

        if (!isset($cp)) {
            return response()->json(["mensaje" => "Cliente/Proveedor no encontrado"], 404);
        }

        $cp->delete();

        return response()->json(["mensaje" => "Cliente/Proveedor eliminado"]);
    }
}
