<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SliderImage extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'image_path',
        'title',
        'description',
        'order',
        'active'
    ];
    
    /**
     * Scope a query to only include active slider images.
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }
    
    /**
     * Get all active slider images ordered by the order field.
     */
    public static function getActiveSlides()
    {
        return self::active()->orderBy('order')->get();
    }
}
