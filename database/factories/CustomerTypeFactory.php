<?php

namespace Database\Factories;

use App\Models\CustomerType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CustomerType>
 */
class CustomerTypeFactory extends Factory
{
	/**
	 * The name of the factory's corresponding model.
	 *
	 * @var string
	 */
	protected $model = CustomerType::class;

	/**
	 * Define the model's default state.
	 *
	 * @return array<string, mixed>
	 */
	public function definition(): array
	{
		$paymentTerms = ['Net 30', 'Net 45', 'Due on Receipt', 'Net 60'];
		
		return [
			'acumatica_value' => strtoupper($this->faker->unique()->lexify('???')),
			'name' => $this->faker->unique()->words(2, true),
			'payment_term' => $this->faker->randomElement($paymentTerms),
			'credit_limit' => $this->faker->randomFloat(2, 1000, 50000),
			'is_active' => true,
		];
	}
}