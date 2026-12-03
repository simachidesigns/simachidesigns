<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class FaqSection extends Component
{
    public array $faqs;

    public function __construct()
    {
        $this->faqs = [
            [
                'question' => 'What types of projects does Simachi Design & Build undertake?',
                'answer' => 'We work across a range of interior design and build projects, bringing together creative design, technical planning and execution to create considered spaces tailored to each client\'s needs.',
            ],
            [
                'question' => 'Can you manage both design and execution?',
                'answer' => 'Yes. Our integrated approach connects design development with project execution, helping maintain consistency between the original vision, technical requirements and finished space.',
            ],
            [
                'question' => 'How does the project process begin?',
                'answer' => 'Every project begins with a conversation. We take time to understand your objectives, requirements, space, scope and expectations before moving into planning and design.',
            ],
            [
                'question' => 'Can the design be customised to our requirements?',
                'answer' => 'Absolutely. Every space has its own purpose and character. We develop design solutions around your functional needs, aesthetic preferences, site conditions and project objectives.',
            ],
            [
                'question' => 'Do you assist with material and finish selection?',
                'answer' => 'Yes. Material, finish and detail selection are important parts of the design process. We consider appearance, functionality, durability and how each element contributes to the overall space.',
            ],
            [
                'question' => 'How long does a design and build project take?',
                'answer' => 'Project timelines depend on the size, complexity, design requirements, material selections and site conditions. We establish a realistic project programme after understanding the scope.',
            ],
            [
                'question' => 'Can we discuss a project that is still at the concept stage?',
                'answer' => 'Of course. Whether you have a developed brief, an early concept or simply an idea for a space, we welcome the opportunity to understand your vision and explore the possibilities.',
            ],
        ];
    }

    public function render(): View
    {
        return view('components.faq-section');
    }
}