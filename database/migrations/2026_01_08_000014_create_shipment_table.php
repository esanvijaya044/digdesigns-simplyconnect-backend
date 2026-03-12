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
		Schema::create('shipment', function (Blueprint $table) {
			$table->bigIncrements('id');
			$table->unsignedBigInteger('order_id');
			$table->string('tracking_number');
			$table->string('courier');
			$table->enum('status', ['pending', 'shipped', 'in_transit', 'delivered', 'failed']);
			$table->timestamp('shipped_at')->nullable();
			$table->timestamp('delivered_at')->nullable();
			
			// Foreign keys
			$table->foreign('order_id')->references('id')->on('order')->onDelete('cascade');
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('shipment');
	}
};