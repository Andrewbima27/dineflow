<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerStatistic extends Model
{
    protected $fillable = [

        'seller_id',

        'total_products',
        'total_orders',

        'total_revenue',

        'average_rating',
    ];

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}