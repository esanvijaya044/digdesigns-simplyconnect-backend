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
		Schema::create('customer', function (Blueprint $table) {
			$table->bigIncrements('id');
			$table->string('acumatica_customer_id')->nullable();
			$table->string('name');
			$table->string('contact_person')->nullable();
			$table->string('phone')->nullable();
			$table->string('email')->nullable();
			$table->unsignedBigInteger('territory_id')->nullable();
			$table->unsignedBigInteger('customer_type_id');
			$table->string('payment_term')->nullable();
			$table->string('credit_limit')->nullable();
			$table->string('current_balance')->nullable();
			$table->enum('status', ['Inactive', 'Active', 'On Hold', 'One-Time', 'Credit Hold']);
			$table->foreignId('salesperson_id')
					->nullable()
					->constrained('users')
					->nullOnDelete();
			
			// Index
			$table->index('acumatica_customer_id');
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('customer');
	}
};