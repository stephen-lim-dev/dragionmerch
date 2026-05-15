<?php

namespace App\Models;

use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

#[Fillable(['uid', 'p_name', 'p_description', 'base_price', 'stock'])]
class Product extends Model implements HasMedia
{
    use InteractsWithMedia;
    use HasFactory;
    use SoftDeletes;
    public function seller()
    {
        return $this->belongsTo(User::class, 'uid');
    }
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
