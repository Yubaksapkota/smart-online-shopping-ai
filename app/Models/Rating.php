<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Rating Model
 * 
 * Stores product ratings and reviews from users.
 */
class Rating extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'rating',
        'review',
        'helpful_count',
    ];

    protected $casts = [
        'rating' => 'integer',
        'helpful_count' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user who made the rating
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the product being rated
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Scope to get ratings for a specific product
     */
    public function scopeForProduct($query, $productId)
    {
        return $query->where('product_id', $productId)->orderBy('created_at', 'desc');
    }

    /**
     * Scope to get average rating
     */
    public function scopeAverageRating($query, $productId)
    {
        return $query->where('product_id', $productId)->avg('rating');
    }

    /**
     * Get average rating for a product
     */
    public static function getAverageRating($productId)
    {
        return static::where('product_id', $productId)->avg('rating') ?? 0;
    }

    /**
     * Get rating count for a product
     */
    public static function getRatingCount($productId)
    {
        return static::where('product_id', $productId)->count();
    }
}
