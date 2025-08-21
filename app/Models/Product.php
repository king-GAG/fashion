<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'category',
        'sub_category',
        'category_id',
        'subcategory_id',
        'price',
        'description',
        'image',
        'featured',
        'stock',
        'tags'
    ];

    protected $casts = [
        'tags' => 'array',
        'featured' => 'boolean',
        'price' => 'decimal:2'
    ];

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function getMainImageAttribute()
    {
        // Return primary image if exists, otherwise return the first image, or fallback to single image field
        $primaryImage = $this->primaryImage;
        if ($primaryImage) {
            return $primaryImage->image_path;
        }
        
        $firstImage = $this->images()->first();
        if ($firstImage) {
            return $firstImage->image_path;
        }
        
        return $this->image; // Fallback to old single image field
    }
}
