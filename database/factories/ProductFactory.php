<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
	/**
	 * The name of the factory's corresponding model.
	 *
	 * @var string
	 */
	protected $model = Product::class;

	/**
	 * Define the model's default state.
	 *
	 * @return array<string, mixed>
	 */
	public function definition(): array
	{
		$category = Category::inRandomOrder()->first();
		
		return [
			'acumatica_product_id' => $this->faker->optional(0.7)->regexify('PROD[0-9]{6}'),
			'category_id' => $category ? $category->id : null,
			'name' => $this->faker->words(rand(2, 4), true),
			'sku' => strtoupper($this->faker->unique()->bothify('??###??')),
			'description' => $this->faker->paragraph(),
			'default_image_url' => 'https://via.placeholder.com/600x400?text=Product+Image',
			'price' => $this->faker->randomFloat(2, 5, 500),
			'stock' => $this->faker->numberBetween(0, 1000),
			'status' => $this->faker->randomElement(['active', 'inactive']),
		];
	}

	/**
	 * Indicate that the product has an Acumatica ID.
	 */
	public function withAcumaticaId(): static
	{
		return $this->state(fn (array $attributes) => [
			'acumatica_product_id' => 'PROD' . $this->faker->unique()->numerify('######'),
		]);
	}

	/**
	 * Indicate that the product does not have an Acumatica ID.
	 */
	public function withoutAcumaticaId(): static
	{
		return $this->state(fn (array $attributes) => [
			'acumatica_product_id' => null,
		]);
	}

	/**
	 * Indicate that the product is active.
	 */
	public function active(): static
	{
		return $this->state(fn (array $attributes) => [
			'status' => 'active',
		]);
	}

	/**
	 * Indicate that the product is inactive.
	 */
	public function inactive(): static
	{
		return $this->state(fn (array $attributes) => [
			'status' => 'inactive',
		]);
	}

	/**
	 * Indicate that the product has a specific category.
	 */
	public function withCategory(Category $category): static
	{
		return $this->state(fn (array $attributes) => [
			'category_id' => $category->id,
		]);
	}
}