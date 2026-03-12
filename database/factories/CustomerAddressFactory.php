<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\CustomerAddress;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CustomerAddress>
 */
class CustomerAddressFactory extends Factory
{
	/**
	 * The name of the factory's corresponding model.
	 *
	 * @var string
	 */
	protected $model = CustomerAddress::class;

	/**
	 * Define the model's default state.
	 *
	 * @return array<string, mixed>
	 */
	public function definition(): array
	{
		return [
			'customer_id' => Customer::factory(),
			'type' => $this->faker->randomElement(['billing', 'shipping']),
			'address_1' => $this->faker->streetAddress(),
			'address_2' => $this->faker->optional(0.3)->secondaryAddress(),
			'city' => $this->faker->city(),
			'state' => $this->faker->stateAbbr(),
			'zip' => $this->faker->postcode(),
			'country' => 'USA',
		];
	}

	/**
	 * Indicate that the address is a billing address.
	 */
	public function billing(): static
	{
		return $this->state(fn (array $attributes) => [
			'type' => 'billing',
		]);
	}

	/**
	 * Indicate that the address is a shipping address.
	 */
	public function shipping(): static
	{
		return $this->state(fn (array $attributes) => [
			'type' => 'shipping',
		]);
	}
}