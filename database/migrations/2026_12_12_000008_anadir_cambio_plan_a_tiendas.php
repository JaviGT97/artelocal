<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tiendas', function (Blueprint $tabla) {
            $tabla->timestamp('plan_actualizado_en')->nullable()->after('plan');
        });
    }

    public function down(): void
    {
        Schema::table('tiendas', function (Blueprint $tabla) {
            $tabla->dropColumn('plan_actualizado_en');
        });
    }
};
