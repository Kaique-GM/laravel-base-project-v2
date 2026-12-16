<?php

namespace App\Livewire;

use App\Models\Privacy;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app', [
    'title' => 'Política de Privacidade',
    'description' => 'Conheça nossa Política de Privacidade e saiba como seus dados pessoais são tratados.',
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
