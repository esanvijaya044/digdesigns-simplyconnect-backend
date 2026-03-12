<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
	use WithoutModelEvents;

	/**
	 * Seed the application's database.
	 */
	public function run(): void
	{
		// The order of seeders is important due to dependencies
		$this->call([
			// 1. Seed customer types first (no dependencies)
			CustomerTypeSeeder::class,
			
			// 2. Seed users (no dependencies)
			UserSeeder::class,
			
			// 3. Seed territories and assign users to territories
			TerritorySeeder::class,
			
			// 4. Seed customers (depends on customer types and territories)
			CustomerSeeder::class,
			
			// 5. Seed customer addresses (depends on customers)
			CustomerAddressSeeder::class,
			
			// 6. Seed customer payment methods (depends on customers)
			CustomerPaymentMethodSeeder::class,
			
			// 7. Seed product categories (no dependencies)
			CategorySeeder::class,
			
			// 8. Seed products (depends on categories)
			ProductSeeder::class,
			
			// 9. Seed product images (depends on products)
			ProductImageSeeder::class,
			
			// 10. Seed orders (depends on users and customers)
			OrderSeeder::class,
			
			// 11. Seed order items (depends on orders and products)
			OrderItemSeeder::class,
			
			// 12. Seed shipments (depends on orders)
			ShipmentSeeder::class,
			
			// 13. Seed transactions (depends on customers)
			TransactionSeeder::class,
		]);
	}
}
