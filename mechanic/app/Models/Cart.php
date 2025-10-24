<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'product_name',
        'product_price',
        'quantity',
        'product_type',
        'added_by_mechanic_id',
        'service_id'
    ];

    protected $casts = [
        'product_price' => 'decimal:2',
        'quantity' => 'integer'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function addedByMechanic()
    {
        return $this->belongsTo(User::class, 'added_by_mechanic_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function getTotalAttribute()
    {
        return $this->product_price * $this->quantity;
    }

    public static function getCartTotal($userId)
    {
        return self::where('user_id', $userId)->sum(\DB::raw('product_price * quantity'));
    }

    public static function getCartCount($userId)
    {
        return self::where('user_id', $userId)->sum('quantity');
    }
}