<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class StatsBand extends Component
{
    public $stats;

    public function __construct()
    {
        // Hardcoded for now - replace with DB logic later when ready
        $this->stats = [
            ['value' => '13', 'label' => 'Indian Cities'],
            ['value' => '47.7K', 'label' => 'Sqft Delivered'],
            ['value' => '$3.4M+', 'label' => 'Project Value'],
        ];
    }

    public function render(): View|Closure|string
    {
        return view('components.stats-band');
    }
}