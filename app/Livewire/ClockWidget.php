<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Carbon\Carbon;

class ClockWidget extends Component
{
    public $time;

    public function mount()
    {
        $this->updateTime();
    }

    public function updateTime()
    {
        $this->time = Carbon::now()->format('H:i:s');
    }

    public function render()
    {
        return view('livewire.clock-widget');
    }
}

