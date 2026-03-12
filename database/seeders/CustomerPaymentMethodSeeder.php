<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\CustomerPaymentMethod;
use Illuminate\Database\Seeder;

class CustomerPaymentMethodSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		// Get all customers
		$customers = Customer::all();
		
		foreach ($customers as $customer) {
			// 70% of customers will have payment methods
			if (rand(1, 10) <= 7) {
				// Determine how many payment methods to create (1-2)
				$paymentMethodCount = rand(1, 2);
				
				// Create payment methods
				for ($i = 0; $i < $paymentMethodCount; $i++) {
					// Determine payment method type
					$methodType = rand(1, 10);
					
					if ($methodType <= 6) { // 60% chance for card
						$paymentMethod = CustomerPaymentMethod::factory()
							->card()
							->create([
								'customer_id' => $customer->id,
							]);
					} elseif ($methodType <= 9) { // 30% chance for bank
						$paymentMethod = CustomerPaymentMethod::factory()
							->bank()
							->create([
								'customer_id' => $customer->id,
							]);
					} else { // 10% chance for paypal
						$paymentMethod = CustomerPaymentMethod::factory()
							->paypal()
							->create([
								'customer_id' => $customer->id,
							]);
					}
					
					// If this is the first payment method, make it default
					if ($i === 0) {
						$paymentMethod->is_default = true;
						$paymentMethod->save();
					}
				}
			}
		}
	}
}