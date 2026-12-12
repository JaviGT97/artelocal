<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registros_actividad', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $tabla->string('accion', 50)->index();
            $tabla->string('entidad', 50)->index();
            $tabla->unsignedBigInteger('entidad_id')->nullable()->index();
            $tabla->text('descripcion');
            $tabla->json('datos')->nullable();
            $tabla->string('direccion_ip', 45)->nullable();
            $tabla->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registros_actividad');
    }
};
