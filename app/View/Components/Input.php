<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Input extends Component
{
   
    public string $type;
    public string $label;
    public string $name;
    public string $placeholder;
    public function __construct($type = 'text',$label='Name',$name="name",$placeholder="")
    {
        $this->type = $type;
        $this->label=$label;
        $this->name=$name;
        $this->placeholder=$placeholder;
    }

    public function render()
    {
        return view('components.input');
    }
}

?>