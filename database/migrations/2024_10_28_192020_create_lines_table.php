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
        Schema::create('lines', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->nullable(); // Código único para la línea
            $table->string('family_code'); // Código de la familia relacionado con families.code
            $table->string('name'); // Nombre de la línea
            $table->timestamps();

            // Definimos la clave foránea que relaciona family_code con code en families
            $table->foreign('family_code')->references('code')->on('families')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lines');
    }
};
