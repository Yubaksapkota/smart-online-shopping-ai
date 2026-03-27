<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Interaction Model
 * 
 * Tracks user interactions with products for AI recommendation training.
 * Types: view, click, added_to_cart, purchased, rated
 */
class Interaction extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'type',
        'interaction_strength',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'json',
        'interaction_strength' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that made the interaction
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the product that was interacted with
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Scope to get interactions by type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope to get recent interactions
     */
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }
}
