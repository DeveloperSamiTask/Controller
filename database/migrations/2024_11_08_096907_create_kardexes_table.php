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
        Schema::create('kardexes', function (Blueprint $table) {
            // 'module_id', 'kiosk_id', 'product_id', 'date', 'previous_quantity', 'quantity', 'current_quantity', 'user'
            $table->id();
            $table->foreignId('user_id');
            $table->foreignId('module_id');
            $table->foreignId('kiosk_id');
            $table->foreignId('product_id');
            $table->string('concept');
            $table->string('code')->nullable();
            $table->date('date');
            $table->decimal('previous_quantity', 8,2);
            $table->decimal('quantity', 8,2);
            $table->decimal('current_quantity', 8,2);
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
        Schema::dropIfExists('kardexes');
    }
};
