<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Seeder;

class OrderItemSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		// Get all orders
		$orders = Order::all();
		
		// Get active products
		$activeProducts = Product::where('status', 'active')->get();
		
		if ($activeProducts->isEmpty()) {
			// If no active products, create some
			$activeProducts = Product::factory()->active()->count(10)->create();
		}
		
		foreach ($orders as $order) {
			// Create 1-5 order items for each order
			$itemCount = rand(1, 5);
			
			// Keep track of used products to avoid duplicates in the same order
			$usedProductIds = [];
			
			for ($i = 0; $i < $itemCount; $i++) {
				// Get a random product that hasn't been used in this order yet
				$availableProducts = $activeProducts->whereNotIn('id', $usedProductIds);
				
				if ($availableProducts->isEmpty()) {
					// If all products have been used, break the loop
					break;
				}
				
				$product = $availableProducts->random();
				$usedProductIds[] = $product->id;
				
				// Determine quantity
				$quantity = rand(1, 10);
				
				// Create the order item
				OrderItem::create([
					'order_id' => $order->id,
					'product_id' => $product->id,
					'quantity' => $quantity,
					'unit_price' => $product->price,
					'total_price' => $quantity * $product->price,
				]);
			}
			
			// Calculate and update order totals
			$orderItems = $order->items;
			$subTotal = $orderItems->sum('total_price');
			$total = $subTotal; // For now, total is same as subtotal (no tax, shipping, etc.)
			
			$order->sub_total = $subTotal;
			$order->total = $total;
			$order->save();
		}
	}
}