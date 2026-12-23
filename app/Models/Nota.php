<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nota extends Model
{
    public function clienteproveedor(){
        return $this->belongsTo(Clienteproveedor::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }

    public function movimientos(){
        return $this->belongsToMany(Almacen::class, "movimientos")
                    ->withPivot(["producto_id", "cantidad", "tipo_movimiento", "precio_unitario", "observaciones"])
                    ->withTimestamps();
    }
    
}
