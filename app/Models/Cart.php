<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;use HasFactory;

    protected $fillable = ['user_id', 'product_id', 'quantity'];

    public function user()
{
    return $this->belongsTo(User::class); // one to one relationship
}

public function product()
{
    return $this->belongsTo(Product::class); // item in cart belongs to one product
}
}

