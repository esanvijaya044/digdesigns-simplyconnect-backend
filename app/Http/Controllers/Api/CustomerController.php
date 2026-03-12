<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\CustomerPaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
	/**
	 * Create a new controller instance.
	 *
	 * @return void
	 */
	public function __construct()
	{
		// Apply authentication middleware to all methods except testCustomers and syncCustomersFromNode and forceAcumaticaLogout
		//$this->middleware(['auth:api'])->except(['testCustomers', 'syncCustomersFromNode', 'forceAcumaticaLogout']);
	}

	/**
	 * Display a listing of the customers.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function index(Request $request)
	{
		// Get query parameters
		$perPage = $request->query('per_page', 15);
		$search = $request->query('search');
		$territory = $request->query('territory');
		$type = $request->query('type');
		
		// Start query
		$query = Customer::query();
		
		// Apply filters
		if ($search) {
			$query->where(function ($q) use ($search) {
				$q->where('name', 'like', "%{$search}%")
				  ->orWhere('contact_person', 'like', "%{$search}%")
				  ->orWhere('phone', 'like', "%{$search}%")
				  ->orWhere('acumatica_customer_id', 'like', "%{$search}%");
			});
		}
		
		if ($territory) {
			$query->where('territory_id', $territory);
		}
		
		if ($type) {
			$query->where('type', $type);
		}
		
		// Get results with pagination
		$customers = $query->with('territory')->paginate($perPage);
		
		return response()->json($customers);
	}

	/**
	 * Display the specified customer.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function show($id)
	{
		$customer = Customer::with(['territory', 'addresses'])->findOrFail($id);
		
		return response()->json($customer);
	}

	/**
	 * Store a newly created customer in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function store(Request $request)
	{
		$validator = Validator::make($request->all(), [
			'acumatica_customer_id' => 'required|string|unique:customer',
			'name' => 'required|string|max:255',
			'contact_person' => 'nullable|string|max:255',
			'phone' => 'nullable|string|max:20',
			'territory_id' => 'required|exists:territory,id',
			'type' => 'required|in:retail,wholesale,distributor',
			'payment_term' => 'nullable|string|max:255',
			'addresses' => 'nullable|array',
			'addresses.*.type' => 'required|in:billing,shipping,both',
			'addresses.*.address_1' => 'required|string|max:255',
			'addresses.*.address_2' => 'nullable|string|max:255',
			'addresses.*.city' => 'required|string|max:255',
			'addresses.*.state' => 'required|string|max:255',
			'addresses.*.zip' => 'required|string|max:20',
			'addresses.*.country' => 'required|string|max:255',
		]);

		if ($validator->fails()) {
			return response()->json(['errors' => $validator->errors()], 422);
		}

		// Create customer
		$customer = Customer::create($request->only([
			'acumatica_customer_id',
			'name',
			'contact_person',
			'phone',
			'territory_id',
			'type',
			'payment_term',
		]));

		// Create addresses if provided
		if ($request->has('addresses') && is_array($request->addresses)) {
			foreach ($request->addresses as $addressData) {
				$customer->addresses()->create($addressData);
			}
		}

		// Load relationships
		$customer->load(['territory', 'addresses']);

		return response()->json($customer, 201);
	}

	/**
	 * Update the specified customer in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  int  $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function update(Request $request, $id)
	{
		$customer = Customer::findOrFail($id);

		$validator = Validator::make($request->all(), [
			'acumatica_customer_id' => 'string|unique:customer,acumatica_customer_id,' . $id,
			'name' => 'string|max:255',
			'contact_person' => 'nullable|string|max:255',
			'phone' => 'nullable|string|max:20',
			'territory_id' => 'exists:territory,id',
			'type' => 'in:retail,wholesale,distributor',
			'payment_term' => 'nullable|string|max:255',
		]);

		if ($validator->fails()) {
			return response()->json(['errors' => $validator->errors()], 422);
		}

		// Update customer
		$customer->update($request->only([
			'acumatica_customer_id',
			'name',
			'contact_person',
			'phone',
			'territory_id',
			'type',
			'payment_term',
		]));

		// Load relationships
		$customer->load(['territory', 'addresses']);

		return response()->json($customer);
	}

	/**
	 * Get customer addresses.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function getAddresses($id)
	{
		$customer = Customer::findOrFail($id);
		$addresses = $customer->addresses;
		
		return response()->json($addresses);
	}

	/**
	 * Get customer payment methods.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function getPaymentMethods($id)
	{
		$customer = Customer::findOrFail($id);
		$paymentMethods = $customer->paymentMethods;
		
		return response()->json($paymentMethods);
	}
	
	/**
	 * Return a small fixed set of customers for testing frontend-backend connectivity.
	 * NOTE: This endpoint is for testing purposes only and should not be used in production.
	 *
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function testCustomers()
	{
		try {
			// Get a small set of customers (limit to 5)
			$customers = Customer::with('salesperson')
				->select([
					'id',
					'name',
					'contact_person',
					'phone',
					'territory_id',
					'salesperson_id'
				])
				->limit(5)
				->get();
			
			// If no customers found, return mock data instead of empty array
			if ($customers->isEmpty()) {
				// Mock data for testing
				$mockCustomers = [
					[
						'id' => 1,
						'name' => 'Test Customer 1',
						'contact_person' => 'John Doe',
						'phone' => '123-456-7890',
						'territory_id' => 1,
						'salesperson_id' => 1,
						'salesperson' => [
							'id' => 1,
							'first_name' => 'Sales',
							'last_name' => 'Person',
							'email' => 'sales@example.com',
							'role' => 'sales_rep'
						]
					],
					[
						'id' => 2,
						'name' => 'Test Customer 2',
						'contact_person' => 'Jane Smith',
						'phone' => '987-654-3210',
						'territory_id' => 2,
						'salesperson_id' => 1,
						'salesperson' => [
							'id' => 1,
							'first_name' => 'Sales',
							'last_name' => 'Person',
							'email' => 'sales@example.com',
							'role' => 'sales_rep'
						]
					]
				];
				
				return response()->json([
					'message' => 'No customers found in database, returning mock data',
					'customers' => $mockCustomers
				]);
			}
			
			return response()->json([
				'message' => 'Test customers retrieved successfully',
				'customers' => $customers
			]);
		} catch (\Exception $e) {
			// Log the error
			\Log::error('Error in testCustomers endpoint: ' . $e->getMessage());
			
			// Return a friendly error message with mock data
			return response()->json([
				'message' => 'Error retrieving customers, using mock data instead',
				'error' => $e->getMessage(),
				'customers' => [
					[
						'id' => 999,
						'name' => 'Mock Error Customer',
						'contact_person' => 'Error Handler',
						'phone' => '000-000-0000',
						'territory_id' => 1,
						'salesperson_id' => 1,
						'salesperson' => [
							'id' => 1,
							'first_name' => 'Mock',
							'last_name' => 'User',
							'email' => 'mock@example.com',
							'role' => 'sales_rep'
						]
					]
				]
			], 200); // Return 200 instead of 500 to allow frontend testing to continue
		}
	}
	
	/**
		* Trigger customer sync from Acumatica via Node middleware
		* NOTE: This endpoint is for testing purposes only
		*
		* @return \Illuminate\Http\JsonResponse
		*/
	public function syncCustomersFromNode()
	{
		try {
			\Log::info('Customer sync triggered from frontend');
			
			$nodeService = app(\App\Services\NodeMiddlewareService::class);
			$result = $nodeService->syncCustomers();
			
			return response()->json([
				'success' => true,
				'message' => 'Customer sync completed successfully',
				'data' => $result
			]);
		} catch (\Exception $e) {
			\Log::error('Customer sync failed: ' . $e->getMessage());
			
			return response()->json([
				'success' => false,
				'message' => 'Customer sync failed',
				'error' => $e->getMessage()
			], 500);
		}
	}
	
	/**
		* Force logout from Acumatica API
		* NOTE: This endpoint is for testing purposes only
		*
		* @return \Illuminate\Http\JsonResponse
		*/
	public function forceAcumaticaLogout()
	{
		try {
			\Log::info('Force Acumatica logout triggered from frontend');
			
			$nodeService = app(\App\Services\NodeMiddlewareService::class);
			$response = \Illuminate\Support\Facades\Http::timeout($nodeService->timeout ?? 30)
				->withHeaders(['X-API-Key' => config('services.node_middleware.api_key')])
				->post(config('services.node_middleware.url') . '/api/acumatica/logout');
			
			if ($response->successful()) {
				return response()->json([
					'success' => true,
					'message' => 'Successfully logged out from Acumatica'
				]);
			} else {
				throw new \Exception('Failed to logout: ' . $response->body());
			}
		} catch (\Exception $e) {
			\Log::error('Force logout failed: ' . $e->getMessage());
			
			return response()->json([
				'success' => false,
				'message' => 'Logout failed',
				'error' => $e->getMessage()
			], 500);
		}
	}
}