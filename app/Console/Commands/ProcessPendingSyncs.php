<?php

namespace App\Console\Commands;

use App\Services\SyncService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ProcessPendingSyncs extends Command
{
	/**
	 * The name and signature of the console command.
	 *
	 * @var string
	 */
	protected $signature = 'sync:process {entity_type=order} {--limit=10}';

	/**
	 * The console command description.
	 *
	 * @var string
	 */
	protected $description = 'Process pending sync items for a specific entity type';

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
		
		$this->info("Processing pending {$entityType} syncs (limit: {$limit})...");
		
		try {
			// Get pending sync items
			$pendingItems = $this->syncService->getPendingSyncItems($entityType, $limit);
			
			if ($pendingItems->isEmpty()) {
				$this->info("No pending {$entityType} syncs found.");
				return 0;
			}
			
			$this->info("Found {$pendingItems->count()} pending {$entityType} syncs.");
			
			$successCount = 0;
			$failCount = 0;
			
			// Process each pending item
			foreach ($pendingItems as $syncLog) {
				$this->info("Processing {$entityType} #{$syncLog->entity_id}...");
				
				// Get the entity
				$entity = $this->getEntityFromSyncLog($syncLog);
				
				if (!$entity) {
					$this->error("Entity not found: {$entityType} #{$syncLog->entity_id}");
					$syncLog->status = 'failed';
					$syncLog->error_message = 'Entity not found';
					$syncLog->save();
					$failCount++;
					continue;
				}
				
				// Attempt to sync
				$success = false;
				
				if ($entityType === 'order') {
					$success = $this->syncService->syncOrder($entity);
				}
				
				if ($success) {
					$this->info("Successfully synced {$entityType} #{$syncLog->entity_id}");
					$successCount++;
				} else {
					$this->error("Failed to sync {$entityType} #{$syncLog->entity_id}");
					$failCount++;
				}
			}
			
			$this->info("Sync processing completed: {$successCount} succeeded, {$failCount} failed.");
			
			return 0;
		} catch (\Exception $e) {
			$this->error("Error processing syncs: " . $e->getMessage());
			Log::error('Sync processing error: ' . $e->getMessage(), [
				'entity_type' => $entityType,
				'exception' => $e,
			]);
			
			return 1;
		}
	}

	/**
	 * Get entity from sync log.
	 *
	 * @param  \App\Models\SyncLog  $syncLog
	 * @return mixed
	 */
	protected function getEntityFromSyncLog($syncLog)
	{
		switch ($syncLog->entity_type) {
			case 'order':
				return \App\Models\Order::find($syncLog->entity_id);
			default:
				return null;
		}
	}
}