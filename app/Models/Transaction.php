<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
	use HasFactory;
	/**
	 * The table associated with the model.
	 *
	 * @var string
	 */
	protected $table = 'transaction';

	/**
	 * The attributes that are mass assignable.
	 *
	 * @var array<int, string>
	 */
	protected $fillable = [
		'customer_id',
		'type',
		'reference_id',
		'reference_number',
		'amount',
		'description',
		'status',
		'metadata',
	];

	/**
	 * The attributes that should be cast.
	 *
	 * @var array<string, string>
	 */
	protected $casts = [
		'amount' => 'decimal:2',
		'metadata' => 'json',
	];

	/**
	 * Get the customer that owns the transaction.
	 */
	public function customer()
	{
		return $this->belongsTo(Customer::class);
	}

	/**
	 * Scope a query to only include completed transactions.
	 *
	 * @param  \Illuminate\Database\Eloquent\Builder  $query
	 * @return \Illuminate\Database\Eloquent\Builder
	 */
	public function scopeCompleted($query)
	{
		return $query->where('status', 'completed');
	}

	/**
	 * Scope a query to only include payment transactions.
	 *
	 * @param  \Illuminate\Database\Eloquent\Builder  $query
	 * @return \Illuminate\Database\Eloquent\Builder
	 */
	public function scopePayments($query)
	{
		return $query->where('type', 'payment');
	}

	/**
	 * Scope a query to only include refund transactions.
	 *
	 * @param  \Illuminate\Database\Eloquent\Builder  $query
	 * @return \Illuminate\Database\Eloquent\Builder
	 */
	public function scopeRefunds($query)
	{
		return $query->where('type', 'refund');
	}
}