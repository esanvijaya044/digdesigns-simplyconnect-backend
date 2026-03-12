<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
	/**
	 * The name of the factory's corresponding model.
	 *
	 * @var string
	 */
	protected $model = Transaction::class;

	/**
	 * Define the model's default state.
	 *
	 * @return array<string, mixed>
	 */
	public function definition(): array
	{
		$type = $this->faker->randomElement(['payment', 'refund']);
		$status = $this->faker->randomElement(['pending', 'completed', 'failed']);
		$amount = $type === 'payment' 
			? $this->faker->randomFloat(2, 50, 5000) 
			: $this->faker->randomFloat(2, 10, 1000);
		
		return [
			'customer_id' => Customer::factory(),
			'type' => $type,
			'reference_id' => $this->faker->optional(0.7)->uuid(),
			'reference_number' => 'TRX-' . $this->faker->unique()->numerify('######'),
			'amount' => $amount,
			'description' => $this->faker->optional(0.7)->sentence(),
			'status' => $status,
			'metadata' => $this->generateMetadata($type),
			'created_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
			'updated_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
		];
	}

	/**
	 * Generate metadata based on transaction type.
	 */
	protected function generateMetadata(string $type): array
	{
		if ($type === 'payment') {
			return [
				'payment_method' => $this->faker->randomElement(['card', 'bank', 'paypal']),
				'last4' => $this->faker->optional(0.7)->numerify('####'),
				'processor' => $this->faker->randomElement(['stripe', 'paypal', 'authorize']),
				'processor_id' => $this->faker->bothify('??_#####'),
			];
		} else { // refund
			return [
				'reason' => $this->faker->randomElement(['customer_request', 'damaged', 'wrong_item', 'duplicate']),
				'original_transaction' => 'TRX-' . $this->faker->numerify('######'),
				'processor_id' => $this->faker->bothify('rf_#####'),
			];
		}
	}

	/**
	 * Indicate that the transaction is a payment.
	 */
	public function payment(): static
	{
		return $this->state(fn (array $attributes) => [
			'type' => 'payment',
			'amount' => $this->faker->randomFloat(2, 50, 5000),
			'metadata' => $this->generateMetadata('payment'),
		]);
	}

	/**
	 * Indicate that the transaction is a refund.
	 */
	public function refund(): static
	{
		return $this->state(fn (array $attributes) => [
			'type' => 'refund',
			'amount' => $this->faker->randomFloat(2, 10, 1000),
			'metadata' => $this->generateMetadata('refund'),
		]);
	}

	/**
	 * Indicate that the transaction is completed.
	 */
	public function completed(): static
	{
		return $this->state(fn (array $attributes) => [
			'status' => 'completed',
		]);
	}

	/**
	 * Indicate that the transaction is pending.
	 */
	public function pending(): static
	{
		return $this->state(fn (array $attributes) => [
			'status' => 'pending',
		]);
	}

	/**
	 * Indicate that the transaction has failed.
	 */
	public function failed(): static
	{
		return $this->state(fn (array $attributes) => [
			'status' => 'failed',
		]);
	}
}