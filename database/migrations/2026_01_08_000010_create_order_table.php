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
		Schema::create('order', function (Blueprint $table) {
			$table->bigIncrements('id');
			$table->string('order_number')->unique();
			$table->unsignedBigInteger('rep_id');
			$table->unsignedBigInteger('customer_id');
			$table->string('acumatica_order_id')->nullable();
			$table->decimal('total', 12, 2);
			$table->decimal('sub_total', 12, 2);
			$table->string('pdf_url')->nullable();
			$table->boolean('split_ship_preview')->default(false);
			$table->string('tracking_number')->nullable();
			$table->date('shipping_date')->nullable();
			$table->date('delivery_date')->nullable();
			$table->text('notes')->nullable();
			$table->string('sync_status')->default('pending')->nullable();
			$table->enum('status', ['draft', 'pending', 'processing', 'shipped', 'delivered', 'cancelled']);
			$table->timestamps();
			
			// Foreign keys
			$table->foreign('rep_id')->references('id')->on('users');
			$table->foreign('customer_id')->references('id')->on('customer');
			
			// Indexes
			$table->index('order_number');
			$table->index('acumatica_order_id');
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('order');
	}
};