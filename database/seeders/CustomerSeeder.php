<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\CustomerType;
use App\Models\Territory;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		// Get all customer types and territories
		$customerTypes = CustomerType::all();
		$territories = Territory::all();
		
		// Ensure we have at least one customer per customer type
		foreach ($customerTypes as $customerType) {
			// Create 1-3 customers for each customer type
			$customersCount = rand(1, 3);
			
			for ($i = 0; $i < $customersCount; $i++) {
				// Randomly decide if this customer has an Acumatica ID
				$hasAcumaticaId = (bool) rand(0, 1);
				
				// Get a random territory
				$territory = $territories->random();
				
				// Create the customer
				$customer = Customer::factory()
					->withCustomerType($customerType)
					->withTerritory($territory);
				
				if ($hasAcumaticaId) {
					$customer = $customer->withAcumaticaId();
				} else {
					$customer = $customer->withoutAcumaticaId();
				}
				
				$customer->create();
			}
		}
		
		// Create additional customers to reach a total of 10-20
		$existingCount = Customer::count();
		$additionalCount = max(0, rand(10, 20) - $existingCount);
		
		if ($additionalCount > 0) {
			// Create additional customers with random customer types and territories
			Customer::factory()
				->count($additionalCount)
				->create();
		}
		
		// Create at least one customer over credit limit for future testing
		$highCreditType = CustomerType::orderBy('credit_limit', 'desc')->first();
		
		if ($highCreditType) {
			// Create a customer with a payment term that's different from the customer type
			// This simulates a customer that has overridden the default payment term
			Customer::factory()
				->withCustomerType($highCreditType)
				->withAcumaticaId()
				->create([
					'name' => 'High Credit Customer',
					'payment_term' => 'Net 60', // Override the default payment term
				]);
		}
	}
}