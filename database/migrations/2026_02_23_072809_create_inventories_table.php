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
        Schema::create('inventories', function (Blueprint $table) {
    $table->id();
    $table->string('sku_id');
    $table->string('location_id');
    $table->integer('qty');
    $table->timestamps();

    $table->unique(['sku_id','location_id']);

    $table->foreign('sku_id')->references('sku_id')->on('skus');
    $table->foreign('location_id')->references('location_id')->on('locations');
});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inventories');
    }
};
