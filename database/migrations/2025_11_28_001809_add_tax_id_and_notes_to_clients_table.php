<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            // SOLO añadimos tax_id, porque notes ya existe
            if (!Schema::hasColumn('clients', 'tax_id')) {
                $table->string('tax_id', 50)->nullable()->after('address');
            }
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            // Solo eliminamos tax_id si existe
            if (Schema::hasColumn('clients', 'tax_id')) {
                $table->dropColumn('tax_id');
            }
        });
    }
};