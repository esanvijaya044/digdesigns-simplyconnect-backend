<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPreference extends Model
{
	/**
	 * The table associated with the model.
	 *
	 * @var string
	 */
	protected $table = 'user_preference';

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
		'user_id',
		'language',
		'date_format',
		'timezone',
		'currency',
		'push_notifications',
		'email_notifications',
		'order_updates',
		'auto_sync',
	];

	/**
	 * The attributes that should be cast.
	 *
	 * @var array<string, string>
	 */
	protected $casts = [
		'push_notifications' => 'boolean',
		'email_notifications' => 'boolean',
		'order_updates' => 'boolean',
		'auto_sync' => 'boolean',
	];

	/**
	 * Get the user that owns the preferences.
	 */
	public function user()
	{
		return $this->belongsTo(User::class);
	}

	/**
	 * Get available languages.
	 *
	 * @return array
	 */
	public static function getAvailableLanguages()
	{
		return [
			'en' => 'English',
			'es' => 'Spanish',
			'fr' => 'French',
		];
	}

	/**
	 * Get available date formats.
	 *
	 * @return array
	 */
	public static function getAvailableDateFormats()
	{
		return [
			'Y-m-d' => 'YYYY-MM-DD',
			'm/d/Y' => 'MM/DD/YYYY',
			'd/m/Y' => 'DD/MM/YYYY',
		];
	}

	/**
	 * Get available currencies.
	 *
	 * @return array
	 */
	public static function getAvailableCurrencies()
	{
		return [
			'USD' => 'US Dollar',
			'EUR' => 'Euro',
			'GBP' => 'British Pound',
			'CAD' => 'Canadian Dollar',
		];
	}
}