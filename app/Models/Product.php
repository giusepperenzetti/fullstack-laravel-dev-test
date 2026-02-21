<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'title',
        'price',
        'currency',
        'category',
        'description',
    ];

    public function images(): HasMany
    {
        return $this->hasMany(Image::class);
    }
}