<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	/**
	 * Run the migrations.
	 */
	public function up(): void
	{
		Schema::create('customer_payment_method', function (Blueprint $table) {
			$table->bigIncrements('id');
			$table->unsignedBigInteger('customer_id');
			$table->string('token');
			$table->string('method_type');
			$table->string('last4')->nullable();
			$table->string('expiration')->nullable();
			$table->boolean('is_default')->default(false);
			
			// Foreign keys
			$table->foreign('customer_id')->references('id')->on('customer')->onDelete('cascade');
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('customer_payment_method');
	}
};