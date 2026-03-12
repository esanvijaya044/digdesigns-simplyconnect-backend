<?php

namespace App\Helpers;

class DataSanitizer
{
	/**
	 * Sanitize value to ensure it's a string or null
	 * Handles arrays, objects, and other non-string types
	 * 
	 * @param mixed $value The value to sanitize
	 * @return string|null The sanitized string value or null
	 */
	public static function sanitizeString($value): ?string
	{
		// Return null for empty/null values
		if ($value === null || $value === '') {
			return null;
		}
		
		// Handle arrays - return null for empty, first element for non-empty
		if (is_array($value)) {
			return empty($value) ? null : (string)$value[0];
		}
		
		// Handle objects - try to convert to string
		if (is_object($value)) {
			return method_exists($value, '__toString') ? (string)$value : null;
		}
		
		// Convert to string for all other types
		return (string)$value;
	}
	
	/**
	 * Sanitize array of values to ensure all are strings or null
	 * 
	 * @param array $data Array of values to sanitize
	 * @param array $keys Optional array of specific keys to sanitize
	 * @return array The sanitized array
	 */
	public static function sanitizeArray(array $data, array $keys = []): array
	{
		// If specific keys provided, only sanitize those
		if (!empty($keys)) {
			foreach ($keys as $key) {
				if (isset($data[$key])) {
					$data[$key] = self::sanitizeString($data[$key]);
				}
			}
			return $data;
		}
		
		// Otherwise sanitize all values
		foreach ($data as $key => $value) {
			$data[$key] = self::sanitizeString($value);
		}
		
		return $data;
	}
	
	/**
	 * Sanitize value to ensure it's an integer or null
	 * 
	 * @param mixed $value The value to sanitize
	 * @return int|null The sanitized integer value or null
	 */
	public static function sanitizeInt($value): ?int
	{
		if ($value === null || $value === '') {
			return null;
		}
		
		if (is_array($value)) {
			return empty($value) ? null : (int)$value[0];
		}
		
		return (int)$value;
	}
	
	/**
	 * Sanitize value to ensure it's a float or null
	 * 
	 * @param mixed $value The value to sanitize
	 * @return float|null The sanitized float value or null
	 */
	public static function sanitizeFloat($value): ?float
	{
		if ($value === null || $value === '') {
			return null;
		}
		
		if (is_array($value)) {
			return empty($value) ? null : (float)$value[0];
		}
		
		return (float)$value;
	}
	
	/**
	 * Sanitize value to ensure it's a boolean
	 * 
	 * @param mixed $value The value to sanitize
	 * @return bool The sanitized boolean value
	 */
	public static function sanitizeBool($value): bool
	{
		if (is_array($value)) {
			return !empty($value);
		}
		
		return (bool)$value;
	}
}
