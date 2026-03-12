<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Shipment;
use Illuminate\Database\Seeder;

class ShipmentSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		// Get orders that are processing or completed
		$eligibleOrders = Order::whereIn('status', ['processing', 'completed'])->get();
		
		foreach ($eligibleOrders as $order) {
			// 80% chance to create a shipment for eligible orders
			if (rand(1, 10) <= 8) {
				// Determine shipment status based on order status
				if ($order->status === 'completed') {
					// For completed orders, 70% are delivered, 20% in transit, 10% shipped
					$statusRoll = rand(1, 10);
					
					if ($statusRoll <= 7) {
						$shipment = Shipment::factory()
							->delivered()
							->create([
								'order_id' => $order->id,
							]);
					} elseif ($statusRoll <= 9) {
						$shipment = Shipment::factory()
							->inTransit()
							->create([
								'order_id' => $order->id,
							]);
					} else {
						$shipment = Shipment::factory()
							->shipped()
							->create([
								'order_id' => $order->id,
							]);
					}
				} else { // Processing orders
					// For processing orders, 50% are shipped, 30% in transit, 20% pending
					$statusRoll = rand(1, 10);
					
					if ($statusRoll <= 5) {
						$shipment = Shipment::factory()
							->shipped()
							->create([
								'order_id' => $order->id,
							]);
					} elseif ($statusRoll <= 8) {
						$shipment = Shipment::factory()
							->inTransit()
							->create([
								'order_id' => $order->id,
							]);
					} else {
						$shipment = Shipment::factory()
							->pending()
							->create([
								'order_id' => $order->id,
							]);
					}
				}
				
				// Update order tracking information if shipment exists
				if (isset($shipment)) {
					$order->tracking_number = $shipment->tracking_number;
					$order->shipping_date = $shipment->shipped_at;
					$order->delivery_date = $shipment->delivered_at;
					$order->save();
				}
			}
		}
	}
}