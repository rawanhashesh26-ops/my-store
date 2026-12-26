<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class Product extends Model
{
    protected $fillable = ['name','image', 'price', 'quantity', 'description', 'category_id'];

    public function productCategory()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
