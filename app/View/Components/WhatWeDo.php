<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class WhatWeDo extends Component
{
    public $stats;
    public $services;
    public $image;

    public function __construct()
    {
        // Define the image for the editorial layout
        $this->image = asset('images/about-section-2.png'); 

        $this->stats = [
            ['value' => '13', 'label' => 'Indian cities'],
            ['value' => '47.7K', 'label' => 'Sqft delivered'],
            ['value' => '$3.4M+', 'label' => 'Project value'],
        ];

        $this->services = [
            [
                'number' => '01',
                'title' => 'Design-led fit-out',
                'text' => 'Concept, space planning, 3D visuals and detailed drawings shaped around your brand and how the space will be used.'
            ],
            [
                'number' => '02',
                'title' => 'Project and commercial management',
                'text' => 'BOQ, a fixed-price agreement, procurement and one point of contact who manages cost, programme and approvals.'
            ],
            [
                'number' => '03',
                'title' => 'Project execution',
                'text' => 'Site works, millwork and fixtures, flooring and furniture, delivered through the Simachi group and vetted specialist partners.'
            ],
            [
                'number' => '04',
                'title' => 'Committed scope and price',
                'text' => 'A clear scope and agreed price before work starts, with stage-wise quality checks and snag tracking through to handover.'
            ],
        ];
    }

    public function render(): View|Closure|string
    {
        return view('components.what-we-do'); // Updated view name
    }
}