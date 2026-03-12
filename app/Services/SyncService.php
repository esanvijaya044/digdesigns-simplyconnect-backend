<?php

namespace App\Services;

use App\Models\Order;
use App\Models\SyncLog;
use Illuminate\Support\Facades\Log;

class SyncService
{
	/**
	 * The Acumatica service instance.
	 *
	 * @var \App\Services\AcumaticaService
	 */
	protected $acumaticaService;

	/**
	 * Create a new sync service instance.
	 *
	 * @param  \App\Services\AcumaticaService  $acumaticaService
	 * @return void
	 */
	public function __construct(AcumaticaService $acumaticaService)
	{
		$this->acumaticaService = $acumaticaService;
	}

	/**
	 * Log a sync attempt.
	 *
	 * @param  string  $entityType
	 * @param  int  $entityId
	 * @param  string  $status
	 * @param  string|null  $errorMessage
	 * @return \App\Models\SyncLog
	 */
	public function logSyncAttempt($entityType, $entityId, $status, $errorMessage = null)
	{
		// Check if a sync log already exists
		$syncLog = SyncLog::where('entity_type', $entityType)
			->where('entity_id', $entityId)
			->first();
		
		if ($syncLog) {
			// Update existing log
			$syncLog->status = $status;
			$syncLog->error_message = $errorMessage;
			$syncLog->attempt_count += 1;
			$syncLog->last_attempt_at = now();
			$syncLog->save();
		} else {
			// Create new log
			$syncLog = SyncLog::create([
				'entity_type' => $entityType,
				'entity_id' => $entityId,
				'status' => $status,
				'error_message' => $errorMessage,
				'attempt_count' => 1,
				'last_attempt_at' => now(),
			]);
		}
		
		return $syncLog;
	}

	/**
	 * Sync an order to Acumatica.
	 *
	 * @param  \App\Models\Order  $order
	 * @return bool
	 */
	public function syncOrder(Order $order)
	{
		try {
			// Attempt to submit order to Acumatica
			$success = $this->acumaticaService->submitOrder($order);
			
			if ($success) {
				// Update order sync status
				$order->sync_status = 'completed';
				$order->save();
				
				// Log successful sync
				$this->logSyncAttempt('order', $order->id, 'success');
				
				return true;
			} else {
				// Log failed sync
				$this->logSyncAttempt('order', $order->id, 'failed', 'Failed to submit order to Acumatica');
				
				return false;
			}
		} catch (\Exception $e) {
			// Log exception
			Log::error('Order sync failed: ' . $e->getMessage(), [
				'order_id' => $order->id,
				'exception' => $e,
			]);
			
			// Log failed sync
			$this->logSyncAttempt('order', $order->id, 'failed', $e->getMessage());
			
			return false;
		}
	}

	/**
	 * Get pending sync items.
	 *
	 * @param  string  $entityType
	 * @param  int  $limit
	 * @return \Illuminate\Database\Eloquent\Collection
	 */
	public function getPendingSyncItems($entityType, $limit = 10)
	{
		return SyncLog::where('entity_type', $entityType)
			->where('status', 'pending')
			->orderBy('created_at')
			->limit($limit)
			->get();
	}

	/**
	 * Get failed sync items.
	 *
	 * @param  string  $entityType
	 * @param  int  $limit
	 * @return \Illuminate\Database\Eloquent\Collection
	 */
	public function getFailedSyncItems($entityType, $limit = 10)
	{
		return SyncLog::where('entity_type', $entityType)
			->where('status', 'failed')
			->orderBy('last_attempt_at', 'desc')
			->limit($limit)
			->get();
	}

	/**
	 * Retry failed sync items.
	 *
	 * @param  string  $entityType
	 * @param  int  $limit
	 * @return int Number of successfully retried items
	 */
	public function retryFailedSyncItems($entityType, $limit = 10)
	{
		$failedItems = $this->getFailedSyncItems($entityType, $limit);
		$successCount = 0;
		
		foreach ($failedItems as $syncLog) {
			// Update status to retrying
			$syncLog->status = 'retrying';
			$syncLog->save();
			
			// Get the entity
			$entity = $this->getEntityFromSyncLog($syncLog);
			
			if (!$entity) {
				$syncLog->status = 'failed';
				$syncLog->error_message = 'Entity not found';
				$syncLog->save();
				continue;
			}
			
			// Attempt to sync
			$success = false;
			
			if ($entityType === 'order') {
				$success = $this->syncOrder($entity);
			}
			
			if ($success) {
				$successCount++;
			}
		}
		
		return $successCount;
	}

	/**
	 * Get entity from sync log.
	 *
	 * @param  \App\Models\SyncLog  $syncLog
	 * @return mixed
	 */
	protected function getEntityFromSyncLog(SyncLog $syncLog)
	{
		switch ($syncLog->entity_type) {
			case 'order':
				return Order::find($syncLog->entity_id);
			default:
				return null;
		}
	}
}