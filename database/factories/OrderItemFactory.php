<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OrderItem>
 */
class OrderItemFactory extends Factory
{
	/**
	 * The name of the factory's corresponding model.
	 *
	 * @var string
	 */
	protected $model = OrderItem::class;

	/**
	 * Define the model's default state.
	 *
	 * @return array<string, mixed>
	 */
	public function definition(): array
	{
		$product = Product::where('status', 'active')->inRandomOrder()->first();
		$quantity = $this->faker->numberBetween(1, 10);
		$unitPrice = $product ? $product->price : $this->faker->randomFloat(2, 5, 500);
		$totalPrice = $quantity * $unitPrice;
		
		return [
			'order_id' => Order::factory(),
			'product_id' => $product ? $product->id : Product::factory()->active(),
			'quantity' => $quantity,
			'unit_price' => $unitPrice,
			'total_price' => $totalPrice,
		];
	}

	/**
	 * Configure the model factory.
	 */
	public function configure(): static
	{
		return $this->afterMaking(function (OrderItem $orderItem) {
			// Calculate the total price
			$orderItem->total_price = $orderItem->quantity * $orderItem->unit_price;
		});
	}
}