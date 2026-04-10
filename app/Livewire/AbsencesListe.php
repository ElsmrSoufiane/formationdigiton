<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Eleve;
use App\Models\Absence;

class AbsencesListe extends Component
{
    public $eleveId;
    public $eleve;
    public $absences;

    public function mount($eleveId)
    {
        $this->eleveId = $eleveId;
        $this->eleve = Eleve::find($eleveId);
        $this->absences = Absence::where('eleve_id', $eleveId)->orderBy('date', 'desc')->get();
    }

    public function render()
    {
        return view('livewire.absences-liste');
    }
}