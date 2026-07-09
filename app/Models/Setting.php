<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        "marketplace_name",
        "support_email",
        "delivery_fee",
        "delivery_time",
    ];
}
