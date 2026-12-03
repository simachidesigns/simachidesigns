<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class FeaturedIn extends Component
{
    public $pressLogos;

    public function __construct()
    {
        $this->pressLogos = [
            ['name' => 'HOTELIER INDIA', 'url' => '#'],
            ['name' => 'Retail Jeweller', 'url' => '#'],
            ['name' => 'ARCHITECT and INTERIORS INDIA', 'url' => '#'],
            ['name' => 'COMMERCIAL DESIGN', 'url' => '#'],
            ['name' => 'RETAIL & GROWTH', 'url' => '#'],
        ];
    }

    public function render(): View
    {
        return view('components.featured-in');
    }
}