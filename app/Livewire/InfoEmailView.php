<?php

namespace App\Livewire;

use Livewire\Component;

class InfoEmailView extends Component
{
    public $name, $qr_code;

    public function mount(){
        $this->name = "Jankovics Pista";
        $this->qr_code = "Test123";
    }

    public function render()
    {
        return view('emails.test');
    }
}
