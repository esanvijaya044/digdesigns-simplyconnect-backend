<?php

namespace Database\Seeders;

use App\Models\Territory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TerritorySeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		// Create territories
		$territories = [
			['territory' => 'North'],
			['territory' => 'South'],
			['territory' => 'East'],
			['territory' => 'West'],
			['territory' => 'Central'],
		];

		foreach ($territories as $territoryData) {
			Territory::updateOrCreate(
				['territory' => $territoryData['territory']],
				$territoryData
			);
		}

		// Get sales reps
		$salesReps = User::where('role', 'sales_rep')->get();
		
		// Get territories
		$allTerritories = Territory::all();
		
		// Clear existing user_territory assignments
		DB::table('user_territory')->truncate();
		
		// Assign territories to sales reps
		foreach ($salesReps as $rep) {
			// Each rep gets assigned to 1-2 territories
			$territoriesToAssign = $allTerritories->random(rand(1, 2));
			
			foreach ($territoriesToAssign as $territory) {
				DB::table('user_territory')->insert([
					'user_id' => $rep->id,
					'territory_id' => $territory->id,
				]);
			}
		}
		
		// Ensure each territory has at least one sales rep
		foreach ($allTerritories as $territory) {
			$hasRep = DB::table('user_territory')
				->where('territory_id', $territory->id)
				->exists();
				
			if (!$hasRep) {
				// Assign a random sales rep to this territory
				$randomRep = $salesReps->random();
				
				DB::table('user_territory')->insert([
					'user_id' => $randomRep->id,
					'territory_id' => $territory->id,
				]);
			}
		}
	}
}