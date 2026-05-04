<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'category_id', 'price',
        'thumbnail',
        'name_ar',
        'description_ar',
        'path',
        'tag',
        'brand_ar',
        'brand_en',
        'model_ar',
        'model_en',
        'location_ar',
        'location_en',
        'mfd',
        'status_ar',
        'status_en',
        'engine_type',
        'engine_power',
        'odometer_reading',
        'price',
        'marketing_phrase_ar',
        'marketing_phrase_en'
    ];

    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    public function thumbnail()
    {
        return $this->morphOne(Image::class, 'imageable')->where('thumbnail', true);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
