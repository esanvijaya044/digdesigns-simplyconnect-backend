<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		// Get all categories
		$categories = Category::all();
		
		// Create products for each category
		foreach ($categories as $category) {
			// Create 4-7 products per category
			$productsCount = rand(4, 7);
			
			for ($i = 0; $i < $productsCount; $i++) {
				// 70% of products will have Acumatica IDs
				$hasAcumaticaId = (bool) rand(0, 100) <= 70;
				
				// 80% of products will be active
				$isActive = (bool) rand(0, 100) <= 80;
				
				// Create the product
				$product = Product::factory()
					->withCategory($category);
				
				if ($hasAcumaticaId) {
					$product = $product->withAcumaticaId();
				} else {
					$product = $product->withoutAcumaticaId();
				}
				
				if ($isActive) {
					$product = $product->active();
				} else {
					$product = $product->inactive();
				}
				
				$product->create();
			}
		}
		
		// Ensure we have at least 30 products total
		$existingCount = Product::count();
		$additionalCount = max(0, 30 - $existingCount);
		
		if ($additionalCount > 0) {
			Product::factory()
				->count($additionalCount)
				->create();
		}
	}
}