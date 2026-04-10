<div>
    <h3 class="text-lg font-bold text-gray-800 mb-4">Notifier {{ $eleve->nom }} par email</h3>
    
    @if ($emailSent)
        <div class="p-4 bg-green-100 text-green-700 rounded-md mb-4">
            Email de notification envoye avec succes!
        </div>
    @elseif(!$eleve->email)
        <div class="p-4 bg-red-100 text-red-700 rounded-md mb-4">
            Aucun email enregistre pour cet eleve. Veuillez d'abord ajouter un email.
        </div>
    @else
        <div class="p-4 bg-gray-100 rounded-md mb-4">
            <p><strong>Email:</strong> {{ $eleve->email }}</p>
            <p><strong>Total absences:</strong> {{ $totalAbsences }} heures</p>
        </div>
        
        <button wire:click="sendNotification" 
            class="w-full bg-purple-500 text-white py-2 px-4 rounded-md hover:bg-purple-600 transition">
            Envoyer notification par email
        </button>
    @endif
    
    <a href="/absences/{{ $eleve->id }}" wire:navigate class="block text-center w-full mt-4 bg-gray-500 text-white py-2 px-4 rounded-md hover:bg-gray-600 transition">
        Retour
    </a>
</div>