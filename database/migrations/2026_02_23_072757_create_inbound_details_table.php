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
        Schema::create('inbound_details', function (Blueprint $table) {
    $table->id();
    $table->string('inbound_id');
    $table->string('sku_id');
    $table->integer('qty');
    $table->integer('received_qty')->default(0);
    $table->string('status');
    $table->timestamps();

    $table->foreign('inbound_id')->references('inbound_id')->on('inbounds')->cascadeOnDelete();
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
        Schema::dropIfExists('inbound_details');
    }
};
