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
        Schema::create('families', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->nullable(); // Código único para la familia (por ejemplo, "01" para Bebidas)
            $table->string('name'); // Nombre descriptivo de la familia (ej. Bebidas, Alimentos)
            $table->string('description')->nullable(); // Descripción adicional de la familia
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
        Schema::dropIfExists('families');
    }
};
