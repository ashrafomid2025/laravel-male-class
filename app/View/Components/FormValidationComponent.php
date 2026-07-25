<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormValidationComponent extends Component
{
    /**
     * Create a new component instance.
     */
    public $className;
    public $class2;
    public $errorText;
    public function __construct($className='', $class2='', $errorText='')
    {
        //
        $this->class2 = $class2;
        $this->errorText = $errorText;
        $this->className = $className;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form-validation-component');
    }
}
