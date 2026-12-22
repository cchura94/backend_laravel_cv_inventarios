<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    public function categoria(){
        return $this->belongsTo(Categoria::class);
    } 

    public function almacenes(){
        $this->belongsToMany(Almacen::class, "inventarios")
                    ->withPivot(['cantidad_actual', 'fecha_actualizacion'])
                    ->withTimestamps();
    }



}
