<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

/**
 * Controller for test endpoints
 * NOTE: These endpoints are for testing purposes only and should not be used in production.
 */
class TestController extends Controller
{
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
}