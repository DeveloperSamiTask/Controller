<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade'); // Pedido
            $table->foreignId('product_id')->nullable()->constrained('products')->onDelete('cascade'); // Producto (puede ser nulo para eventos generales)
            $table->enum('event_type', [
                'order_created',
                'product_increased',
                'product_decreased',
                'product_removed',
                'order_authorized',
                'order_received',
                'order_canceled' // 🔹 Agregado para registrar cancelaciones
            ]); // Tipo de evento
            $table->integer('previous_quantity')->nullable(); // Cantidad anterior
            $table->integer('new_quantity')->nullable(); // Cantidad actualizada
            $table->foreignId('approved_by')->nullable()->constrained('users'); // Usuario que aprobó
            $table->text('reason')->nullable(); // Motivo del cambio
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('order_history');
    }
};
