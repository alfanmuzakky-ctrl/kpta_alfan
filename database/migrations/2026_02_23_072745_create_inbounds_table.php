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
        Schema::create('inbounds', function (Blueprint $table) {
    $table->string('inbound_id')->primary();
    $table->string('supplier_id');
    $table->date('date');
    $table->string('reference_no')->nullable();
    $table->string('status');
    $table->text('notes')->nullable();
    $table->timestamps();

    $table->foreign('supplier_id')->references('supplier_id')->on('suppliers');
});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inbounds');
    }
};
