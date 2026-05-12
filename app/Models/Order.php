<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'uid',
        'order_date',
        'shipping_address',
        'total_item_amount',
        'payment_amount',
        'change',
        'status'
    ];
    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_items', 'oid', 'pid')
            ->using(OrderItem::class)
            ->withPivot('qty', 'price_at_purchase')
            ->withTimestamps();
    }
}
