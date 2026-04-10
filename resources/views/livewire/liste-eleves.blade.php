<div>
    <h2 class="text-xl font-bold text-gray-800 mb-4">Liste des eleves</h2>
    
    <div class="mb-4">
        <input type="text" wire:model.live="search" placeholder="Rechercher par nom..." 
            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>
    
    @if($eleves->isEmpty())
        <p class="text-gray-500">Aucun eleve trouve.</p>
    @else
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Image</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Age</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Note</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Absences</th>
                    @if($isAdmin)
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($eleves as $eleve)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($eleve->image)
                                <img src="{{ asset('storage/' . $eleve->image) }}" class="h-10 w-10 object-cover rounded-full">
                            @else
                                <div class="h-10 w-10 bg-gray-300 rounded-full flex items-center justify-center text-gray-500">?</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $eleve->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $eleve->nom }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $eleve->age }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $eleve->note }}</td>
                        @if($isAdmin)
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <div class="flex flex-wrap gap-1">
                                <a href="/absences/{{ $eleve->id }}" wire:navigate class="inline-block px-3 py-1 bg-yellow-500 text-white rounded-md hover:bg-yellow-600 text-xs">Absences</a>
                                <a href="/modifier/{{ $eleve->id }}" wire:navigate class="inline-block px-3 py-1 bg-blue-500 text-white rounded-md hover:bg-blue-600 text-xs">Modifier</a>
                                <a href="/supprimer/{{ $eleve->id }}" wire:navigate class="inline-block px-3 py-1 bg-red-500 text-white rounded-md hover:bg-red-600 text-xs">Supprimer</a>
                            </div>
                        </td>
                        @else
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <a href="/absences/{{ $eleve->id }}" wire:navigate class="inline-block px-3 py-1 bg-yellow-500 text-white rounded-md hover:bg-yellow-600 text-xs">Absences</a>
                        </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>