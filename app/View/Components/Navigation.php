<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Facades\Request;

class Navigation extends Component
{
    public $currentRoute;
    public $isActive;

    public function __construct()
    {
        $this->currentRoute = Request::route() ? Request::route()->getName() : null;
        $this->isActive = fn($name) => str_contains($this->currentRoute, $name);
    }

    public function render()
    {
        return view('components.navigation');
    }
}
