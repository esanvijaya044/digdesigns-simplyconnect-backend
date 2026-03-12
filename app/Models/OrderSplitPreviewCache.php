<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderSplitPreviewCache extends Model
{
	/**
	 * The table associated with the model.
	 *
	 * @var string
	 */
	protected $table = 'order_split_preview_cache';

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
		'preview_json',
		'generated_at',
	];

	/**
	 * The attributes that should be cast.
	 *
	 * @var array<string, string>
	 */
	protected $casts = [
		'preview_json' => 'array',
		'generated_at' => 'datetime',
	];

	/**
	 * Get the order that owns the split preview cache.
	 */
	public function order()
	{
		return $this->belongsTo(Order::class);
	}

	/**
	 * Check if the cache is still valid (less than 24 hours old).
	 *
	 * @return bool
	 */
	public function isValid()
	{
		return $this->generated_at->diffInHours(now()) < 24;
	}
}