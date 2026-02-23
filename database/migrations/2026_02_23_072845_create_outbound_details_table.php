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
        Schema::create('outbound_details', function (Blueprint $table) {
    $table->id();
    $table->string('outbound_id');
    $table->string('sku_id');
    $table->integer('qty');
    $table->integer('allocated_qty')->default(0);
    $table->integer('picked_qty')->default(0);
    $table->integer('shipped_qty')->default(0);
    $table->string('status');
    $table->timestamps();

    $table->foreign('outbound_id')->references('outbound_id')->on('outbounds')->cascadeOnDelete();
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
        Schema::dropIfExists('outbound_details');
    }
};
