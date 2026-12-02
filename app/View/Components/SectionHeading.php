<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SectionHeading extends Component
{
    public $kicker;
    public $title;
    public $description;
    public $align;

    public function __construct(
        $kicker, 
        $title, 
        $description = null, 
        $align = 'left'
    ) {
        $this->kicker = $kicker;
        $this->title = $title;
        $this->description = $description;
        $this->align = $align; // 'left' or 'center'
    }

    public function render(): View|Closure|string
    {
        return view('components.section-heading');
    }
}