<div>
    <h3 class="text-lg font-bold text-gray-800 mb-4">Ajouter une absence pour {{ $eleve->nom }}</h3>
    
    <form wire:submit.prevent="save" class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date:</label>
            <input type="date" wire:model="date" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Duree (heures):</label>
            <input type="number" wire:model="duree" min="1" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('duree') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        @if($eleve->email)
        <div class="flex items-center">
            <input type="checkbox" wire:model="sendEmail" id="sendEmail" class="h-4 w-4 text-blue-500 border-gray-300 rounded">
            <label for="sendEmail" class="ml-2 text-sm text-gray-700">Envoyer email de notification</label>
        </div>
        @endif

        <div class="flex items-center">
            <input type="checkbox" wire:model="sendTelegram" id="sendTelegram" class="h-4 w-4 text-blue-500 border-gray-300 rounded" checked>
            <label for="sendTelegram" class="ml-2 text-sm text-gray-700">Envoyer notification Telegram</label>
        </div>

        <button type="submit" 
            class="w-full bg-blue-500 text-white py-2 px-4 rounded-md hover:bg-blue-600 transition">
            Ajouter
        </button>
        
        <a href="/absences/{{ $eleve->id }}" wire:navigate class="block text-center w-full bg-gray-500 text-white py-2 px-4 rounded-md hover:bg-gray-600 transition">
            Annuler
        </a>
    </form>
</div>