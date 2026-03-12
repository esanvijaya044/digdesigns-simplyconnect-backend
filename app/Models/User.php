<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
	use HasFactory, Notifiable;

	/**
	 * The attributes that are mass assignable.
	 *
	 * @var array<int, string>
	 */
	protected $fillable = [
		'acumatica_user_id',
		'first_name',
		'last_name',
		'email',
		'password',
		'role',
		'status',
		'show_mode_enabled',
		'last_login',
	];

	/**
	 * The attributes that should be hidden for serialization.
	 *
	 * @var array<int, string>
	 */
	protected $hidden = [
		'password',
	];

	/**
	 * Get the attributes that should be cast.
	 *
	 * @return array<string, string>
	 */
	protected function casts(): array
	{
		return [
			'password' => 'hashed',
			'status' => 'boolean',
			'show_mode_enabled' => 'boolean',
			'last_login' => 'datetime',
		];
	}

	/**
	 * Get the identifier that will be stored in the subject claim of the JWT.
	 *
	 * @return mixed
	 */
	public function getJWTIdentifier()
	{
		return $this->getKey();
	}

	/**
	 * Return a key value array, containing any custom claims to be added to the JWT.
	 *
	 * @return array
	 */
	public function getJWTCustomClaims()
	{
		return [
			'role' => $this->role,
			'email' => $this->email,
		];
	}

	/**
	 * Get the territories that belong to the user.
	 */
	public function territories()
	{
		return $this->belongsToMany(Territory::class, 'user_territory');
	}

	/**
	 * Get the user's preference.
	 */
	public function preference()
	{
		return $this->hasOne(UserPreference::class);
	}

	/**
	 * Get the orders created by the user.
	 */
	public function orders()
	{
		return $this->hasMany(Order::class, 'rep_id');
	}

	/**
	 * Get the visit logs created by the user.
	 */
	public function visitLogs()
	{
		return $this->hasMany(VisitLog::class);
	}

	/**
	 * Get the customer assigned to the sales person.
	 */
	public function customers()
	{
		return $this->hasMany(Customer::class, 'salesperson_id');
	}


	/// Section: Functions

	/**
	 * Determine if the user is a salesperson.
	 *
	 * @return bool
	 */
	public function isSalesperson(): bool
	{
		return $this->role === 'sales_rep';
	}

}
