<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Banners extends Component
{
    /**
     * Create a new component instance.
     */
    public $ctmessage='';
    public $bgimg='';

    public function __construct($ctmessage,$bgimg)
    {
     $this->ctmessage=$ctmessage;
     $this->bgimg=$bgimg;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.banners');
    }
}
