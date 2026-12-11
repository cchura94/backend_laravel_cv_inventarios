<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id(); // id
            
            $table->string("nombre", 200);
            $table->text("descripcion")->nullable();
            $table->string("marca")->nullable();
            $table->bigInteger("categoria_id")->unsigned();
            $table->decimal("precio_venta_actual", 12, 2)->default(0);
            $table->string("imagen")->nullable();
            $table->boolean("estado")->default(true);

            $table->foreign("categoria_id")->references("id")->on("categorias");

            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
