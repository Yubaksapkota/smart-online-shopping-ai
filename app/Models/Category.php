<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'description'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Scope to get featured categories
     */
    public function scopeFeatured($query)
    {
        return $query->orderBy('sort_order', 'asc');
    }

    /**
     * Get product count for this category
     */
    public function getProductCountAttribute()
    {
        return $this->products()->count();
    }
}
