<div>
    <h3 class="text-lg font-bold text-gray-800 mb-4">Absences de {{ $eleve->nom }}</h3>
    
    @if($absences->isEmpty())
        <p class="text-gray-500">Aucune absence enregistree.</p>
    @else
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Duree (heures)</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($absences as $absence)
                    <tr>
                        <td class="px-4 py-2 text-sm text-gray-900">{{ \Carbon\Carbon::parse($absence->date)->format('d/m/Y') }}</td>
                        <td class="px-4 py-2 text-sm text-gray-900">{{ $absence->duree }}h</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="mt-4 p-3 bg-gray-100 rounded-md">
            <span class="font-medium text-gray-700">Total:</span>
            <span class="text-gray-900">{{ $absences->sum('duree') }} heures</span>
        </div>
    @endif
</div>