<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Category;
use App\Models\OrderItem;

class Product extends Model
{
    protected $fillable = [

        'seller_id',
        'category_id',

        'name',
        'slug',

        'description',

        'price',
        'stock',

        'preparation_time',

        'image',

        'is_featured',
        'is_active',
    ];

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}