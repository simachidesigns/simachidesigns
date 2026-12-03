<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class OurProcess extends Component
{
    public $kicker;
    public $heading;
    public $headingAccent;
    public $description;
    public $stages;
    public $closingDescription;
    public $processTags;

    public function __construct()
    {
        // SECTION INTRODUCTION
        $this->kicker = 'OUR PROJECT PROCESS';

        $this->heading = 'A clear vision.';
        $this->headingAccent = 'A considered journey.';

        $this->description = 'Every project follows a structured approach that connects creative thinking with technical expertise and careful execution. From the first brief to the completed space, each stage moves the project forward with purpose.';


        // FOUR PROJECT STAGES
        $this->stages = [

            [
                'number' => '01',
                'label' => 'UNDERSTAND',
                'title' => 'Discover',
                'subtitle' => 'Understanding the brief',
                'image' => 'images/process-1.png',
                'image_alt' => 'Architectural project planning and client consultation',
                'text' => 'We begin by understanding your brand, objectives, space, requirements and expectations. This creates the foundation for a well-defined project.',
                'details' => [
                    'Client brief and requirements',
                    'Site understanding and assessment',
                    'Project objectives and scope',
                ],
            ],

            [
                'number' => '02',
                'label' => 'ENVISION',
                'title' => 'Design',
                'subtitle' => 'Developing the vision',
                'image' => 'images/process-2.2.jpg',
                'image_alt' => 'Interior architecture design and material selection',
                'text' => 'Ideas take shape through creative concepts, spatial planning and technical detailing, bringing design intent and practical requirements together.',
                'details' => [
                    'Concept and space planning',
                    'Material and finish selection',
                    'Design and technical development',
                ],
            ],

            [
                'number' => '03',
                'label' => 'CREATE',
                'title' => 'Build',
                'subtitle' => 'Turning plans into reality',
                'image' => 'images/process-3.jpg',
                'image_alt' => 'Commercial interior fit-out and construction',
                'text' => 'The approved vision moves into execution through coordinated procurement, manufacturing, site activities and installation.',
                'details' => [
                    'Procurement and sourcing',
                    'Manufacturing and millwork',
                    'Site execution and coordination',
                ],
            ],

            [
                'number' => '04',
                'label' => 'COMPLETE',
                'title' => 'Handover',
                'subtitle' => 'The finished space',
                'image' => 'images/process-4.1.jpg',
                'image_alt' => 'Completed luxury commercial interior project',
                'text' => 'We bring the project towards completion through finishing checks, snag resolution and coordination of the final handover.',
                'details' => [
                    'Finishing and quality checks',
                    'Snagging and final detailing',
                    'Project handover',
                ],
            ],

        ];


        // CLOSING MESSAGE
        $this->closingDescription = 'Our connected approach helps maintain alignment between design intent, technical requirements and on-site execution. Each stage builds on the previous one, keeping the overall project vision at the centre.';


        // PROCESS KEYWORDS
        $this->processTags = [
            'Design coordination',
            'Technical planning',
            'Quality focus',
            'Project accountability',
        ];
    }

    public function render(): View|Closure|string
    {
        return view('components.our-process');
    }
}
