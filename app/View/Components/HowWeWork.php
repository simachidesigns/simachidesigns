<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class HowWeWork extends Component
{
    public $kicker;
    public $heading;
    public $headingAccent;
    public $description;
    public $secondaryDescription;
    public $image;
    public $imageCaption;
    public $imageStatement;
    public $principles;
    public $closingLine;

    public function __construct()
    {
        // SECTION INTRODUCTION
        $this->kicker = 'HOW WE WORK';

        $this->heading = 'A thoughtful approach.';
        $this->headingAccent = 'A unified vision.';

        $this->description = 'At Simachi Design & Build, we believe exceptional spaces come from bringing creative thinking and practical expertise together. Our approach is built around understanding each client, respecting the design intent and maintaining a clear focus on the finished space.';

        $this->secondaryDescription = 'By keeping design, technical knowledge and project coordination connected, we create a more considered and collaborative experience for our clients, with attention given to both the bigger vision and the smallest details.';


        // MAIN ARCHITECTURAL IMAGE
        $this->image = 'images/how-we-work.jpg';

        $this->imageCaption = 'A considered approach to every space';

        $this->imageStatement = 'Design with intention.';


        // CORE WORKING PRINCIPLES
        $this->principles = [
            [
                'number' => '01',
                'title' => 'Collaborative by nature',
                'text' => 'We value open communication and close collaboration, keeping client expectations and project objectives at the centre of our work.',
            ],
            [
                'number' => '02',
                'title' => 'Thoughtful in every detail',
                'text' => 'We consider the design, materials, functionality and finer details together to create spaces that look and work beautifully.',
            ],
            [
                'number' => '03',
                'title' => 'Committed to the vision',
                'text' => 'We stay focused on the original design intent, maintaining consistency, quality and accountability throughout our work.',
            ],
        ];


        // CLOSING STATEMENT
        $this->closingLine = 'One team. A shared commitment to excellence.';
    }

    public function render(): View|Closure|string
    {
        return view('components.how-we-work');
    }
}
