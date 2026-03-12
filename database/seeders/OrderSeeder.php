<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		// Get all sales reps
		$salesReps = User::where('role', 'sales_rep')->get();
		
		// Get all customers
		$customers = Customer::all();
		
		// Create orders for each sales rep
		foreach ($salesReps as $rep) {
			// Create 2-5 draft orders
			$draftCount = rand(2, 5);
			
			for ($i = 0; $i < $draftCount; $i++) {
				// Get a random customer
				$customer = $customers->random();
				
				// Create a draft order
				Order::factory()
					->draft()
					->create([
						'rep_id' => $rep->id,
						'customer_id' => $customer->id,
						'created_at' => now()->subDays(rand(1, 30)),
						'updated_at' => now()->subDays(rand(0, 7)),
					]);
			}
			
			// Create 3-7 submitted orders
			$submittedCount = rand(3, 7);
			
			for ($i = 0; $i < $submittedCount; $i++) {
				// Get a random customer
				$customer = $customers->random();
				
				// Determine order status
				$statusRoll = rand(1, 12);
				
				if ($statusRoll <= 4) { // ~33% chance for pending (submitted)
					$order = Order::factory()
						->submitted()
						->create([
							'rep_id' => $rep->id,
							'customer_id' => $customer->id,
							'created_at' => now()->subDays(rand(1, 60)),
							'updated_at' => now()->subDays(rand(0, 7)),
						]);
				} elseif ($statusRoll <= 7) { // ~25% chance for processing
					$order = Order::factory()
						->processing()
						->create([
							'rep_id' => $rep->id,
							'customer_id' => $customer->id,
							'created_at' => now()->subDays(rand(1, 90)),
							'updated_at' => now()->subDays(rand(0, 14)),
						]);
				} elseif ($statusRoll <= 9) { // ~17% chance for shipped
					$order = Order::factory()
						->shipped()
						->create([
							'rep_id' => $rep->id,
							'customer_id' => $customer->id,
							'created_at' => now()->subDays(rand(15, 100)),
							'updated_at' => now()->subDays(rand(1, 20)),
						]);
				} elseif ($statusRoll <= 11) { // ~17% chance for delivered
					$order = Order::factory()
						->delivered()
						->create([
							'rep_id' => $rep->id,
							'customer_id' => $customer->id,
							'created_at' => now()->subDays(rand(30, 120)),
							'updated_at' => now()->subDays(rand(1, 30)),
						]);
				} else { // 10% chance for cancelled
					$order = Order::factory()
						->cancelled()
						->create([
							'rep_id' => $rep->id,
							'customer_id' => $customer->id,
							'created_at' => now()->subDays(rand(1, 90)),
							'updated_at' => now()->subDays(rand(0, 14)),
						]);
				}
			}
		}
		
		// Ensure we have at least one order with sync_status = pending for future testing
		if (!Order::where('sync_status', 'pending')->exists()) {
			$rep = $salesReps->random();
			$customer = $customers->random();
			
			Order::factory()
				->submitted()
				->create([
					'rep_id' => $rep->id,
					'customer_id' => $customer->id,
					'sync_status' => 'pending',
					'created_at' => now()->subDays(rand(1, 7)),
					'updated_at' => now(),
				]);
		}
	}
}