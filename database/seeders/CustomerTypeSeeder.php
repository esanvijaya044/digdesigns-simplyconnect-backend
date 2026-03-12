<?php

namespace Database\Seeders;

use App\Models\CustomerType;
use Illuminate\Database\Seeder;

class CustomerTypeSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		$customerTypes = [
			[
				'acumatica_value' => 'GOV',
				'name' => 'Government Entity',
				'payment_term' => 'Net 45',
				'credit_limit' => 100000.00,
				'is_active' => true,
			],
			[
				'acumatica_value' => 'COM',
				'name' => 'Commercial',
				'payment_term' => 'Net 30',
				'credit_limit' => 50000.00,
				'is_active' => true,
			],
			[
				'acumatica_value' => 'RES',
				'name' => 'Residential',
				'payment_term' => 'Due on Receipt',
				'credit_limit' => 5000.00,
				'is_active' => true,
			],
			[
				'acumatica_value' => 'DIS',
				'name' => 'Distributor',
				'payment_term' => 'Net 60',
				'credit_limit' => 150000.00,
				'is_active' => true,
			],
			[
				'acumatica_value' => 'NPO',
				'name' => 'Non-Profit',
				'payment_term' => 'Net 30',
				'credit_limit' => 25000.00,
				'is_active' => true,
			],
			[
				'acumatica_value' => 'EDU',
				'name' => 'Educational Institution',
				'payment_term' => 'Net 45',
				'credit_limit' => 75000.00,
				'is_active' => true,
			],
			[
				'acumatica_value' => 'HLT',
				'name' => 'Healthcare Provider',
				'payment_term' => 'Net 30',
				'credit_limit' => 80000.00,
				'is_active' => true,
			],
		];

		foreach ($customerTypes as $customerType) {
			CustomerType::updateOrCreate(
				['acumatica_value' => $customerType['acumatica_value']],
				$customerType
			);
		}
	}
}