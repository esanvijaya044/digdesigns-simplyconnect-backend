<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		$categories = [
			['name' => 'Accessories'],
			['name' => 'T-Shirts'],
			['name' => 'Dresses'],
			['name' => 'Shorts'],
			['name' => 'Bags'],
			['name' => 'Hats'],
			['name' => 'Drinkware'],
			['name' => 'Kids'],
		];

		foreach ($categories as $category) {
			Category::updateOrCreate(
				['name' => $category['name']],
				$category
			);
		}
	}
}