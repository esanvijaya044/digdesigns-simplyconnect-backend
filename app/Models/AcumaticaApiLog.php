<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcumaticaApiLog extends Model
{
	/**
	 * The table associated with the model.
	 *
	 * @var string
	 */
	protected $table = 'acumatica_api_log';

	/**
	 * The attributes that are mass assignable.
	 *
	 * @var array<int, string>
	 */
	protected $fillable = [
		'endpoint',
		'payload',
		'response',
		'status',
	];

	/**
	 * Scope a query to only include successful API calls.
	 *
	 * @param  \Illuminate\Database\Eloquent\Builder  $query
	 * @return \Illuminate\Database\Eloquent\Builder
	 */
	public function scopeSuccessful($query)
	{
		return $query->where('status', 'success');
	}

	/**
	 * Scope a query to only include failed API calls.
	 *
	 * @param  \Illuminate\Database\Eloquent\Builder  $query
	 * @return \Illuminate\Database\Eloquent\Builder
	 */
	public function scopeFailed($query)
	{
		return $query->where('status', 'failed');
	}

	/**
	 * Scope a query to only include API calls to a specific endpoint.
	 *
	 * @param  \Illuminate\Database\Eloquent\Builder  $query
	 * @param  string  $endpoint
	 * @return \Illuminate\Database\Eloquent\Builder
	 */
	public function scopeToEndpoint($query, $endpoint)
	{
		return $query->where('endpoint', 'like', "%{$endpoint}%");
	}

	/**
	 * Get a truncated version of the payload for display.
	 *
	 * @param  int  $length
	 * @return string
	 */
	public function getTruncatedPayloadAttribute($length = 100)
	{
		if (strlen($this->payload) <= $length) {
			return $this->payload;
		}
		
		return substr($this->payload, 0, $length) . '...';
	}

	/**
	 * Get a truncated version of the response for display.
	 *
	 * @param  int  $length
	 * @return string
	 */
	public function getTruncatedResponseAttribute($length = 100)
	{
		if (strlen($this->response) <= $length) {
			return $this->response;
		}
		
		return substr($this->response, 0, $length) . '...';
	}
}