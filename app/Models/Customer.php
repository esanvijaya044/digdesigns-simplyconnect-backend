<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
	use HasFactory;
	/**
	 * The table associated with the model.
	 *
	 * @var string
	 */
	protected $table = 'customer';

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
		'acumatica_customer_id',
		'name',
		'contact_person',
		'phone',
		'email',
		'territory_id',
		'customer_type_id',
		'payment_term',
		'credit_limit',
		'current_balance',
		'status',
		'salesperson_id'
	];

	/**
	 * Get the territory that owns the customer.
	 */
	public function territory()
	{
		return $this->belongsTo(Territory::class);
	}

	/**
	 * Get the customer type that owns the customer.
	 */
	public function customerType()
	{
		return $this->belongsTo(CustomerType::class);
	}

	/**
	 * Get the addresses for the customer.
	 */
	public function addresses()
	{
		return $this->hasMany(CustomerAddress::class);
	}

	/**
	 * Get the payment methods for the customer.
	 */
	public function paymentMethods()
	{
		return $this->hasMany(CustomerPaymentMethod::class);
	}

	/**
	 * Get the transactions for the customer.
	 */
	public function transactions()
	{
		return $this->hasMany(Transaction::class);
	}

	/**
	 * Get the orders for the customer.
	 */
	public function orders()
	{
		return $this->hasMany(Order::class);
	}

	/**
	 * Get the visit logs for the customer.
	 */
	public function visitLogs()
	{
		return $this->hasMany(VisitLog::class);
	}

	/**
	 * Get the sales person for the customer.
	 */
	public function salesperson()
	{
		return $this->belongsTo(User::class, 'salesperson_id');
	}
}