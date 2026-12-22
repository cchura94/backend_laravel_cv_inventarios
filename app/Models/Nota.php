<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nota extends Model
{
    public function clienteproveedor(){
        return $this->belongsTo(Nota::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
    
}
