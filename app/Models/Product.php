<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
	use HasFactory;
	/**
	 * The table associated with the model.
	 *
	 * @var string
	 */
	protected $table = 'product';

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
		'acumatica_product_id',
		'category_id',
		'name',
		'sku',
		'description',
		'default_image_url',
		'price',
		'stock',
		'status',
	];

	/**
	 * The attributes that should be cast.
	 *
	 * @var array<string, string>
	 */
	protected $casts = [
		'price' => 'decimal:2',
		'stock' => 'decimal:2',
	];

	/**
	 * Get the category that owns the product.
	 */
	public function category()
	{
		return $this->belongsTo(Category::class);
	}

	/**
	 * Get the images for the product.
	 */
	public function images()
	{
		return $this->hasMany(ProductImage::class);
	}

	/**
	 * Get the order items for the product.
	 */
	public function orderItems()
	{
		return $this->hasMany(OrderItem::class);
	}

	/**
	 * Scope a query to only include active products.
	 *
	 * @param  \Illuminate\Database\Eloquent\Builder  $query
	 * @return \Illuminate\Database\Eloquent\Builder
	 */
	public function scopeActive($query)
	{
		return $query->where('status', 'active');
	}

	/**
	 * Check if product is in stock.
	 *
	 * @return bool
	 */
	public function getInStockAttribute()
	{
		return $this->stock > 0 && $this->status === 'active';
	}
}