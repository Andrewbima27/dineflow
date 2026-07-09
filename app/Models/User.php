<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Product;
use App\Models\Order;
use App\Models\Wishlist;

class User extends Authenticatable
{
    use HasRoles;
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        "name",
        "email",
        "password",
        "is_suspended",
        "is_verified",
        "avatar",

        "otp_code",
        "otp_expires_at",
        "last_login_at",
        "otp_attempts",
        "otp_locked_until",
        "otp_last_sent_at",
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = ["password", "remember_token"];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            "email_verified_at" => "datetime",

            "last_login_at" => "datetime",

            "otp_expires_at" => "datetime",

            "otp_locked_until" => "datetime",

            "otp_last_sent_at" => "datetime",

            "password" => "hashed",
        ];
    }

    public function products()
    {
        return $this->hasMany(Product::class, "seller_id");
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    public function cart()
    {
        return $this->hasOne(Cart::class);
    }

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    public function wishlist()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function statistics()
    {
        return $this->hasOne(SellerStatistic::class, "seller_id");
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }
}
