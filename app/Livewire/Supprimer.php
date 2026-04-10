<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Eleve;
use App\Services\ActionLogService;

class Supprimer extends Component
{
    public $eleveId;
    protected $actionLog;

    public function boot()
    {
        $this->actionLog = new ActionLogService();
    }

    public function mount($eleveId)
    {
        $this->eleveId = $eleveId;
    }

    public function delete()
    {
        $eleve = Eleve::find($this->eleveId);
        $this->actionLog->logEleveDeleted($eleve);
        $eleve->delete();
        session()->flash('message', 'Eleve supprime avec succes!');
        return $this->redirect('/', navigate: true);
    }

    public function cancel()
    {
        return $this->redirect('/', navigate: true);
    }

    public function render()
    {
        return view('livewire.supprimer');
    }
}