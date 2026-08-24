<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('works', function (Blueprint $table) {
            $table->id();

            // Relaciones
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('quote_id')->nullable()->constrained('quotes')->nullOnDelete();

            // Datos principales
            $table->string('title');
            $table->text('description')->nullable();
            
            // IMPORTANTE: start_date para coincidir con tu controlador
            $table->date('start_date'); 
            $table->date('end_date')->nullable();

            // Estado (soporta el valor que envías desde el formulario)
            $table->string('status')->default('pending');

            // Datos económicos
            $table->decimal('hours', 8, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            
            // Extras
            $table->text('notes')->nullable();
            
            // Order ID (Si lo usas para numeración interna)
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('works');
    }
};