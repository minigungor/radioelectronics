<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function averageRating()
    {
        return round(
            $this->reviews()->avg('rating'),
            1
        );
    }

    protected $fillable = [
        'title',
        'description',
        'price',
        'quantity',
        'image',
        'category_id'
    ];
}
