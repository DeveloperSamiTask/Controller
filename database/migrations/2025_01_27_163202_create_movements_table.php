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
        Schema::create('movements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // <-- Permitir NULL
            $table->unsignedBigInteger('module_id');
            $table->unsignedBigInteger('kiosk_id');
            $table->unsignedBigInteger('product_id');
            $table->string('type');
            $table->string('note')->nullable();
            $table->float('quantity');
            $table->date('movement_date');
            $table->string('doc_type')->nullable();
            $table->string('doc_serie')->nullable();
            $table->string('doc_file')->nullable();

            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('module_id')->references('id')->on('modules')->onDelete('cascade');
            $table->foreign('kiosk_id')->references('id')->on('kiosks')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('movements');
    }
};
