<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ServicesGrid extends Component
{
    public $services;

    public function __construct()
    {
        // Hardcoded for now - replace with DB logic later when ready
        $this->services = [
            ['number' => '01', 'title' => 'Design-led fit-out', 'text' => 'Concepts, 3D visualisation and detailed design that turn a brand story into a space that can be built.'],
            ['number' => '02', 'title' => 'Project & commercial management', 'text' => 'BOQ, commercial closure, procurement and programme control, managed as one programme from approval to handover.'],
            ['number' => '03', 'title' => 'Project execution', 'text' => 'Siteworks, engineered millwork and fixtures, flooring through Top European Brands and High Quality OEM, and loose and custom furniture through Simachi Designs.'],
            ['number' => '04', 'title' => 'Fixed price, committed timelines', 'text' => 'Fixed-price contracts and committed programmes, backed by continuous cost research and collaborative sourcing.'],
        ];
    }

    public function render(): View|Closure|string
    {
        return view('components.services-Grid');
    }
}