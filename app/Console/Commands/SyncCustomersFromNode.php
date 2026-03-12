<?php

namespace App\Console\Commands;

use App\Services\NodeMiddlewareService;
use Illuminate\Console\Command;

class SyncCustomersFromNode extends Command
{
	/**
	 * The name and signature of the console command.
	 *
	 * @var string
	 */
	protected $signature = 'sync:customers-from-node {--territory= : Territory ID to filter}';

	/**
	 * The console command description.
	 *
	 * @var string
	 */
	protected $description = 'Sync customers from Acumatica via Node middleware';

	/**
	 * Execute the console command.
	 */
	public function handle(NodeMiddlewareService $nodeService)
	{
		$filters = [];
		
		if ($territory = $this->option('territory')) {
			$filters['territory_id'] = $territory;
			$this->info("Syncing customers for territory: {$territory}");
		} else {
			$this->info('Syncing all customers');
		}
		
		try {
			$this->info('Connecting to Node middleware...');
			$result = $nodeService->syncCustomers($filters);
			
			$this->newLine();
			$this->info('✓ Sync completed successfully');
			$this->newLine();
			
			$this->table(
				['Metric', 'Value'],
				[
					['Customers Synced', $result['synced_count']],
					['Duration', $result['duration'] . 'ms'],
				]
			);
			
			return 0;
		} catch (\Exception $e) {
			$this->newLine();
			$this->error("✗ Sync failed: {$e->getMessage()}");
			$this->newLine();
			
			if ($this->output->isVerbose()) {
				$this->error($e->getTraceAsString());
			}
			
			return 1;
		}
	}
}
