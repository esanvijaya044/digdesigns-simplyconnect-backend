<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
	use HasFactory;
	/**
	 * The table associated with the model.
	 *
	 * @var string
	 */
	protected $table = 'order_item';

	/**
	 * Indicates if the model should be timestamped.
	 *
	 * @var bool
	 */
	public $timestamps = false;

	/**
	 * The attributes that are mass assignable.
	 *
	 * @var array<int, string>
	 */
	protected $fillable = [
		'order_id',
		'product_id',
		'quantity',
		'unit_price',
		'total_price',
	];

	/**
	 * The attributes that should be cast.
	 *
	 * @var array<string, string>
	 */
	protected $casts = [
		'quantity' => 'decimal:2',
		'unit_price' => 'decimal:2',
		'total_price' => 'decimal:2',
	];

	/**
	 * Get the order that owns the item.
	 */
	public function order()
	{
		return $this->belongsTo(Order::class);
	}

	/**
	 * Get the product for the order item.
	 */
	public function product()
	{
		return $this->belongsTo(Product::class);
	}

	/**
	 * Calculate the total price based on quantity and unit price.
	 */
	public function calculateTotal()
	{
		$this->total_price = $this->quantity * $this->unit_price;
		
		return $this;
	}
}