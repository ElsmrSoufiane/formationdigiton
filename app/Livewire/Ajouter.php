<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Eleve;
use App\Services\ActionLogService;

class Ajouter extends Component
{
    use WithFileUploads;

    public $nom = '';
    public $age = '';
    public $note = '';
    public $image;
    public $email = '';

    protected $actionLog;

    public function boot()
    {
        $this->actionLog = new ActionLogService();
    }

    public function save()
    {
        $this->validate([
            'nom' => 'required|string|max:255',
            'age' => 'required|integer|min:1',
            'note' => 'required|numeric|min:0|max:20',
            'image' => 'nullable|image|max:1024',
            'email' => 'nullable|email',
        ]);

        $imagePath = null;
        if ($this->image) {
            $imagePath = $this->image->store('images', 'public');
        }

        $eleve = Eleve::create([
            'nom' => $this->nom,
            'age' => $this->age,
            'note' => $this->note,
            'image' => $imagePath,
            'email' => $this->email,
        ]);

        $this->actionLog->logEleveCreated($eleve);

        $this->reset(['nom', 'age', 'note', 'image', 'email']);
        session()->flash('message', 'Eleve ajoute avec succes!');
        return $this->redirect('/', navigate: true);
    }

    public function render()
    {
        return view('livewire.ajouter');
    }
}