<?php

namespace App\View\Components;

use Illuminate\View\Component;

class NavLink extends Component
{
    public string $href;
    public bool $active;

    public function __construct(string $href, bool $active = false)
    {
        $this->href = $href;
        $this->active = $active;
    }

    public function render()
    {
        return view('components.nav-link');
    }
}
