<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\CustomerAddress;
use Illuminate\Database\Seeder;

class CustomerAddressSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		// Get all customers
		$customers = Customer::all();
		
		foreach ($customers as $customer) {
			// Create a billing address for each customer
			CustomerAddress::factory()
				->billing()
				->create([
					'customer_id' => $customer->id,
				]);
			
			// Create a shipping address for each customer
			CustomerAddress::factory()
				->shipping()
				->create([
					'customer_id' => $customer->id,
				]);
				
			// For some customers, create an additional shipping address
			if (rand(1, 10) > 7) { // 30% chance
				CustomerAddress::factory()
					->shipping()
					->create([
						'customer_id' => $customer->id,
					]);
			}
		}
	}
}