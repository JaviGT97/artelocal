<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('productos', function (Blueprint $tabla) {
            $tabla->foreignId('tienda_id')->nullable()->after('categoria_id')->constrained('tiendas')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('productos', function (Blueprint $tabla) {
            $tabla->dropConstrainedForeignId('tienda_id');
        });
    }
};
