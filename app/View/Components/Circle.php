<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Circle extends Component
{
    public string $width;
    public string $height;
    public string $color;

    public function __construct($width = '100',$height = '100',$color='red')
    {
        $this->width = $width;
        $this->height = $height;
        $this->color = $color;
    }

    public function render()
    {
        return view('components.circle');
    }
}

?>