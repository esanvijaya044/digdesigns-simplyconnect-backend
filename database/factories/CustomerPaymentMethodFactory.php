<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\CustomerPaymentMethod;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CustomerPaymentMethod>
 */
class CustomerPaymentMethodFactory extends Factory
{
	/**
	 * The name of the factory's corresponding model.
	 *
	 * @var string
	 */
	protected $model = CustomerPaymentMethod::class;

	/**
	 * Define the model's default state.
	 *
	 * @return array<string, mixed>
	 */
	public function definition(): array
	{
		$methodType = $this->faker->randomElement(['card', 'bank', 'paypal']);
		$last4 = null;
		$expiration = null;
		
		if ($methodType === 'card') {
			$last4 = $this->faker->numerify('####');
			$expiration = $this->faker->dateTimeBetween('+1 month', '+4 years')->format('m/Y');
		} elseif ($methodType === 'bank') {
			$last4 = $this->faker->numerify('####');
		}
		
		return [
			'customer_id' => Customer::factory(),
			'token' => 'tok_' . $this->faker->regexify('[a-zA-Z0-9]{24}'),
			'method_type' => $methodType,
			'last4' => $last4,
			'expiration' => $expiration,
			'is_default' => false,
		];
	}

	/**
	 * Indicate that the payment method is a credit card.
	 */
	public function card(): static
	{
		return $this->state(fn (array $attributes) => [
			'method_type' => 'card',
			'last4' => $this->faker->numerify('####'),
			'expiration' => $this->faker->dateTimeBetween('+1 month', '+4 years')->format('m/Y'),
		]);
	}

	/**
	 * Indicate that the payment method is a bank account.
	 */
	public function bank(): static
	{
		return $this->state(fn (array $attributes) => [
			'method_type' => 'bank',
			'last4' => $this->faker->numerify('####'),
			'expiration' => null,
		]);
	}

	/**
	 * Indicate that the payment method is PayPal.
	 */
	public function paypal(): static
	{
		return $this->state(fn (array $attributes) => [
			'method_type' => 'paypal',
			'last4' => null,
			'expiration' => null,
		]);
	}

	/**
	 * Indicate that the payment method is the default.
	 */
	public function default(): static
	{
		return $this->state(fn (array $attributes) => [
			'is_default' => true,
		]);
	}
}