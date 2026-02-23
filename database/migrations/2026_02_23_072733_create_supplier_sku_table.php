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
       Schema::create('supplier_sku', function (Blueprint $table) {
    $table->id();
    $table->string('supplier_id');
    $table->string('sku_id');
    $table->integer('lead_time_days')->nullable();
    $table->decimal('price',12,2)->nullable();
    $table->timestamps();

    $table->foreign('supplier_id')->references('supplier_id')->on('suppliers');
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
        Schema::dropIfExists('supplier_sku');
    }
};
