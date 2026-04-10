<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Eleve;
use Illuminate\Support\Facades\Auth;

class ListeEleves extends Component
{
    public $search = '';
    public $isAdmin = false;

    public function mount()
    {
        $this->isAdmin = Auth::guard('admin')->check();
    }

    public function render()
    {
        $eleves = Eleve::query()
            ->when($this->search, function($query) {
                $query->where('nom', 'like', '%' . $this->search . '%');
            })
            ->get();

        return view('livewire.liste-eleves', ['eleves' => $eleves, 'isAdmin' => $this->isAdmin]);
    }
}