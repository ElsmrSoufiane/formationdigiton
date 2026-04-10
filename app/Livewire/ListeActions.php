<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Action;

class ListeActions extends Component
{
    public $actions;

    public function mount()
    {
        $this->actions = Action::with('user')->orderBy('created_at', 'desc')->get();
    }

    public function render()
    {
        return view('livewire.liste-actions');
    }
}