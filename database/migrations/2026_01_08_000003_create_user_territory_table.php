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
		Schema::create('user_territory', function (Blueprint $table) {
			$table->bigIncrements('id');
			$table->unsignedBigInteger('user_id');
			$table->unsignedBigInteger('territory_id');
			
			// Foreign keys
			$table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
			$table->foreign('territory_id')->references('id')->on('territory')->onDelete('cascade');
			
			// Unique constraint to prevent duplicates
			$table->unique(['user_id', 'territory_id']);
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('user_territory');
	}
};