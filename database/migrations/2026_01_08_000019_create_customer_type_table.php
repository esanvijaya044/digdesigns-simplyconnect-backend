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
		Schema::create('customer_type', function (Blueprint $table) {
			$table->bigIncrements('id');
			$table->string('acumatica_value')->index();
			$table->string('name');
			$table->text('description')->nullable();
			$table->string('payment_term')->nullable();
			$table->decimal('credit_limit', 12, 2)->nullable();
			$table->boolean('is_active')->default(true);
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('customer_type');
	}
};