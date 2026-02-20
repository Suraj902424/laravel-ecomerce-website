<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('order_names', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('first_name');
        $table->string('last_name');
        $table->string('email');
        $table->string('phone');
        $table->foreignId('country_id')->constrained();
        $table->text('address');
        $table->string('city');
        $table->string('state');
        $table->string('zip');
        $table->text('note')->nullable();
        $table->double('subtotal', 10, 2);
        $table->double('shipping', 10, 2);
        $table->double('grand_total', 10, 2);
        $table->string('payment_method');
        $table->enum('status', ['pending', 'shipped', 'delivered'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_names');
    }
};
