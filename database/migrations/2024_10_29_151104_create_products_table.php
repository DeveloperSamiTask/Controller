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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique()->nullable();
            $table->string('sku_starsoft')->unique()->nullable();
            $table->text('description');
            $table->integer('position');
            $table->foreignId('group_id');
            $table->string('unit_measure');
            $table->string('category_code');
            $table->string('family_code');
            $table->string('line_code');
            $table->string('group_code'); // Necesario para la clave foránea a groups
            $table->text('parafait_description')->nullable();
            $table->text('description_book')->nullable();
            $table->timestamps();

            $table->foreign('category_code')->references('code')->on('categories')->onDelete('cascade');
            $table->foreign('family_code')->references('code')->on('families')->onDelete('cascade');
            $table->foreign('line_code')->references('code')->on('lines')->onDelete('cascade');
            $table->foreign('group_code')->references('code')->on('groups')->onDelete('cascade'); // Correcto
            $table->foreign('unit_measure')->references('code')->on('unit_measures')->onDelete('cascade'); // Correcto
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
};
