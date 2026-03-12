<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
	/**
	 * The name of the factory's corresponding model.
	 *
	 * @var string
	 */
	protected $model = User::class;

	/**
	 * Define the model's default state.
	 *
	 * @return array<string, mixed>
	 */
	public function definition(): array
	{
		return [
			'acumatica_user_id' => 'ACU' . $this->faker->unique()->numerify('######'),
			'first_name' => $this->faker->firstName(),
			'last_name' => $this->faker->lastName(),
			'email' => $this->faker->unique()->safeEmail(),
			'password' => Hash::make('password'),
			'role' => $this->faker->randomElement(['admin', 'manager', 'sales_rep']),
			'status' => true,
			'show_mode_enabled' => true,
			'last_login' => $this->faker->optional(0.7)->dateTimeThisMonth(),
		];
	}

	/**
	 * Configure the model factory.
	 */
	public function configure(): static
	{
		return $this->afterCreating(function (User $user) {
			// Create user preferences
			$user->preference()->create([
				'language' => 'en',
				'date_format' => 'm/d/Y',
				'timezone' => 'America/New_York',
				'currency' => 'USD',
				'push_notifications' => true,
				'email_notifications' => true,
				'order_updates' => true,
				'auto_sync' => true,
			]);
		});
	}

	/**
	 * Indicate that the user is an admin.
	 */
	public function admin(): static
	{
		return $this->state(fn (array $attributes) => [
			'role' => 'admin',
		]);
	}

	/**
	 * Indicate that the user is a manager.
	 */
	public function manager(): static
	{
		return $this->state(fn (array $attributes) => [
			'role' => 'manager',
		]);
	}

	/**
	 * Indicate that the user is a sales rep.
	 */
	public function salesRep(): static
	{
		return $this->state(fn (array $attributes) => [
			'role' => 'sales_rep',
		]);
	}
}
