<?php

namespace App\Livewire;

use App\Models\Privacy;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app', [
    'title' => 'Política de Privacidade | Azumy Sushi Bar',
    'description' => 'Confira a Política de Privacidade do Azumy Sushi Bar e saiba como seus dados são tratados.',
])]
class Policy extends Component
{
    public $policy;

    public function mount()
    {
        $this->policy = Privacy::first();
    }

    public function render()
    {
        return view('livewire.policy');
    }
}
