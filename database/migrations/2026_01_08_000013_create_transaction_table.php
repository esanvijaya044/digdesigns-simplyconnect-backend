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
		Schema::create('transaction', function (Blueprint $table) {
			$table->bigIncrements('id');
			$table->unsignedBigInteger('customer_id');
			$table->enum('type', ['payment', 'refund', 'credit', 'debit']);
			$table->string('reference_id')->nullable();
			$table->string('reference_number')->nullable();
			$table->decimal('amount', 12, 2);
			$table->string('description')->nullable();
			$table->enum('status', ['pending', 'completed', 'failed', 'cancelled']);
			$table->json('metadata')->nullable();
			$table->timestamps();
			
			// Foreign keys
			$table->foreign('customer_id')->references('id')->on('customer');
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('transaction');
	}
};