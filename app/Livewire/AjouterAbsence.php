<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Eleve;
use App\Models\Absence;
use App\Mail\AbsenceNotification;
use App\Services\TelegramService;
use App\Services\ActionLogService;
use Illuminate\Support\Facades\Mail;

class AjouterAbsence extends Component
{
    public $eleveId;
    public $eleve;
    public $date = '';
    public $duree = '';
    public $sendEmail = false;
    public $sendTelegram = true;
    protected $actionLog;

    public function boot()
    {
        $this->actionLog = new ActionLogService();
    }

    public function mount($eleveId)
    {
        $this->eleveId = $eleveId;
        $this->eleve = Eleve::find($eleveId);
    }

    public function save()
    {
        $this->validate([
            'date' => 'required|date',
            'duree' => 'required|integer|min:1',
        ]);

        $absence = Absence::create([
            'eleve_id' => $this->eleveId,
            'date' => $this->date,
            'duree' => $this->duree,
        ]);

        $this->actionLog->logAbsenceCreated($this->eleve, $absence);

        if ($this->sendEmail && $this->eleve->email) {
            Mail::to($this->eleve->email)->send(new AbsenceNotification($this->eleve, $absence));
            $this->actionLog->logNotificationSent($this->eleve);
        }

        if ($this->sendTelegram) {
            $telegram = new TelegramService();
            $telegram->sendAbsenceNotification($this->eleve, $absence);
        }

        session()->flash('message', 'Absence ajoutee avec succes!');
        return $this->redirect('/absences/' . $this->eleveId, navigate: true);
    }

    public function render()
    {
        return view('livewire.ajouter-absence');
    }
}