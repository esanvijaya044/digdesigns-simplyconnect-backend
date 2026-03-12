<?php

namespace App\Console\Commands;

use App\Services\SyncService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class RetryFailedSyncs extends Command
{
	/**
	 * The name and signature of the console command.
	 *
	 * @var string
	 */
	protected $signature = 'sync:retry {entity_type=order} {--limit=10}';

	/**
	 * The console command description.
	 *
	 * @var string
	 */
	protected $description = 'Retry failed sync items for a specific entity type';

	/**
	 * The sync service instance.
	 *
	 * @var \App\Services\SyncService
	 */
	protected $syncService;

	/**
	 * Create a new command instance.
	 *
	 * @param  \App\Services\SyncService  $syncService
	 * @return void
	 */
	public function __construct(SyncService $syncService)
	{
		parent::__construct();
		$this->syncService = $syncService;
	}

	/**
	 * Execute the console command.
	 *
	 * @return int
	 */
	public function handle()
	{
		$entityType = $this->argument('entity_type');
		$limit = $this->option('limit');
		
		$this->info("Retrying failed {$entityType} syncs (limit: {$limit})...");
		
		try {
			// Get failed sync items
			$failedItems = $this->syncService->getFailedSyncItems($entityType, $limit);
			
			if ($failedItems->isEmpty()) {
				$this->info("No failed {$entityType} syncs found.");
				return 0;
			}
			
			$this->info("Found {$failedItems->count()} failed {$entityType} syncs.");
			
			// Retry failed items
			$successCount = $this->syncService->retryFailedSyncItems($entityType, $limit);
			$failCount = $failedItems->count() - $successCount;
			
			$this->info("Retry completed: {$successCount} succeeded, {$failCount} failed.");
			
			return 0;
		} catch (\Exception $e) {
			$this->error("Error retrying syncs: " . $e->getMessage());
			Log::error('Sync retry error: ' . $e->getMessage(), [
				'entity_type' => $entityType,
				'exception' => $e,
			]);
			
			return 1;
		}
	}
}