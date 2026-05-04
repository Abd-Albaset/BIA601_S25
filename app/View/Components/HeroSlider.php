<?php

namespace App\View\Components;

use App\Models\Slide;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\Support\Facades\File;

class HeroSlider extends Component
{
    /**
     * Create a new component instance.
     */
    //public $sliderImages;
    public $slides;
    public function __construct()
    {

//        // صور احتياطية إذا كان المجلد فارغاً
//        if (empty($this->sliderImages)) {
//            $this->sliderImages = [
//                'https://placehold.co/1920x600/1e3a8a/ffffff?text=Wissam+Slider+1',
//                'https://placehold.co/1920x600/a855f7/ffffff?text=Wissam+Slider+2'
//            ];

        $this->slides = Slide::all();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.hero-slider');
    }
}
