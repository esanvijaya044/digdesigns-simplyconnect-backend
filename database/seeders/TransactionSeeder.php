<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Transaction;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		// Get all customers
		$customers = Customer::all();
		
		foreach ($customers as $customer) {
			// 70% chance for a customer to have transactions
			if (rand(1, 10) <= 7) {
				// Create 1-5 transactions for this customer
				$transactionCount = rand(1, 5);
				
				for ($i = 0; $i < $transactionCount; $i++) {
					// 80% chance for payment, 20% chance for refund
					$isPayment = rand(1, 10) <= 8;
					
					if ($isPayment) {
						// Create a payment transaction
						$transaction = Transaction::factory()
							->payment()
							->completed()
							->create([
								'customer_id' => $customer->id,
								'created_at' => now()->subDays(rand(1, 180)),
								'updated_at' => now()->subDays(rand(0, 7)),
							]);
					} else {
						// Create a refund transaction
						$transaction = Transaction::factory()
							->refund()
							->completed()
							->create([
								'customer_id' => $customer->id,
								'created_at' => now()->subDays(rand(1, 90)),
								'updated_at' => now()->subDays(rand(0, 7)),
							]);
					}
				}
				
				// 20% chance to have a pending transaction
				if (rand(1, 10) <= 2) {
					Transaction::factory()
						->payment()
						->pending()
						->create([
							'customer_id' => $customer->id,
							'created_at' => now()->subDays(rand(1, 7)),
							'updated_at' => now(),
						]);
				}
				
				// 10% chance to have a failed transaction
				if (rand(1, 10) <= 1) {
					Transaction::factory()
						->payment()
						->failed()
						->create([
							'customer_id' => $customer->id,
							'created_at' => now()->subDays(rand(1, 30)),
							'updated_at' => now()->subDays(rand(0, 7)),
						]);
				}
			}
		}
	}
}