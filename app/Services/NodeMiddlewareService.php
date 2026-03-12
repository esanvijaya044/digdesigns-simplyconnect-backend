<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Helpers\DataSanitizer;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class NodeMiddlewareService
{
	protected string $baseUrl;
	protected string $apiKey;
	protected int $timeout;
	
	public function __construct()
	{
		$this->baseUrl = config('services.node_middleware.url');
		$this->apiKey = config('services.node_middleware.api_key');
		$this->timeout = config('services.node_middleware.timeout', 30);
	}
	
	/**
	 * Trigger customer sync from Acumatica via Node middleware
	 */
	public function syncCustomers(array $filters = []): array
	{
		try {
			Log::info('Triggering customer sync via Node middleware', ['filters' => $filters]);
			
			$response = Http::timeout($this->timeout)
				->withHeaders(['X-API-Key' => $this->apiKey])
				->post("{$this->baseUrl}/api/customers/sync", [
					'filters' => $filters
				]);
			
			if (!$response->successful()) {
				throw new \Exception("Node middleware sync failed: {$response->status()}");
			}
			
			$result = $response->json();
			$customers = $result['customers'] ?? [];
			
			// Upsert customers into database
			$this->upsertCustomers($customers);
			
			return $result;
		} catch (\Exception $e) {
			Log::error('Node middleware sync error', ['error' => $e->getMessage()]);
			throw $e;
		}
	}
	
	/**
	 * Fetch customers from Node middleware
	 */
	public function fetchCustomers(array $filters = []): array
	{
		try {
			$response = Http::timeout($this->timeout)
				->withHeaders(['X-API-Key' => $this->apiKey])
				->get("{$this->baseUrl}/api/customers", $filters);
			
			if (!$response->successful()) {
				throw new \Exception("Node middleware fetch failed: {$response->status()}");
			}
			
			return $response->json()['customers'] ?? [];
		} catch (\Exception $e) {
			Log::error('Node middleware fetch error', ['error' => $e->getMessage()]);
			throw $e;
		}
	}
	
	/**
	 * Upsert customers into Laravel database
	 */
	protected function upsertCustomers(array $customers): void
	{
		DB::beginTransaction();
		
		try {
			foreach ($customers as $customerData) {
				$this->upsertCustomer($customerData);
			}
			
			DB::commit();
			Log::info('Successfully upserted customers', ['count' => count($customers)]);
		} catch (\Exception $e) {
			DB::rollBack();
			Log::error('Error upserting customers', ['error' => $e->getMessage()]);
			throw $e;
		}
	}
	
	/**
	 * Upsert single customer
	 */
	protected function upsertCustomer(array $data): void
	{
		// Sanitize customer data - ensure all fields are strings or null
		$sanitizedData = [
			'name' => DataSanitizer::sanitizeString($data['name']),
			'contact_person' => DataSanitizer::sanitizeString($data['contact_person'] ?? null),
			'phone' => DataSanitizer::sanitizeString($data['phone'] ?? null),
			'email' => DataSanitizer::sanitizeString($data['email'] ?? null),
			'territory_id' => $data['territory_id'] ?? null,
			'payment_term' => DataSanitizer::sanitizeString($data['payment_term'] ?? null),
			'credit_limit' => DataSanitizer::sanitizeString($data['credit_limit'] ?? null),
			'current_balance' => DataSanitizer::sanitizeString($data['current_balance'] ?? null),
			'status' => DataSanitizer::sanitizeString($data['customer_status'] ?? 'Active'),
			// 'salesperson_id' => $data['salesperson_id'] ?? null,
			'salesperson_id' => null
		];
		
		// Create or update customer
		$customer = Customer::updateOrCreate(
			['acumatica_customer_id' => $data['acumatica_customer_id']],
			[
				'name' => $sanitizedData['name'],
				'contact_person' => $sanitizedData['contact_person'],
				'phone' => $sanitizedData['phone'],
				'email' => $sanitizedData['email'],
				'territory_id' => $sanitizedData['territory_id'],
				// 'customer_type_id' => $data['customer_type_id'],
				'customer_type_id' => 2, // to do: should map from CustomerType model based on acumatica_value $data['customerType']
				'payment_term' => $sanitizedData['payment_term'],
				'credit_limit' => $sanitizedData['credit_limit'],
				'current_balance' => $sanitizedData['current_balance'],
				'status' => $sanitizedData['status'],
				'salesperson_id' => $sanitizedData['salesperson_id'],
			]
		);
		
		// Handle addresses
		if (isset($data['addresses']) && is_array($data['addresses'])) {
			foreach ($data['addresses'] as $addressData) {
				// Only upsert if we have address_1 (required field)
				if (!empty($addressData['address_1'])) {
					// Sanitize address data - ensure all fields are strings or null
					$sanitizedAddress = [
						'customer_id' => $customer->id,
						'type' => DataSanitizer::sanitizeString($addressData['type'] ?? null),
						'address_1' => DataSanitizer::sanitizeString($addressData['address_1'] ?? null),
						'address_2' => DataSanitizer::sanitizeString($addressData['address_2'] ?? null),
						'city' => DataSanitizer::sanitizeString($addressData['city'] ?? null),
						'state' => DataSanitizer::sanitizeString($addressData['state'] ?? null),
						'zip' => DataSanitizer::sanitizeString($addressData['zip'] ?? null),
						'country' => DataSanitizer::sanitizeString($addressData['country'] ?? 'US'),
					];
					
					CustomerAddress::updateOrCreate(
						[
							'customer_id' => $customer->id,
							'type' => $sanitizedAddress['type'],
						],
						$sanitizedAddress
					);
				}
			}
		}
	}
}
