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
		Schema::create('order_item', function (Blueprint $table) {
			$table->bigIncrements('id');
			$table->unsignedBigInteger('order_id');
			$table->unsignedBigInteger('product_id');
			$table->decimal('quantity', 12, 2);
			$table->decimal('unit_price', 12, 2);
			$table->decimal('total_price', 12, 2);
			
			// Foreign keys
			$table->foreign('order_id')->references('id')->on('order')->onDelete('cascade');
			$table->foreign('product_id')->references('id')->on('product');
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('order_item');
	}
};