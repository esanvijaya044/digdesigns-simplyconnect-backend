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
		Schema::create('product', function (Blueprint $table) {
			$table->bigIncrements('id');
			$table->string('acumatica_product_id')->nullable();
			$table->unsignedBigInteger('category_id');
			$table->string('name');
			$table->string('sku');
			$table->text('description')->nullable();
			$table->string('default_image_url')->nullable();
			$table->decimal('price', 12, 2);
			$table->decimal('stock', 12, 2)->default(0);
			$table->enum('status', ['active', 'inactive', 'discontinued']);
			
			// Foreign keys
			$table->foreign('category_id')->references('id')->on('category');
			
			// Indexes
			$table->index('acumatica_product_id');
			$table->index('sku');
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('product');
	}
};