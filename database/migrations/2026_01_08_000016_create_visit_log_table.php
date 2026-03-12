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
		Schema::create('visit_log', function (Blueprint $table) {
			$table->bigIncrements('id');
			$table->unsignedBigInteger('user_id');
			$table->unsignedBigInteger('customer_id');
			$table->text('notes')->nullable();
			$table->json('photos')->nullable();
			$table->enum('type', ['sales', 'support', 'delivery', 'other']);
			$table->string('status');
			$table->timestamps();
			
			// Foreign keys
			$table->foreign('user_id')->references('id')->on('users');
			$table->foreign('customer_id')->references('id')->on('customer');
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('visit_log');
	}
};