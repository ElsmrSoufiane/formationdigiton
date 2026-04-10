<div>
    <h2 class="text-xl font-bold text-gray-800 mb-4">Journal des actions</h2>
    
    @if($actions->isEmpty())
        <p class="text-gray-500">Aucune action enregistree.</p>
    @else
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Utilisateur</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($actions as $action)
                    <tr>
                        <td class="px-4 py-3 text-sm text-gray-900">
                            {{ \Carbon\Carbon::parse($action->created_at)->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900">
                            {{ $action->user->name ?? 'Inconnu' }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700">
                            {{ $action->description }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>