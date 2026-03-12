<?php

namespace App\Services;

use App\Models\Order;
use App\Models\SyncLog;

class OrderService
{
	/**
	 * Recalculate order totals.
	 *
	 * @param  \App\Models\Order  $order
	 * @return \App\Models\Order
	 */
	public function recalculateOrderTotals(Order $order)
	{
		// Reload items if not already loaded
		if (!$order->relationLoaded('items')) {
			$order->load('items');
		}
		
		// Calculate subtotal from items
		$subTotal = $order->items->sum(function ($item) {
			return $item->quantity * $item->unit_price;
		});
		
		// For now, total is same as subtotal (no tax, shipping, etc.)
		$total = $subTotal;
		
		// Update order
		$order->sub_total = $subTotal;
		$order->total = $total;
		$order->save();
		
		return $order;
	}
	
	/**
	 * Validate product pricing in order.
	 *
	 * @param  \App\Models\Order  $order
	 * @return bool
	 */
	public function validateProductPricing(Order $order)
	{
		// Reload items with products if not already loaded
		if (!$order->relationLoaded('items.product')) {
			$order->load('items.product');
		}
		
		$valid = true;
		
		foreach ($order->items as $item) {
			// Reload product to get latest price
			$product = $item->product;
			
			if (!$product) {
				continue; // Skip if product doesn't exist
			}
			
			// Check if product price matches current price
			if ($item->unit_price != $product->price) {
				$item->unit_price = $product->price;
				$item->total_price = $product->price * $item->quantity;
				$item->save();
				$valid = false;
			}
		}
		
		// If any price was invalid, recalculate totals
		if (!$valid) {
			$this->recalculateOrderTotals($order);
		}
		
		return $valid;
	}
	
	/**
	 * Create sync log entry for an order.
	 *
	 * @param  \App\Models\Order  $order
	 * @return \App\Models\SyncLog
	 */
	public function createSyncLog(Order $order)
	{
		return SyncLog::create([
			'entity_type' => 'order',
			'entity_id' => $order->id,
			'status' => 'pending',
			'attempt_count' => 0,
			'last_attempt_at' => null,
		]);
	}
	
	/**
	 * Generate a unique order number.
	 *
	 * @return string
	 */
	public function generateOrderNumber()
	{
		$prefix = 'ORD-' . date('Ymd') . '-';
		$random = strtoupper(substr(uniqid(), -5));
		
		return $prefix . $random;
	}
}