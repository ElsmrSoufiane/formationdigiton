<?php

namespace App\Services;

use App\Models\Action;
use Illuminate\Support\Facades\Auth;

class ActionLogService
{
    public function log($description)
    {
        if (Auth::guard('admin')->check()) {
            Action::create([
                'description' => $description,
                'user_id' => Auth::guard('admin')->id(),
            ]);
        }
    }

    public function logEleveCreated($eleve)
    {
        $this->log("Ajout eleve: {$eleve->nom}");
    }

    public function logEleveUpdated($eleve)
    {
        $this->log("Modification eleve: {$eleve->nom}");
    }

    public function logEleveDeleted($eleve)
    {
        $this->log("Suppression eleve: {$eleve->nom}");
    }

    public function logAbsenceCreated($eleve, $absence)
    {
        $this->log("Ajout absence pour {$eleve->nom} - {$absence->duree}h");
    }

    public function logNotificationSent($eleve)
    {
        $this->log("Notification email envoyee a: {$eleve->nom}");
    }
}