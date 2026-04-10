<div>
    <form wire:submit.prevent="update" class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nom:</label>
            <input type="text" wire:model="nom" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('nom') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Age:</label>
            <input type="number" wire:model="age" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('age') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Note (0-20):</label>
            <input type="number" step="0.01" wire:model="note" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('note') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email (optionnel):</label>
            <input type="email" wire:model="email" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Image (optionnel):</label>
            <input type="file" wire:model="image" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            @if ($image)
                <img src="{{ $image->temporaryUrl() }}" class="mt-2 h-20 w-20 object-cover rounded-md">
            @elseif ($currentImage)
                <img src="{{ asset('storage/' . $currentImage) }}" class="mt-2 h-20 w-20 object-cover rounded-md">
            @endif
        </div>

        <button type="submit" 
            class="w-full bg-blue-500 text-white py-2 px-4 rounded-md hover:bg-blue-600 transition">
            Modifier
        </button>
        
        <a href="/" wire:navigate class="block text-center w-full bg-gray-500 text-white py-2 px-4 rounded-md hover:bg-gray-600 transition">
            Annuler
        </a>
    </form>
</div>