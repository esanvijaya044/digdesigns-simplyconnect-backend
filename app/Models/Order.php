<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
	use HasFactory;
	/**
	 * The table associated with the model.
	 *
	 * @var string
	 */
	protected $table = 'order';

	/**
	 * The attributes that are mass assignable.
	 *
	 * @var array<int, string>
	 */
	protected $fillable = [
		'order_number',
		'rep_id',
		'customer_id',
		'acumatica_order_id',
		'total',
		'sub_total',
		'pdf_url',
		'split_ship_preview',
		'tracking_number',
		'shipping_date',
		'delivery_date',
		'notes',
		'sync_status',
		'status',
	];

	/**
	 * The attributes that should be cast.
	 *
	 * @var array<string, string>
	 */
	protected $casts = [
		'total' => 'decimal:2',
		'sub_total' => 'decimal:2',
		'split_ship_preview' => 'boolean',
		'shipping_date' => 'date',
		'delivery_date' => 'date',
	];

	/**
	 * Get the sales rep that owns the order.
	 */
	public function rep()
	{
		return $this->belongsTo(User::class, 'rep_id');
	}

	/**
	 * Get the customer that owns the order.
	 */
	public function customer()
	{
		return $this->belongsTo(Customer::class);
	}

	/**
	 * Get the items for the order.
	 */
	public function items()
	{
		return $this->hasMany(OrderItem::class);
	}

	/**
	 * Get the shipments for the order.
	 */
	public function shipments()
	{
		return $this->hasMany(Shipment::class);
	}

	/**
	 * Get the split preview cache for the order.
	 */
	public function splitPreviewCache()
	{
		return $this->hasOne(OrderSplitPreviewCache::class);
	}

	/**
	 * Scope a query to only include orders for the current user.
	 *
	 * @param  \Illuminate\Database\Eloquent\Builder  $query
	 * @param  int  $userId
	 * @return \Illuminate\Database\Eloquent\Builder
	 */
	public function scopeForUser($query, $userId)
	{
		return $query->where('rep_id', $userId);
	}

	/**
	 * Scope a query to only include draft orders.
	 *
	 * @param  \Illuminate\Database\Eloquent\Builder  $query
	 * @return \Illuminate\Database\Eloquent\Builder
	 */
	public function scopeDraft($query)
	{
		return $query->where('status', 'draft');
	}

	/**
	 * Scope a query to only include pending sync orders.
	 *
	 * @param  \Illuminate\Database\Eloquent\Builder  $query
	 * @return \Illuminate\Database\Eloquent\Builder
	 */
	public function scopePendingSync($query)
	{
		return $query->where('sync_status', 'pending');
	}

	/**
	 * Check if order is editable.
	 *
	 * @return bool
	 */
	public function getIsEditableAttribute()
	{
		return $this->status === 'draft';
	}

	/**
	 * Calculate order totals.
	 */
	public function calculateTotals()
	{
		$subTotal = $this->items->sum(function ($item) {
			return $item->quantity * $item->unit_price;
		});

		// For now, total is same as subtotal (no tax, shipping, etc.)
		$total = $subTotal;

		$this->sub_total = $subTotal;
		$this->total = $total;

		return $this;
	}
}