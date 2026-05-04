<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Facades\Request;

class LanguageSwitcher extends Component
{
    public $locales;
    public $currentRouteName;
    public $currentParams;

    public function __construct()
    {
        $this->locales = config('app.supported_locales');

        $this->currentRouteName = Request::route() ? Request::route()->getName() : null;
        $this->currentParams = Request::route() ? Request::route()->parameters() : [];
    }

    public function render()
    {
        return view('components.language-switcher');
    }
}
