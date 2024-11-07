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
        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->nullable(); // Código principal del grupo, ej. "01", "02", etc.
            $table->string('family_code'); // Código de subgrupo, ej. "001"
            $table->string('line_code'); // Código de ítem, ej. "0001", "0002"
            $table->string('name'); // Nombre del grupo o ítem
            $table->timestamps();

            $table->foreign('family_code')->references('code')->on('families')->onDelete('cascade');
            $table->foreign('line_code')->references('code')->on('lines')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('groups');
    }
};
