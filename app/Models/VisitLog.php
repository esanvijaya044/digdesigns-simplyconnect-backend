<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitLog extends Model
{
	/**
	 * The table associated with the model.
	 *
	 * @var string
	 */
	protected $table = 'visit_log';

	/**
	 * The attributes that are mass assignable.
	 *
	 * @var array<int, string>
	 */
	protected $fillable = [
		'user_id',
		'customer_id',
		'notes',
		'photos',
		'type',
		'status',
	];

	/**
	 * The attributes that should be cast.
	 *
	 * @var array<string, string>
	 */
	protected $casts = [
		'photos' => 'json',
	];

	/**
	 * Get the user that owns the visit log.
	 */
	public function user()
	{
		return $this->belongsTo(User::class);
	}

	/**
	 * Get the customer that was visited.
	 */
	public function customer()
	{
		return $this->belongsTo(Customer::class);
	}

	/**
	 * Scope a query to only include visit logs for a specific user.
	 *
	 * @param  \Illuminate\Database\Eloquent\Builder  $query
	 * @param  int  $userId
	 * @return \Illuminate\Database\Eloquent\Builder
	 */
	public function scopeForUser($query, $userId)
	{
		return $query->where('user_id', $userId);
	}

	/**
	 * Scope a query to only include visit logs for a specific customer.
	 *
	 * @param  \Illuminate\Database\Eloquent\Builder  $query
	 * @param  int  $customerId
	 * @return \Illuminate\Database\Eloquent\Builder
	 */
	public function scopeForCustomer($query, $customerId)
	{
		return $query->where('customer_id', $customerId);
	}

	/**
	 * Scope a query to only include visit logs of a specific type.
	 *
	 * @param  \Illuminate\Database\Eloquent\Builder  $query
	 * @param  string  $type
	 * @return \Illuminate\Database\Eloquent\Builder
	 */
	public function scopeOfType($query, $type)
	{
		return $query->where('type', $type);
	}
}