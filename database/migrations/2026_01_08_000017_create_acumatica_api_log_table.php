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
		Schema::create('acumatica_api_log', function (Blueprint $table) {
			$table->bigIncrements('id');
			$table->string('endpoint');
			$table->longText('payload')->nullable();
			$table->longText('response')->nullable();
			$table->string('status');
			$table->timestamps();
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('acumatica_api_log');
	}
};