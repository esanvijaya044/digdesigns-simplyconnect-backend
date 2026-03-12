<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;

class ProductController extends Controller
{
	/**
	 * Create a new controller instance.
	 *
	 * @return void
	 */
	public function __construct()
	{
		$this->middleware('auth:api');
	}

	/**
	 * Display a listing of the products.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function index(Request $request)
	{
		// Get query parameters
		$perPage = $request->query('per_page', 15);
		$search = $request->query('search');
		$category = $request->query('category');
		$status = $request->query('status');
		$minPrice = $request->query('min_price');
		$maxPrice = $request->query('max_price');
		
		// Start query
		$query = Product::query();
		
		// Apply filters
		if ($search) {
			$query->where(function ($q) use ($search) {
				$q->where('name', 'like', "%{$search}%")
				  ->orWhere('sku', 'like', "%{$search}%")
				  ->orWhere('description', 'like', "%{$search}%")
				  ->orWhere('acumatica_product_id', 'like', "%{$search}%");
			});
		}
		
		if ($category) {
			$query->where('category_id', $category);
		}
		
		if ($status) {
			$query->where('status', $status);
		}
		
		if ($minPrice) {
			$query->where('price', '>=', $minPrice);
		}
		
		if ($maxPrice) {
			$query->where('price', '<=', $maxPrice);
		}
		
		// Get results with pagination and relationships
		$products = $query->with(['category'])->paginate($perPage);
		
		return response()->json($products);
	}

	/**
	 * Display the specified product.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function show($id)
	{
		$product = Product::with(['category', 'images'])->findOrFail($id);
		
		return response()->json($product);
	}

	/**
	 * Get product images.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function getImages($id)
	{
		$product = Product::findOrFail($id);
		$images = $product->images;
		
		return response()->json($images);
	}
}