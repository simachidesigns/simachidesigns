<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SelectedWork extends Component
{
    public $featuredProjects;

    public function __construct()
    {
        // Featured Projects Data
        $this->featuredProjects = [
            ['image' => asset('images/slider/Jewellery.png'), 'title' => 'Jewellery Showroom'],
            ['image' => asset('images/slider/QSR.png'), 'title' => 'Restaurant Interior'],
            ['image' => asset('images/slider/modern apparel.png'), 'title' => 'Apparel Store'],
            ['image' => asset('images/slider/Hospitality.png'), 'title' => 'Apparel Store'],
            ['image' => asset('images/slider/about-section.png'), 'title' => 'Apparel Store'],
        ];
    }

    public function render(): View|Closure|string
    {
        return view('components.selected-work');
    }
}
