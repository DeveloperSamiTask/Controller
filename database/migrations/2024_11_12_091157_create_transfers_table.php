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
        Schema::create('transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->foreignId('origin_module_id')->nullable();
            $table->foreignId('origin_kiosk_id')->nullable();
            $table->foreignId('destination_module_id')->nullable();
            $table->foreignId('destination_kiosk_id')->nullable();
            $table->integer('type_movement')->default(1); // 1: Transferencia, 2: Ingreso Directo, 3: Salida Directa
            $table->string('code')->nullable();
            $table->date('date');
            $table->boolean('status');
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
        Schema::dropIfExists('transfers');
    }
};
