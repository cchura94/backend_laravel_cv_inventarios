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
        Schema::create('clienteproveedors', function (Blueprint $table) {
            $table->id();
            $table->string("tipo", 20)->default("CLIENTE");
            $table->string("razon_social")->nullable();
            $table->string("nombre_completo")->nullable();
            $table->string("nro_identificacion")->nullable();
            $table->string("telefono", 30)->nullable();
            $table->string("correo", 250)->nullable();
            $table->boolean("estado")->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clienteproveedors');
    }
};
