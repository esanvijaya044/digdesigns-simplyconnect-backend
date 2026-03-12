<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\CustomerType;
use App\Models\Territory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Customer>
 */
class CustomerFactory extends Factory
{
	/**
	 * The name of the factory's corresponding model.
	 *
	 * @var string
	 */
	protected $model = Customer::class;

	/**
	 * Define the model's default state.
	 *
	 * @return array<string, mixed>
	 */
	public function definition(): array
	{
		$customerType = CustomerType::inRandomOrder()->first();
		$territory = Territory::inRandomOrder()->first();
		$salesperson = User::where('role', 'sales_rep')->inRandomOrder()->first();

		return [
			'acumatica_customer_id' => $this->faker->optional(0.7)->regexify('CUST[0-9]{6}'),
			'name' => $this->faker->company(),
			'contact_person' => $this->faker->name(),
			'phone' => $this->faker->phoneNumber(),
			'territory_id' => $territory ? $territory->id : null,
			'customer_type_id' => $customerType ? $customerType->id : null,
			'payment_term' => $customerType ? $customerType->payment_term : 'Net 30',
			'salesperson_id' => $salesperson->id,
			'status' => $this->faker->randomElement(['Inactive', 'Active', 'On Hold', 'One-Time', 'Credit Hold']),
		];
	}

	/**
	 * Indicate that the customer has an Acumatica ID.
	 */
	public function withAcumaticaId(): static
	{
		return $this->state(fn (array $attributes) => [
			'acumatica_customer_id' => 'CUST' . $this->faker->unique()->numerify('######'),
		]);
	}

	/**
	 * Indicate that the customer does not have an Acumatica ID.
	 */
	public function withoutAcumaticaId(): static
	{
		return $this->state(fn (array $attributes) => [
			'acumatica_customer_id' => null,
		]);
	}

	/**
	 * Indicate that the customer has a specific customer type.
	 */
	public function withCustomerType(CustomerType $customerType): static
	{
		return $this->state(fn (array $attributes) => [
			'customer_type_id' => $customerType->id,
			'payment_term' => $customerType->payment_term,
		]);
	}

	/**
	 * Indicate that the customer has a specific territory.
	 */
	public function withTerritory(Territory $territory): static
	{
		return $this->state(fn (array $attributes) => [
			'territory_id' => $territory->id,
		]);
	}
}