<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
	use HasFactory;
	/**
	 * The table associated with the model.
	 *
	 * @var string
	 */
	protected $table = 'shipment';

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
		'tracking_number',
		'courier',
		'status',
		'shipped_at',
		'delivered_at',
	];

	/**
	 * The attributes that should be cast.
	 *
	 * @var array<string, string>
	 */
	protected $casts = [
		'shipped_at' => 'datetime',
		'delivered_at' => 'datetime',
	];

	/**
	 * Get the order that owns the shipment.
	 */
	public function order()
	{
		return $this->belongsTo(Order::class);
	}

	/**
	 * Get tracking URL based on courier.
	 *
	 * @return string|null
	 */
	public function getTrackingUrlAttribute()
	{
		$trackingNumber = $this->tracking_number;
		
		switch (strtolower($this->courier)) {
			case 'ups':
				return "https://www.ups.com/track?tracknum={$trackingNumber}";
			case 'fedex':
				return "https://www.fedex.com/fedextrack/?trknbr={$trackingNumber}";
			case 'usps':
				return "https://tools.usps.com/go/TrackConfirmAction?tLabels={$trackingNumber}";
			case 'dhl':
				return "https://www.dhl.com/en/express/tracking.html?AWB={$trackingNumber}";
			default:
				return null;
		}
	}

	/**
	 * Check if shipment is delivered.
	 *
	 * @return bool
	 */
	public function isDelivered()
	{
		return $this->status === 'delivered' && $this->delivered_at !== null;
	}
}