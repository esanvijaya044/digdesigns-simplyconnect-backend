<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class OrderController extends Controller
{
	/**
	 * The order service instance.
	 *
	 * @var \App\Services\OrderService
	 */
	protected $orderService;

	/**
	 * Create a new controller instance.
	 *
	 * @param  \App\Services\OrderService  $orderService
	 * @return void
	 */
	public function __construct(OrderService $orderService)
	{
		$this->middleware('auth:api');
		$this->orderService = $orderService;
	}

	/**
	 * Display a listing of the orders.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function index(Request $request)
	{
		// Get query parameters
		$perPage = $request->query('per_page', 15);
		$mine = $request->query('mine', false);
		$status = $request->query('status');
		$syncStatus = $request->query('sync_status');
		$customerId = $request->query('customer_id');
		
		// Start query
		$query = Order::query();
		
		// Apply filters
		if ($mine) {
			$query->where('rep_id', Auth::id());
		}
		
		if ($status) {
			$query->where('status', $status);
		}
		
		if ($syncStatus) {
			$query->where('sync_status', $syncStatus);
		}
		
		if ($customerId) {
			$query->where('customer_id', $customerId);
		}
		
		// Get results with pagination and relationships
		$orders = $query->with(['customer', 'rep', 'items.product'])->latest()->paginate($perPage);
		
		return response()->json($orders);
	}

	/**
	 * Display the specified order.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function show($id)
	{
		$order = Order::with(['customer', 'rep', 'items.product', 'shipments'])->findOrFail($id);
		
		// Check if user has access to this order (sales reps can only see their own orders)
		if (Auth::user()->role === 'sales_rep' && $order->rep_id !== Auth::id()) {
			return response()->json(['error' => 'Unauthorized access to this order'], 403);
		}
		
		return response()->json($order);
	}

	/**
	 * Store a newly created order in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function store(Request $request)
	{
		$validator = Validator::make($request->all(), [
			'customer_id' => 'required|exists:customer,id',
			'notes' => 'nullable|string|max:5000',
			'items' => 'required|array|min:1',
			'items.*.product_id' => 'required|exists:product,id',
			'items.*.quantity' => 'required|numeric|min:0.01|max:999999.99',
		]);

		if ($validator->fails()) {
			return response()->json(['errors' => $validator->errors()], 422);
		}

		try {
			DB::beginTransaction();
			
			// Validate customer exists and is accessible
			$customer = Customer::findOrFail($request->customer_id);
			
			// For sales reps, ensure they can only create orders for their own customers
			if (Auth::user()->role === 'sales_rep' && $customer->salesperson_id !== Auth::id()) {
				return response()->json(['error' => 'You can only create orders for your assigned customers'], 403);
			}
			
			// Validate all products exist and are active
			$productIds = collect($request->items)->pluck('product_id')->unique();
			$products = Product::whereIn('id', $productIds)->get();
			
			if ($products->count() !== $productIds->count()) {
				return response()->json(['error' => 'One or more products not found'], 422);
			}
			
			// Check if all products are active
			$inactiveProducts = $products->filter(function ($product) {
				return $product->status !== 'active';
			});
			
			if ($inactiveProducts->isNotEmpty()) {
				return response()->json([
					'error' => 'Cannot add inactive products to order',
					'inactive_products' => $inactiveProducts->pluck('id')->toArray()
				], 422);
			}
			
			// Generate unique order number
			do {
				$orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(5));
			} while (Order::where('order_number', $orderNumber)->exists());
			
			// Create order
			$order = new Order();
			$order->rep_id = Auth::id();
			$order->customer_id = $request->customer_id;
			$order->order_number = $orderNumber;
			$order->notes = $request->notes;
			$order->status = 'draft';
			$order->sync_status = 'pending';
			$order->sub_total = 0;
			$order->total = 0;
			$order->save();
			
			// Create order items
			$subTotal = 0;
			
			foreach ($request->items as $itemData) {
				$product = $products->firstWhere('id', $itemData['product_id']);
				
				if (!$product) {
					throw new \Exception("Product {$itemData['product_id']} not found");
				}
				
				$orderItem = new OrderItem();
				$orderItem->order_id = $order->id;
				$orderItem->product_id = $product->id;
				$orderItem->quantity = $itemData['quantity'];
				$orderItem->unit_price = $product->price;
				$orderItem->total_price = $product->price * $itemData['quantity'];
				$orderItem->save();
				
				$subTotal += $orderItem->total_price;
			}
			
			// Update order totals
			$order->sub_total = $subTotal;
			$order->total = $subTotal; // No tax or shipping for now
			$order->save();
			
			DB::commit();
			
			// Load relationships
			$order->load(['customer', 'rep', 'items.product']);
			
			return response()->json($order, 201);
		} catch (\Exception $e) {
			DB::rollBack();
			return response()->json(['error' => 'Failed to create order: ' . $e->getMessage()], 500);
		}
	}

	/**
	 * Update the specified order in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  int  $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function update(Request $request, $id)
	{
		$order = Order::findOrFail($id);
		
		// Check if user has access to this order
		if (Auth::user()->role === 'sales_rep' && $order->rep_id !== Auth::id()) {
			return response()->json(['error' => 'Unauthorized access to this order'], 403);
		}
		
		// Check if order is editable
		if ($order->status !== 'draft') {
			return response()->json(['error' => 'Only draft orders can be updated'], 422);
		}
		
		$validator = Validator::make($request->all(), [
			'customer_id' => 'exists:customer,id',
			'notes' => 'nullable|string|max:5000',
			'items' => 'array|min:1',
			'items.*.id' => 'nullable|exists:order_item,id',
			'items.*.product_id' => 'required|exists:product,id',
			'items.*.quantity' => 'required|numeric|min:0.01|max:999999.99',
		]);

		if ($validator->fails()) {
			return response()->json(['errors' => $validator->errors()], 422);
		}

		try {
			DB::beginTransaction();
			
			// Validate customer if being updated
			if ($request->has('customer_id')) {
				$customer = Customer::findOrFail($request->customer_id);
				
				// For sales reps, ensure they can only assign their own customers
				if (Auth::user()->role === 'sales_rep' && $customer->salesperson_id !== Auth::id()) {
					return response()->json(['error' => 'You can only assign your assigned customers'], 403);
				}
				
				$order->customer_id = $request->customer_id;
			}
			
			if ($request->has('notes')) {
				$order->notes = $request->notes;
			}
			
			// Update items if provided
			if ($request->has('items')) {
				// Validate all products exist and are active
				$productIds = collect($request->items)->pluck('product_id')->unique();
				$products = Product::whereIn('id', $productIds)->get();
				
				if ($products->count() !== $productIds->count()) {
					return response()->json(['error' => 'One or more products not found'], 422);
				}
				
				// Check if all products are active
				$inactiveProducts = $products->filter(function ($product) {
					return $product->status !== 'active';
				});
				
				if ($inactiveProducts->isNotEmpty()) {
					return response()->json([
						'error' => 'Cannot add inactive products to order',
						'inactive_products' => $inactiveProducts->pluck('id')->toArray()
					], 422);
				}
				
				// Get existing item IDs that belong to this order
				$existingItemIds = $order->items()->pluck('id')->toArray();
				
				// Remove existing items not in the request
				$keepItemIds = collect($request->items)
					->pluck('id')
					->filter()
					->toArray();
				
				// Validate that items being updated belong to this order
				foreach ($keepItemIds as $itemId) {
					if (!in_array($itemId, $existingItemIds)) {
						return response()->json(['error' => "Order item {$itemId} does not belong to this order"], 422);
					}
				}
				
				$order->items()
					->whereNotIn('id', $keepItemIds)
					->delete();
				
				// Update or create items
				foreach ($request->items as $itemData) {
					$product = $products->firstWhere('id', $itemData['product_id']);
					
					if (!$product) {
						throw new \Exception("Product {$itemData['product_id']} not found");
					}
					
					if (isset($itemData['id'])) {
						// Update existing item - verify it belongs to this order
						$orderItem = OrderItem::where('id', $itemData['id'])
							->where('order_id', $order->id)
							->firstOrFail();
						
						$orderItem->product_id = $product->id;
						$orderItem->quantity = $itemData['quantity'];
						$orderItem->unit_price = $product->price;
						$orderItem->total_price = $product->price * $itemData['quantity'];
						$orderItem->save();
					} else {
						// Create new item
						$orderItem = new OrderItem();
						$orderItem->order_id = $order->id;
						$orderItem->product_id = $product->id;
						$orderItem->quantity = $itemData['quantity'];
						$orderItem->unit_price = $product->price;
						$orderItem->total_price = $product->price * $itemData['quantity'];
						$orderItem->save();
					}
				}
			}
			
			// Recalculate order totals
			$this->orderService->recalculateOrderTotals($order);
			
			DB::commit();
			
			// Load relationships
			$order->load(['customer', 'rep', 'items.product']);
			
			return response()->json($order);
		} catch (\Exception $e) {
			DB::rollBack();
			return response()->json(['error' => 'Failed to update order: ' . $e->getMessage()], 500);
		}
	}

	/**
	 * Submit the order for processing.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function submit($id)
	{
		$order = Order::findOrFail($id);
		
		// Check if user has access to this order
		if (Auth::user()->role === 'sales_rep' && $order->rep_id !== Auth::id()) {
			return response()->json(['error' => 'Unauthorized access to this order'], 403);
		}
		
		// Check if order is submittable
		if ($order->status !== 'draft') {
			return response()->json(['error' => 'Only draft orders can be submitted'], 422);
		}
		
		try {
			DB::beginTransaction();
			
			// Reload order with relationships for validation
			$order->load(['customer', 'items.product']);
			
			// Validate order has items
			if ($order->items->count() === 0) {
				return response()->json(['error' => 'Order must have at least one item'], 422);
			}
			
			// Validate customer exists and is active
			if (!$order->customer) {
				return response()->json(['error' => 'Order must have a valid customer'], 422);
			}
			
			// Validate all products are active
			$inactiveProducts = $order->items->filter(function ($item) {
				return !$item->product || $item->product->status !== 'active';
			});
			
			if ($inactiveProducts->isNotEmpty()) {
				return response()->json([
					'error' => 'Cannot submit order with inactive products',
					'inactive_products' => $inactiveProducts->pluck('product_id')->toArray()
				], 422);
			}
			
			// Validate product pricing is still current
			$this->orderService->validateProductPricing($order);
			
			// Recalculate order totals to ensure accuracy
			$this->orderService->recalculateOrderTotals($order);
			
			// Validate totals are greater than zero
			if ($order->total <= 0) {
				return response()->json(['error' => 'Order total must be greater than zero'], 422);
			}
			
			// Update order status
			$order->status = 'pending';
			$order->sync_status = 'pending';
			$order->save();
			
			// Create sync log entry
			$this->orderService->createSyncLog($order);
			
			DB::commit();
			
			// Reload relationships
			$order->load(['customer', 'rep', 'items.product']);
			
			return response()->json($order);
		} catch (\Exception $e) {
			DB::rollBack();
			return response()->json(['error' => 'Failed to submit order: ' . $e->getMessage()], 500);
		}
	}
}