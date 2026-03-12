<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductImage>
 */
class ProductImageFactory extends Factory
{
	/**
	 * The name of the factory's corresponding model.
	 *
	 * @var string
	 */
	protected $model = ProductImage::class;

	/**
	 * Define the model's default state.
	 *
	 * @return array<string, mixed>
	 */
	public function definition(): array
	{
		return [
			'product_id' => Product::factory(),
			'image_url' => 'https://via.placeholder.com/600x400?text=Product+Image+' . $this->faker->numberBetween(1, 100),
			'is_default' => false,
			'wp_media_id' => $this->faker->optional(0.3)->numberBetween(1000, 9999),
		];
	}

	/**
	 * Indicate that the image is the default for the product.
	 */
	public function default(): static
	{
		return $this->state(fn (array $attributes) => [
			'is_default' => true,
		]);
	}
}