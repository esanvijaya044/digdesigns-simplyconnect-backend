<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerPaymentMethod extends Model
{
	use HasFactory;
	/**
	 * The table associated with the model.
	 *
	 * @var string
	 */
	protected $table = 'customer_payment_method';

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
		'customer_id',
		'token',
		'method_type',
		'last4',
		'expiration',
		'is_default',
	];

	/**
	 * The attributes that should be cast.
	 *
	 * @var array<string, string>
	 */
	protected $casts = [
		'is_default' => 'boolean',
	];

	/**
	 * Get the customer that owns the payment method.
	 */
	public function customer()
	{
		return $this->belongsTo(Customer::class);
	}

	/**
	 * Get masked payment method display.
	 *
	 * @return string
	 */
	public function getDisplayNameAttribute()
	{
		$type = ucfirst($this->method_type);
		
		if ($this->method_type === 'card') {
			return "{$type} ending in {$this->last4}";
		}
		
		return $type;
	}
}