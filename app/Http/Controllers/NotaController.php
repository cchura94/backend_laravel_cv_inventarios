<?php

namespace App\Http\Controllers;

use App\Models\Nota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $notas = Nota::paginate(10);

        return response()->json($notas);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validar
        $request->validate([
            "tipo_nota" => "required|in:venta,compra,devolucion",
            "clienteproveedor_id" => "required|exists:clienteproveedors,id",
            "movimientos.*.producto_id" => "required|exists:productos,id",
            "movimientos.*.almacen_id" => "required|exists:almacens,id",
            "movimientos.*.cantidad" => "required|integer|min:1",
            "movimientos.*.tipo_movimiento" => "required|in:ingreso,salida",
            "movimientos.*.precio_unitario" => "required",
            "movimientos.*.observaciones" => "required"
        ]);


        // transacciones (manipulando 5 tablas - notas, productos, almacens, movimientos, inventarios)
        // para registrar nota necesitamos (user_id, clienteproveedor_id)

        try {
            DB::beginTransaction();
            // creamos Nota en la tabla de la BD
            $nota = new Nota();
            $nota->fecha = date("Y-m-d H:i:s");
            $nota->tipo_nota = $request->tipo_nota;
            $nota->observaciones = $request->observaciones;
            $nota->clienteproveedor_id = $request->clienteproveedor_id;
            $nota->user_id = Auth::user()->id; // Auth::id()
            $nota->save();
            // registramos movimientos
            foreach ($request->movimientos as $mov) {
                $nota->movimientos()->attach($mov["almacen_id"], [
                    "producto_id" => $mov["producto_id"],
                    "cantidad" => $mov["cantidad"],
                    "tipo_movimiento" => $mov["tipo_movimiento"],
                    "precio_unitario" => $mov["precio_unitario"],
                    "observaciones" => $mov["observaciones"]
                ]);
                // actualizar stock
                $pivot = DB::table("inventarios")
                            ->where("almacen_id", $mov["almacen_id"])
                            ->where("producto_id", $mov["producto_id"])
                            ->first();
                if(!$pivot){
                    if($mov["tipo_movimiento"] === 'salida'){
                        throw new \Exception("No hay stok para salida en este almacen y producto");
                    }

                    // 
                    DB::table("inventarios")->insert([
                        "almacen_id" => $mov["almacen_id"],
                        "producto_id" => $mov["producto_id"],
                        "cantidad_actual" => $mov["cantidad"],
                        "fecha_actualizacion" => date("Y-m-d H:i:s"),
                    ]);

                }else{
                    $nuevaCantidad = $pivot->cantidad_actual;

                    if($mov["tipo_movimiento"] === 'ingreso' || $mov['tipo_movimiento']=== 'devolucion'){
                        $nuevaCantidad = $nuevaCantidad + $mov["cantidad"];
                    }elseif($mov["tipo_movimiento"] === 'salida'){
                        // verificar la existencia de Producto
                        if($pivot->cantidad_actual < $mov['cantidad']){
                            throw new \Exception("Stock insuficiente en salida");                            
                        }
                        $nuevaCantidad = $nuevaCantidad - $mov["cantidad"];
                    }

                    DB::table("inventarios")->where("almacen_id", $mov["almacen_id"])
                                            ->where("producto_id", $mov["producto_id"])
                                            ->update([
                                                "cantidad_actual" => $nuevaCantidad
                                            ]);
                }
            }
            // COMMIT
            DB::commit();

            return response()->json(["mensaje" => "Nota creada correctamente"]);

        } catch (\Exception $e) {
            // revertir
            DB::rollBack();

            return response()->json(["mensaje" => "Error al registrar la nota", "error" => $e->getMessage()], 500);

        }



    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
