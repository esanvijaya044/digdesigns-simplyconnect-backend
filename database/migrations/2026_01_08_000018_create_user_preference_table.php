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
		Schema::create('user_preference', function (Blueprint $table) {
			$table->bigIncrements('id');
			$table->unsignedBigInteger('user_id');
			$table->string('language')->default('en');
			$table->string('date_format')->default('Y-m-d');
			$table->string('timezone')->default('UTC');
			$table->string('currency')->default('USD');
			$table->boolean('push_notifications')->default(true);
			$table->boolean('email_notifications')->default(true);
			$table->boolean('order_updates')->default(true);
			$table->boolean('auto_sync')->default(true);
			
			// Foreign keys
			$table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
			
			// Unique constraint to ensure one preference set per user
			$table->unique('user_id');
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('user_preference');
	}
};