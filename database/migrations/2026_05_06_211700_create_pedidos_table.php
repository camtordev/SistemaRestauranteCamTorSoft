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
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mesa_id')->constrained('mesas')->onDelete('restrict');
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->enum('estado', [
                'pendiente',
                'en_preparacion',
                'listo_servir',
                'pendiente_pago',
                'completado',
                'cancelado'
            ])->default('pendiente');
            $table->decimal('subtotal', 8, 2)->default(0);
            $table->decimal('impuesto', 8, 2)->default(0);
            $table->decimal('total', 8, 2)->default(0);
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
