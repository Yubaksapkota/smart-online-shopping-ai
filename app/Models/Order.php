<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'total_price',
        'status',
        'payment_method',
        'shipping_address',
        'city',
        'postal_code',
        'notes',
        'tracking_number',
        'shipped_at',
        'delivered_at',
    ];

    protected $casts = [
        'total_price' => 'float',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user who placed this order
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get products in this order
     */
    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_product')
            ->withPivot('quantity', 'price')
            ->withTimestamps();
    }

    /**
     * Alias for products relationship used in some views
     */
    public function items()
    {
        return $this->products();
    }

    /**
     * Scope to get orders by status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope to get recent orders
     */
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    /**
     * Get the total item count in the order
     */
    public function getTotalItemsAttribute()
    {
        return $this->products()->sum('order_product.quantity');
    }

    /**
     * Check if order is shipped
     */
    public function isShipped(): bool
    {
        return $this->status === 'shipped' || !is_null($this->shipped_at);
    }

    /**
     * Check if order is delivered
     */
    public function isDelivered(): bool
    {
        return $this->status === 'delivered' || !is_null($this->delivered_at);
    }

    /**
     * Calculate profit for this order
     */
    public function calculateProfit(): float
    {
        $profit = 0;
        
        foreach ($this->products as $product) {
            $cost = $product->cost ?? 0;
            $salePrice = $product->pivot->price ?? $product->price;
            $quantity = $product->pivot->quantity ?? 1;
            $itemProfit = ($salePrice - $cost) * $quantity;
            $profit += $itemProfit;
        }
        
        return $profit;
    }
}
