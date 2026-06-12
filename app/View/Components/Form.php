<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Form extends Component
{
    public string $method;
    public string $value;
    public string $action;
    public function __construct($method = 'POST',$value='Submit',$action='#')
    {
        $this->method = $method;
        $this->value = $value;
        $this->action = $action;
    }

    public function render()
    {
        return view('components.form');
    }
}

?>