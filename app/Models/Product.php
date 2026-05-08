<?php

namespace App\Models;

use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['uid', 'p_name', 'p_description', 'base_price', 'stock'])]
class Product extends Model
{
    use HasFactory;
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'product_category', 'pid', 'cid');
    }
    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items', 'pid', 'oid')
            ->using(OrderItem::class)
            ->withPivot('qty', 'price_at_purchase')
            ->withTimestamps();
    }
}
