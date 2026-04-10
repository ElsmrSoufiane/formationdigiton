<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TelegramService
{
    private $token;
    private $chatId;

    public function __construct()
    {
        $this->token = '8770252827:AAElfgSnXzov4hqUs2WRbX2jqQKXRQJMORw';
        $this->chatId = '-5136429355';
    }

    public function sendMessage($message)
    {
        $url = "https://api.telegram.org/bot{$this->token}/sendMessage";

        Http::withOptions([
            'verify' => false,
        ])->post($url, [
            'chat_id' => $this->chatId,
            'text' => $message,
            'parse_mode' => 'HTML',
        ]);
    }

    public function sendAbsenceNotification($eleve, $absence)
    {
        $message = "<b>🔔 Nouvelle absence</b>\n\n";
        $message .= "<b>Eleve:</b> {$eleve->nom}\n";
        $message .= "<b>Date:</b> " . \Carbon\Carbon::parse($absence->date)->format('d/m/Y') . "\n";
        $message .= "<b>Duree:</b> {$absence->duree} heure(s)\n";
        $message .= "<b>Email:</b> " . ($eleve->email ?? 'Non disponible');

        $this->sendMessage($message);
    }
}