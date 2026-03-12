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
		Schema::create('sync_log', function (Blueprint $table) {
			$table->bigIncrements('id');
			$table->enum('entity_type', ['order', 'customer', 'product', 'payment']);
			$table->unsignedBigInteger('entity_id');
			$table->enum('status', ['pending', 'success', 'failed', 'retrying']);
			$table->text('error_message')->nullable();
			$table->integer('attempt_count')->default(0);
			$table->timestamp('last_attempt_at')->nullable();
			$table->timestamps();
			
			// Index for quick lookups
			$table->index(['entity_type', 'entity_id']);
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('sync_log');
	}
};