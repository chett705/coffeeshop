<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'image',
        'category_id',
    ];

    /**
     * Relationship with Category
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Optional: បើចង់បង្ហាញ category_name ដោយស្វ័យប្រវត្តិក្នុង JSON
     */
    protected $appends = ['category_name'];

    public function getCategoryNameAttribute()
    {
        return $this->category?->name;
    }
}