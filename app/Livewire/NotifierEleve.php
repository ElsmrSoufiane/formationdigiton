<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Eleve;
use App\Mail\AbsenceNotification;
use App\Models\Absence;
use Illuminate\Support\Facades\Mail;

class NotifierEleve extends Component
{
    public $eleveId;
    public $eleve;
    public $totalAbsences = 0;
    public $emailSent = false;

    public function mount($eleveId)
    {
        $this->eleveId = $eleveId;
        $this->eleve = Eleve::find($eleveId);
        $this->totalAbsences = Absence::where('eleve_id', $eleveId)->sum('duree');
    }

    public function sendNotification()
    {
        if (!$this->eleve->email) {
            session()->flash('error', 'Aucun email enregistre pour cet eleve!');
            return;
        }

        $latestAbsence = Absence::where('eleve_id', $this->eleveId)
            ->orderBy('date', 'desc')
            ->first();

        if ($latestAbsence) {
            Mail::to($this->eleve->email)->send(new AbsenceNotification($this->eleve, $latestAbsence));
            $this->emailSent = true;
        } else {
            session()->flash('error', 'Aucune absence a notifier!');
        }
    }

    public function render()
    {
        return view('livewire.notifier-eleve');
    }
}