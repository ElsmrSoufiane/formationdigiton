<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Eleve;
use App\Services\ActionLogService;
use Illuminate\Support\Facades\Storage;

class Modifier extends Component
{
    use WithFileUploads;

    public $eleveId;
    public $nom = '';
    public $age = '';
    public $note = '';
    public $email = '';
    public $image;
    public $currentImage;
    protected $actionLog;

    public function boot()
    {
        $this->actionLog = new ActionLogService();
    }

    public function mount($eleveId)
    {
        $this->eleveId = $eleveId;
        $eleve = Eleve::find($eleveId);
        $this->nom = $eleve->nom;
        $this->age = $eleve->age;
        $this->note = $eleve->note;
        $this->email = $eleve->email;
        $this->currentImage = $eleve->image;
    }

    public function update()
    {
        $this->validate([
            'nom' => 'required|string|max:255',
            'age' => 'required|integer|min:1',
            'note' => 'required|numeric|min:0|max:20',
            'image' => 'nullable|image|max:1024',
            'email' => 'nullable|email',
        ]);

        $eleve = Eleve::find($this->eleveId);
        
        if ($this->image) {
            if ($eleve->image) {
                Storage::disk('public')->delete($eleve->image);
            }
            $imagePath = $this->image->store('images', 'public');
            $eleve->image = $imagePath;
        }

        $eleve->nom = $this->nom;
        $eleve->age = $this->age;
        $eleve->note = $this->note;
        $eleve->email = $this->email;
        $eleve->save();

        $this->actionLog->logEleveUpdated($eleve);

        session()->flash('message', 'Eleve modifie avec succes!');
        return $this->redirect('/', navigate: true);
    }

    public function render()
    {
        return view('livewire.modifier');
    }
}