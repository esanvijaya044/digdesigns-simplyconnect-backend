<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
	/**
	 * The name of the factory's corresponding model.
	 *
	 * @var string
	 */
	protected $model = Order::class;

	/**
	 * Define the model's default state.
	 *
	 * @return array<string, mixed>
	 */
	public function definition(): array
	{
		$status = $this->faker->randomElement(['draft', 'pending', 'processing', 'shipped', 'delivered', 'cancelled']);
		$syncStatus = $status === 'draft' ? null : $this->faker->randomElement(['pending', 'synced', 'failed']);
		$acumaticaOrderId = 'ORD' . $this->faker->unique()->numerify('######');
		
		return [
			'order_number' => 'SC-' . $this->faker->unique()->numerify('######'),
			'rep_id' => User::where('role', 'sales_rep')->inRandomOrder()->first() ?? User::factory()->salesRep(),
			'customer_id' => Customer::inRandomOrder()->first() ?? Customer::factory(),
			'acumatica_order_id' => $acumaticaOrderId,
			'total' => 0, // Will be calculated later
			'sub_total' => 0, // Will be calculated later
			'pdf_url' => $this->faker->optional(0.3)->url(),
			'split_ship_preview' => $this->faker->boolean(10),
			'tracking_number' => in_array($status, ['shipped', 'delivered']) ? $this->faker->optional(0.7)->bothify('?#?#?#?#?#') : null,
			'shipping_date' => in_array($status, ['shipped', 'delivered']) ? $this->faker->optional(0.7)->dateTimeBetween('-1 month', 'now') : null,
			'delivery_date' => $status === 'delivered' ? $this->faker->optional(0.5)->dateTimeBetween('now', '+1 month') : null,
			'notes' => $this->faker->optional(0.3)->sentence(),
			'sync_status' => $syncStatus,
			'status' => $status,
			'created_at' => $this->faker->dateTimeBetween('-3 months', 'now'),
			'updated_at' => $this->faker->dateTimeBetween('-3 months', 'now'),
		];
	}

	/**
	 * Indicate that the order is a draft.
	 */
	public function draft(): static
	{
		return $this->state(fn (array $attributes) => [
			'status' => 'draft',
			'sync_status' => null,
			'acumatica_order_id' => null,
		]);
	}

	/**
	 * Indicate that the order is submitted.
	 */
	public function submitted(): static
	{
		return $this->pending();
	}

	/**
	 * Indicate that the order is pending.
	 */
	public function pending(): static
	{
		return $this->state(fn (array $attributes) => [
			'status' => 'pending',
			'sync_status' => 'pending',
			'acumatica_order_id' => null,
		]);
	}

	/**
	 * Indicate that the order is processing.
	 */
	public function processing(): static
	{
		return $this->state(fn (array $attributes) => [
			'status' => 'processing',
			'sync_status' => 'synced',
			'acumatica_order_id' => 'ORD' . $this->faker->unique()->numerify('######'),
		]);
	}

	/**
	 * Indicate that the order is shipped.
	 */
	public function shipped(): static
	{
		return $this->state(fn (array $attributes) => [
			'status' => 'shipped',
			'sync_status' => 'synced',
			'acumatica_order_id' => 'ORD' . $this->faker->unique()->numerify('######'),
			'tracking_number' => $this->faker->bothify('?#?#?#?#?#'),
			'shipping_date' => $this->faker->dateTimeBetween('-1 month', '-1 week'),
		]);
	}

	/**
	 * Indicate that the order is delivered.
	 */
	public function delivered(): static
	{
		return $this->state(fn (array $attributes) => [
			'status' => 'delivered',
			'sync_status' => 'synced',
			'acumatica_order_id' => 'ORD' . $this->faker->unique()->numerify('######'),
			'tracking_number' => $this->faker->bothify('?#?#?#?#?#'),
			'shipping_date' => $this->faker->dateTimeBetween('-1 month', '-1 week'),
			'delivery_date' => $this->faker->dateTimeBetween('-1 week', 'now'),
		]);
	}

	/**
	 * Indicate that the order is cancelled.
	 */
	public function cancelled(): static
	{
		return $this->state(fn (array $attributes) => [
			'status' => 'cancelled',
			'sync_status' => $this->faker->randomElement(['synced', 'failed']),
			'acumatica_order_id' => $this->faker->optional(0.5)->regexify('ORD[0-9]{6}'),
		]);
	}
}