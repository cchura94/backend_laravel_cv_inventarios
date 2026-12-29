<?php

namespace App\Http\Controllers;

use App\Models\Nota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;


class NotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            "search" => "nullable|string|max:255",
            "tipo_nota" => "nullable|string|in:venta,compra,devolucion",
            "clienteproveedor_id" => "nullable|integer|exists:clienteproveedors,id",
            "user_id" => "nullable|integer|exists:users,id",
            "producto_id" => "nullable|integer|exists:productos,id",
            "almacen_id" => "nullable|integer|exists:almacens,id",
            "tipo_movimiento" => "nullable|string|in:ingreso,salida",
            "fecha_inicio" => "nullable|date",
            "fecha_fin" => "nullable|date|after_or_equal:fecha_inicio",
            "limit" => "nullable|integer|min:1|max:100",
        ]);

        $limit = (int) $request->input("limit", 10);

        $notas = Nota::with(['clienteproveedor', 'user', 'movimientos'])
            ->when($request->filled("search"), function ($query) use ($request) {
                $search = trim($request->input("search"));

                $query->where(function ($query) use ($search) {
                    $query->whereLike("observaciones", "%{$search}%", caseSensitive: false)
                        ->orWhereHas("clienteproveedor", function ($query) use ($search) {
                            $query->whereLike("razon_social", "%{$search}%", caseSensitive: false)
                                ->orWhereLike("nombre_completo", "%{$search}%", caseSensitive: false)
                                ->orWhereLike("nro_identificacion", "%{$search}%", caseSensitive: false);
                        })
                        ->orWhereHas("user", function ($query) use ($search) {
                            $query->whereLike("name", "%{$search}%", caseSensitive: false);
                        });
                });
            })
            ->when($request->filled("tipo_nota"), function ($query) use ($request) {
                $query->whereRaw("LOWER(tipo_nota) = ?", [strtolower($request->input("tipo_nota"))]);
            })
            ->when($request->filled("clienteproveedor_id"), function ($query) use ($request) {
                $query->where("clienteproveedor_id", $request->input("clienteproveedor_id"));
            })
            ->when($request->filled("user_id"), function ($query) use ($request) {
                $query->where("user_id", $request->input("user_id"));
            })
            ->when($request->filled("fecha_inicio"), function ($query) use ($request) {
                $query->whereDate("fecha", ">=", $request->input("fecha_inicio"));
            })
            ->when($request->filled("fecha_fin"), function ($query) use ($request) {
                $query->whereDate("fecha", "<=", $request->input("fecha_fin"));
            })
            ->when(
                $request->filled("producto_id")
                    || $request->filled("almacen_id")
                    || $request->filled("tipo_movimiento"),
                function ($query) use ($request) {
                    $query->whereHas("movimientos", function ($query) use ($request) {
                        $query->when($request->filled("producto_id"), function ($query) use ($request) {
                            $query->where("movimientos.producto_id", $request->input("producto_id"));
                        })
                            ->when($request->filled("almacen_id"), function ($query) use ($request) {
                                $query->where("movimientos.almacen_id", $request->input("almacen_id"));
                            })
                            ->when($request->filled("tipo_movimiento"), function ($query) use ($request) {
                                $query->whereRaw("LOWER(movimientos.tipo_movimiento) = ?", [strtolower($request->input("tipo_movimiento"))]);
                            });
                    });
                }
            )
            ->paginate($limit)
            ->withQueryString();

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
        $nota = Nota::with(["clienteproveedor", "user", "movimientos"])->find($id);

        if (!$nota) {
            return response()->json(["mensaje" => "Nota no encontrada"], 404);
        }

        return response()->json($nota);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            "tipo_nota" => "required|in:venta,compra,devolucion",
            "clienteproveedor_id" => "required|exists:clienteproveedors,id",
            "observaciones" => "nullable|string",
            "movimientos" => "required|array|min:1",
            "movimientos.*.producto_id" => "required|exists:productos,id",
            "movimientos.*.almacen_id" => "required|exists:almacens,id",
            "movimientos.*.cantidad" => "required|integer|min:1",
            "movimientos.*.tipo_movimiento" => "required|in:ingreso,salida",
            "movimientos.*.precio_unitario" => "required",
            "movimientos.*.observaciones" => "required"
        ]);

        $nota = Nota::find($id);

        if (!$nota) {
            return response()->json(["mensaje" => "Nota no encontrada"], 404);
        }

        try {
            DB::beginTransaction();

            // revertir el stock de los movimientos anteriores
            $movimientosAnteriores = DB::table("movimientos")
                                        ->where("nota_id", $nota->id)
                                        ->get();

            foreach ($movimientosAnteriores as $mov) {
                $this->revertirStock(
                    $mov->almacen_id,
                    $mov->producto_id,
                    $mov->cantidad,
                    $mov->tipo_movimiento
                );
            }

            DB::table("movimientos")->where("nota_id", $nota->id)->delete();

            // actualizar datos de la nota
            $nota->tipo_nota = $request->tipo_nota;
            $nota->observaciones = $request->observaciones;
            $nota->clienteproveedor_id = $request->clienteproveedor_id;
            $nota->save();

            // registrar los nuevos movimientos y actualizar stock
            foreach ($request->movimientos as $mov) {
                $this->registrarMovimiento($nota, $mov);
            }

            DB::commit();

            return response()->json(["mensaje" => "Nota actualizada correctamente"]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(["mensaje" => "Error al actualizar la nota", "error" => $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $nota = Nota::find($id);

        if (!$nota) {
            return response()->json(["mensaje" => "Nota no encontrada"], 404);
        }

        try {
            DB::beginTransaction();

            // revertir el stock de los movimientos de la nota
            $movimientos = DB::table("movimientos")
                                ->where("nota_id", $nota->id)
                                ->get();

            foreach ($movimientos as $mov) {
                $this->revertirStock(
                    $mov->almacen_id,
                    $mov->producto_id,
                    $mov->cantidad,
                    $mov->tipo_movimiento
                );
            }

            DB::table("movimientos")->where("nota_id", $nota->id)->delete();
            $nota->delete();

            DB::commit();

            return response()->json(["mensaje" => "Nota eliminada correctamente"]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(["mensaje" => "Error al eliminar la nota", "error" => $e->getMessage()], 500);
        }
    }

    /**
     * Registra un movimiento y actualiza el stock del almacén.
     */
    private function registrarMovimiento(Nota $nota, array $mov)
    {
        $nota->movimientos()->attach($mov["almacen_id"], [
            "producto_id" => $mov["producto_id"],
            "cantidad" => $mov["cantidad"],
            "tipo_movimiento" => $mov["tipo_movimiento"],
            "precio_unitario" => $mov["precio_unitario"],
            "observaciones" => $mov["observaciones"]
        ]);

        $pivot = DB::table("inventarios")
                    ->where("almacen_id", $mov["almacen_id"])
                    ->where("producto_id", $mov["producto_id"])
                    ->first();

        if (!$pivot) {
            if ($mov["tipo_movimiento"] === 'salida') {
                throw new \Exception("No hay stock para salida en este almacen y producto");
            }

            DB::table("inventarios")->insert([
                "almacen_id" => $mov["almacen_id"],
                "producto_id" => $mov["producto_id"],
                "cantidad_actual" => $mov["cantidad"],
                "fecha_actualizacion" => date("Y-m-d H:i:s"),
            ]);
            return;
        }

        $nuevaCantidad = $pivot->cantidad_actual;

        if (in_array($mov["tipo_movimiento"], ['ingreso', 'devolucion'])) {
            $nuevaCantidad = $nuevaCantidad + $mov["cantidad"];
        } elseif ($mov["tipo_movimiento"] === 'salida') {
            if ($pivot->cantidad_actual < $mov['cantidad']) {
                throw new \Exception("Stock insuficiente en salida");
            }
            $nuevaCantidad = $nuevaCantidad - $mov["cantidad"];
        }

        DB::table("inventarios")
            ->where("almacen_id", $mov["almacen_id"])
            ->where("producto_id", $mov["producto_id"])
            ->update([
                "cantidad_actual" => $nuevaCantidad,
                "fecha_actualizacion" => date("Y-m-d H:i:s"),
            ]);
    }

    /**
     * Revierte el efecto de un movimiento sobre el stock del almacén.
     */
    private function revertirStock($almacenId, $productoId, $cantidad, $tipoMovimiento)
    {
        $pivot = DB::table("inventarios")
                    ->where("almacen_id", $almacenId)
                    ->where("producto_id", $productoId)
                    ->first();

        if (!$pivot) {
            return;
        }

        $nuevaCantidad = $pivot->cantidad_actual;
        $tipo = strtolower($tipoMovimiento);

        if (in_array($tipo, ['ingreso', 'devolucion'])) {
            if ($pivot->cantidad_actual < $cantidad) {
                throw new \Exception("No hay stock suficiente para revertir el movimiento");
            }
            $nuevaCantidad = $nuevaCantidad - $cantidad;
        } elseif ($tipo === 'salida') {
            $nuevaCantidad = $nuevaCantidad + $cantidad;
        }

        DB::table("inventarios")
            ->where("almacen_id", $almacenId)
            ->where("producto_id", $productoId)
            ->update([
                "cantidad_actual" => $nuevaCantidad,
                "fecha_actualizacion" => date("Y-m-d H:i:s"),
            ]);
    }

    public function funGenerarReporteNotaPDF($id){
        
  
         $nota = Nota::with(["clienteproveedor", "user", "movimientos"])->find($id);

        if (!$nota) {
            return response()->json(["mensaje" => "Nota no encontrada"], 404);
        }


        $pdf = Pdf::loadView('pdf.recibo-nota', ["data" => $nota]);
        return $pdf->download('recibo-nota.pdf');
    }
}
