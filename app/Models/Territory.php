<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Territory extends Model
{
	use HasFactory;
	/**
	 * The table associated with the model.
	 *
	 * @var string
	 */
	protected $table = 'territory';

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
		'territory',
	];

	/**
	 * Get the users that belong to the territory.
	 */
	public function users()
	{
		return $this->belongsToMany(User::class, 'user_territory');
	}

	/**
	 * Get the customers in this territory.
	 */
	public function customers()
	{
		return $this->hasMany(Customer::class);
	}
}