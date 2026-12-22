<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
    use Barryvdh\DomPDF\Facade\Pdf;


class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $limit = $request->limit;
        $buscar = $request->search;

        $productos = Producto::where("nombre", "LIKE", "%$buscar%")->paginate($limit);
        return response()->json($productos);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "nombre" => "required",
            "categoria_id" => "required"
        ]);

        $prod = new Producto();
        $prod->nombre = $request->nombre;
        $prod->descripcion = $request->descripcion;
        $prod->marca = $request->marca;
        $prod->categoria_id = $request->categoria_id;
        $prod->precio_venta_actual = $request->precio_venta_actual;
        $prod->estado = $request->estado;
        $prod->save();

        return response()->json(["mensaje" => "Producto registrado"], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $prod = Producto::find($id);
        return response()->json($prod);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            "nombre" => "required",
            "categoria_id" => "required"
        ]);

        $prod = Producto::find($id);
        $prod->nombre = $request->nombre;
        $prod->descripcion = $request->descripcion;
        $prod->marca = $request->marca;
        $prod->categoria_id = $request->categoria_id;
        $prod->precio_venta_actual = $request->precio_venta_actual;
        $prod->estado = $request->estado;
        $prod->update();

        return response()->json(["mensaje" => "Producto actualizado"], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $prod = Producto::find($id);
        $prod->delete();

        return response()->json(["mensaje" => "Producto Eliminado"]);
    }

    public function funSubirImagen(Request $request, $id){
        $request->validate([
            'imagen' => "required|image|mimes:jpeg,png,jpg,git"
        ]);

        if($file = $request->file("imagen")){
            $direccion_url = time()."-".$file->getClientOriginalName();
            $file->move("imagenes", $direccion_url);

            $prod = Producto::find($id);
            $prod->imagen = "imagenes/". $direccion_url;
            $prod->update();
        }
    }

    public function funGenerarReporteListaPDF(){

        $productos = Producto::get();

        $pdf = Pdf::loadView('pdf.lista-productos', ["data" => $productos]);
        return $pdf->download('lista-productos.pdf');
    }
}
