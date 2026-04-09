<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class First extends Component
{
    public function open()
    {
        // Redirect ke route bernama 'home'
        // Gunakan navigate: true agar transisinya instan (fitur Livewire 3/4)
        return $this->redirect('/home', navigate: true);
    }
    public function render()
    {
        return view('livewire.first');
    }
}
