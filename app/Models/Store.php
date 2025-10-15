<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{



    use HasFactory;
    protected $fillable = ['name', 'location', 'is_open','description','category_id',
    'image_path',
    'is_open',];



    public function products()
{
    return $this->hasMany(Product::class);
}


public function category()
{
    return $this->belongsTo(Category::class);
}
}
