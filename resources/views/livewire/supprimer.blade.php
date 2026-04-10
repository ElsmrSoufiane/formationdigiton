<div>
    <p class="text-gray-700 mb-4">Voulez-vous vraiment supprimer cet eleve?</p>
    
    <div class="flex space-x-4">
        <button wire:click="delete" 
            class="flex-1 bg-red-500 text-white py-2 px-4 rounded-md hover:bg-red-600 transition">
            Supprimer
        </button>
        
        <button wire:click="cancel" 
            class="flex-1 bg-gray-500 text-white py-2 px-4 rounded-md hover:bg-gray-600 transition">
            Annuler
        </button>
    </div>
</div>