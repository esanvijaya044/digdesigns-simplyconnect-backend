<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;

class ProductImageSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		// Get all products
		$products = Product::all();
		
		foreach ($products as $product) {
			// Create 1-3 images for each product
			$imageCount = rand(1, 3);
			
			// Create the default image first
			ProductImage::factory()
				->default()
				->create([
					'product_id' => $product->id,
					'image_url' => 'https://via.placeholder.com/600x400?text=' . urlencode($product->name),
				]);
			
			// Create additional images if needed
			for ($i = 1; $i < $imageCount; $i++) {
				ProductImage::factory()
					->create([
						'product_id' => $product->id,
						'image_url' => 'https://via.placeholder.com/600x400?text=' . urlencode($product->name) . '+' . $i,
					]);
			}
			
			// Update the product's default_image_url to match the default image
			$defaultImage = $product->images()->where('is_default', true)->first();
			if ($defaultImage) {
				$product->default_image_url = $defaultImage->image_url;
				$product->save();
			}
		}
	}
}