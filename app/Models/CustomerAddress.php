<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerAddress extends Model
{
	use HasFactory;
	/**
	 * The table associated with the model.
	 *
	 * @var string
	 */
	protected $table = 'customer_addresses';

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
		'type',
		'address_1',
		'address_2',
		'city',
		'state',
		'zip',
		'country',
	];

	/**
	 * Get the customer that owns the address.
	 */
	public function customer()
	{
		return $this->belongsTo(Customer::class);
	}

	/**
	 * Get formatted full address.
	 *
	 * @return string
	 */
	public function getFullAddressAttribute()
	{
		$address = $this->address_1;
		
		if ($this->address_2) {
			$address .= ', ' . $this->address_2;
		}
		
		return $address . ', ' . $this->city . ', ' . $this->state . ' ' . $this->zip . ', ' . $this->country;
	}
}