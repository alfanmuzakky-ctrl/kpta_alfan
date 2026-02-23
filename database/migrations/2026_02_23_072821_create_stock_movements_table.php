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
        Schema::create('stock_movements', function (Blueprint $table) {
    $table->id();
    $table->string('sku_id');
    $table->string('from_location')->nullable();
    $table->string('to_location')->nullable();
    $table->integer('qty');
    $table->string('type');
    $table->string('reference_id')->nullable();
    $table->string('reference_type')->nullable();
    $table->timestamps();

    $table->foreign('sku_id')->references('sku_id')->on('skus');
});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('stock_movements');
    }
};
