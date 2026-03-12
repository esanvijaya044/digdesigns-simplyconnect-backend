<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SyncLog extends Model
{
	/**
	 * The table associated with the model.
	 *
	 * @var string
	 */
	protected $table = 'sync_log';

	/**
	 * The attributes that are mass assignable.
	 *
	 * @var array<int, string>
	 */
	protected $fillable = [
		'entity_type',
		'entity_id',
		'status',
		'error_message',
		'attempt_count',
		'last_attempt_at',
	];

	/**
	 * The attributes that should be cast.
	 *
	 * @var array<string, string>
	 */
	protected $casts = [
		'attempt_count' => 'integer',
		'last_attempt_at' => 'datetime',
	];

	/**
	 * Get the related entity based on entity_type.
	 *
	 * @return \Illuminate\Database\Eloquent\Relations\MorphTo
	 */
	public function entity()
	{
		switch ($this->entity_type) {
			case 'order':
				return $this->belongsTo(Order::class, 'entity_id');
			case 'customer':
				return $this->belongsTo(Customer::class, 'entity_id');
			case 'product':
				return $this->belongsTo(Product::class, 'entity_id');
			default:
				return null;
		}
	}

	/**
	 * Scope a query to only include failed syncs.
	 *
	 * @param  \Illuminate\Database\Eloquent\Builder  $query
	 * @return \Illuminate\Database\Eloquent\Builder
	 */
	public function scopeFailed($query)
	{
		return $query->where('status', 'failed');
	}

	/**
	 * Scope a query to only include pending syncs.
	 *
	 * @param  \Illuminate\Database\Eloquent\Builder  $query
	 * @return \Illuminate\Database\Eloquent\Builder
	 */
	public function scopePending($query)
	{
		return $query->where('status', 'pending');
	}

	/**
	 * Increment the attempt count.
	 *
	 * @return $this
	 */
	public function incrementAttempt()
	{
		$this->attempt_count += 1;
		$this->last_attempt_at = now();
		
		return $this;
	}
}