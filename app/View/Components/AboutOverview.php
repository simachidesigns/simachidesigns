<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AboutOverview extends Component
{
    public $image;

    public function __construct()
    {
        // Ensure this path points to your actual high-res image
        $this->image = asset('images/about-section-2.png'); 
    }

    public function render(): View|Closure|string
    {
        return view('components.about-overview');
    }
}