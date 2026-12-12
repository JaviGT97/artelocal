<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('direcciones', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->foreignId('user_id')->constrained()->cascadeOnDelete();
            $tabla->string('nombre_completo');
            $tabla->string('calle');
            $tabla->string('numero', 20);
            $tabla->string('piso')->nullable();
            $tabla->string('codigo_postal', 5);
            $tabla->string('localidad');
            $tabla->string('provincia');
            $tabla->string('telefono', 20);
            $tabla->boolean('predeterminada')->default(false);
            $tabla->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('direcciones');
    }
};
