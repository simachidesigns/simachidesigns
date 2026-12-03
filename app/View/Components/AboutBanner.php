<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AboutBanner extends Component
{
    public $kicker;
    public $title;
    public $description;
    public $image;
    public $imageAlt;
    public $images;

    public function __construct(
        $kicker = '',
        $title = '',
        $description = '',
        $image = 'images/about/about-banner.jpg',
        $imageAlt = 'Simachi Design and Build projects',
        $images = []
    ) {
        $this->kicker = $kicker;
        $this->title = $title;
        $this->description = $description;
        $this->image = $image;
        $this->imageAlt = $imageAlt;
        $this->images = $images;
    }

    public function render(): View|Closure|string
    {
        return view('components.about-banner');
    }
}
