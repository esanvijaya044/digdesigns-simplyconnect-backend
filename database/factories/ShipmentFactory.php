<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Shipment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Shipment>
 */
class ShipmentFactory extends Factory
{
	/**
	 * The name of the factory's corresponding model.
	 *
	 * @var string
	 */
	protected $model = Shipment::class;

	/**
	 * Define the model's default state.
	 *
	 * @return array<string, mixed>
	 */
	public function definition(): array
	{
		$status = $this->faker->randomElement(['pending', 'shipped', 'in_transit', 'delivered']);
		$shippedAt = null;
		$deliveredAt = null;
		
		if (in_array($status, ['shipped', 'in_transit', 'delivered'])) {
			$shippedAt = $this->faker->dateTimeBetween('-1 month', '-1 week');
		}
		
		if ($status === 'delivered') {
			$deliveredAt = $this->faker->dateTimeBetween($shippedAt, 'now');
		}
		
		return [
			'order_id' => Order::factory(),
			'tracking_number' => $this->faker->bothify('?#?#?#?#?#'),
			'courier' => $this->faker->randomElement(['UPS', 'FedEx', 'USPS', 'DHL']),
			'status' => $status,
			'shipped_at' => $shippedAt,
			'delivered_at' => $deliveredAt,
		];
	}

	/**
	 * Indicate that the shipment is pending.
	 */
	public function pending(): static
	{
		return $this->state(fn (array $attributes) => [
			'status' => 'pending',
			'shipped_at' => null,
			'delivered_at' => null,
		]);
	}

	/**
	 * Indicate that the shipment is shipped.
	 */
	public function shipped(): static
	{
		return $this->state(fn (array $attributes) => [
			'status' => 'shipped',
			'shipped_at' => $this->faker->dateTimeBetween('-1 month', '-1 week'),
			'delivered_at' => null,
		]);
	}

	/**
	 * Indicate that the shipment is in transit.
	 */
	public function inTransit(): static
	{
		return $this->state(fn (array $attributes) => [
			'status' => 'in_transit',
			'shipped_at' => $this->faker->dateTimeBetween('-1 month', '-1 week'),
			'delivered_at' => null,
		]);
	}

	/**
	 * Indicate that the shipment is delivered.
	 */
	public function delivered(): static
	{
		$shippedAt = $this->faker->dateTimeBetween('-1 month', '-1 week');
		
		return $this->state(fn (array $attributes) => [
			'status' => 'delivered',
			'shipped_at' => $shippedAt,
			'delivered_at' => $this->faker->dateTimeBetween($shippedAt, 'now'),
		]);
	}
}