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
		Schema::create('customer_addresses', function (Blueprint $table) {
			$table->bigIncrements('id');
			$table->unsignedBigInteger('customer_id');
			$table->enum('type', ['billing', 'shipping', 'both']);
			$table->string('address_1');
			$table->string('address_2')->nullable();
			$table->string('city');
			$table->string('state');
			$table->string('zip');
			$table->string('country');
			
			// Foreign keys
			$table->foreign('customer_id')->references('id')->on('customer')->onDelete('cascade');
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('customer_addresses');
	}
};