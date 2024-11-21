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
        Schema::create('recipe_sales', function (Blueprint $table) {
            $table->id(); // ID único para la venta
            $table->unsignedBigInteger('recipe_id'); // Relación con la receta
            $table->unsignedBigInteger('module_id'); // Relación con el módulo
            $table->unsignedBigInteger('kiosk_id'); // Relación con el kiosko
            $table->integer('quantity'); // Cantidad total vendida
            $table->date('sale_date'); // Fecha de la venta
            $table->unsignedBigInteger('user_id')->nullable(); // Usuario que realizó el registro
            $table->text('observation')->nullable(); // Observaciones adicionales
            $table->timestamps(); // Fechas de creación y actualización

            // Claves foráneas
            $table->foreign('recipe_id')->references('id')->on('recipes')->onDelete('cascade');
            $table->foreign('module_id')->references('id')->on('modules')->onDelete('cascade');
            $table->foreign('kiosk_id')->references('id')->on('kiosks')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('recipe_sales');
    }
};
