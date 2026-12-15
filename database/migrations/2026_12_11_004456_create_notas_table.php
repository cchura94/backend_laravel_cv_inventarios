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
        Schema::create('notas', function (Blueprint $table) {
            $table->id();
            $table->string("tipo_nota")->default("VENTA");
            $table->dateTime("fecha");
            $table->bigInteger("clienteproveedor_id")->unsigned();
            $table->bigInteger("user_id")->unsigned();
            $table->text("observaciones")->nullable();

            $table->foreign("clienteproveedor_id")->references("id")->on("clienteproveedors");
            $table->foreign("user_id")->references("id")->on("users");

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notas');
    }
};
