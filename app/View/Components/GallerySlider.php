<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class GallerySlider extends Component
{
    /**
     * Create a new component instance.
     */
    public $images;

    public function __construct($product)
    {
//        $this->product =  $product; //Product::findOrFail($product);
//        $this->images = $product->images;
//        dd($this->images);

        $thumbnailSlide = (object) [
            'path' => $product->thumbnail,
        ];

        // 2. دمج صورة Thumbnail في بداية مجموعة صور المنتج (الـ Collection)
        // إذا كان $product->images موجوداً كـ Collection، نستخدم prepend مباشرة.
        // وإلا، نحولها إلى Collection أولاً.
        $this->images = $product->images;

    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.gallery-slider');
    }
}
