<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['store_id', 'name', 'description', 'price', 'is_available','is_favourite','quantity', 'image', 'has_discount',
    'discount_amount',];

    // initialize relationships with factories
    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function favoritedBy()
{
    return $this->belongsToMany(User::class, 'favorites');
}



public function store()
{
    return $this->belongsTo(Store::class);
}



public function orderItems()
{
    return $this->hasMany(OrderItem::class);
}
}