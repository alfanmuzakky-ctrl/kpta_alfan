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
        Schema::create('outbounds', function (Blueprint $table) {
    $table->string('outbound_id')->primary();
    $table->string('customer_id');
    $table->date('date');
    $table->string('reference_no')->nullable();
    $table->string('status');
    $table->text('notes')->nullable();
    $table->timestamps();

    $table->foreign('customer_id')->references('customer_id')->on('customers');
});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('outbounds');
    }
};
