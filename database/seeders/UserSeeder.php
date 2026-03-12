<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		// Create Admin
		$admin = User::updateOrCreate(
			['email' => 'admin@test.com'],
			[
				'acumatica_user_id' => 'ACU100001',
				'first_name' => 'Admin',
				'last_name' => 'User',
				'password' => Hash::make('password'),
				'role' => 'admin',
				'status' => true,
				'show_mode_enabled' => true,
				'last_login' => Carbon::now(),
			]
		);

		// Create user preference for admin if it doesn't exist
		if (!$admin->preference) {
			$admin->preference()->create([
				'language' => 'en',
				'date_format' => 'm/d/Y',
				'timezone' => 'America/New_York',
				'currency' => 'USD',
				'push_notifications' => true,
				'email_notifications' => true,
				'order_updates' => true,
				'auto_sync' => true,
			]);
		}

		// Create Managers
		$managers = [
			[
				'email' => 'manager1@test.com',
				'acumatica_user_id' => 'ACU100002',
				'first_name' => 'John',
				'last_name' => 'Manager',
			],
			[
				'email' => 'manager2@test.com',
				'acumatica_user_id' => 'ACU100003',
				'first_name' => 'Sarah',
				'last_name' => 'Director',
			],
		];

		foreach ($managers as $managerData) {
			$manager = User::updateOrCreate(
				['email' => $managerData['email']],
				[
					'acumatica_user_id' => $managerData['acumatica_user_id'],
					'first_name' => $managerData['first_name'],
					'last_name' => $managerData['last_name'],
					'password' => Hash::make('password'),
					'role' => 'manager',
					'status' => true,
					'show_mode_enabled' => true,
					'last_login' => Carbon::now()->subDays(rand(1, 7)),
				]
			);

			// Create user preference for manager if it doesn't exist
			if (!$manager->preference) {
				$manager->preference()->create([
					'language' => 'en',
					'date_format' => 'm/d/Y',
					'timezone' => 'America/New_York',
					'currency' => 'USD',
					'push_notifications' => true,
					'email_notifications' => true,
					'order_updates' => true,
					'auto_sync' => true,
				]);
			}
		}

		// Create Sales Reps
		$salesReps = [
			[
				'email' => 'rep1@test.com',
				'acumatica_user_id' => 'ACU100004',
				'first_name' => 'Mike',
				'last_name' => 'Sales',
			],
			[
				'email' => 'rep2@test.com',
				'acumatica_user_id' => 'ACU100005',
				'first_name' => 'Lisa',
				'last_name' => 'Representative',
			],
			[
				'email' => 'rep3@test.com',
				'acumatica_user_id' => 'ACU100006',
				'first_name' => 'David',
				'last_name' => 'Agent',
			],
		];

		foreach ($salesReps as $repData) {
			$rep = User::updateOrCreate(
				['email' => $repData['email']],
				[
					'acumatica_user_id' => $repData['acumatica_user_id'],
					'first_name' => $repData['first_name'],
					'last_name' => $repData['last_name'],
					'password' => Hash::make('password'),
					'role' => 'sales_rep',
					'status' => true,
					'show_mode_enabled' => true,
					'last_login' => Carbon::now()->subDays(rand(1, 14)),
				]
			);

			// Create user preference for sales rep if it doesn't exist
			if (!$rep->preference) {
				$rep->preference()->create([
					'language' => 'en',
					'date_format' => 'm/d/Y',
					'timezone' => 'America/New_York',
					'currency' => 'USD',
					'push_notifications' => true,
					'email_notifications' => true,
					'order_updates' => true,
					'auto_sync' => true,
				]);
			}
		}
	}
}