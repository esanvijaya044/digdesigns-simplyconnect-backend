<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerType extends Model
{
	use HasFactory;
	/**
	 * The table associated with the model.
	 *
	 * @var string
	 */
	protected $table = 'customer_type';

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
		'acumatica_value',
		'name',
		'payment_term',
		'credit_limit',
		'is_active',
	];

	/**
	 * The attributes that should be cast.
	 *
	 * @var array<string, string>
	 */
	protected $casts = [
		'credit_limit' => 'decimal:2',
		'is_active' => 'boolean',
	];

	/**
	 * Get the customers for the customer type.
	 */
	public function customers()
	{
		return $this->hasMany(Customer::class);
	}
}