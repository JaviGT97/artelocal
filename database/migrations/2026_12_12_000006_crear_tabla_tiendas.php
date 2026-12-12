<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tiendas', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $tabla->string('nombre');
            $tabla->string('slug')->unique();
            $tabla->text('descripcion')->nullable();
            $tabla->string('localidad')->nullable();
            $tabla->string('plan', 20)->default('semilla');
            $tabla->boolean('activa')->default(true);
            $tabla->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tiendas');
    }
};
