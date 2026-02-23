@extends('layouts.app')

@section('title', 'Mes locations')

@section('content')
<div class="max-w-7xl mx-auto p-6 space-y-6">

    {{-- En-tête --}}
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">Mes locations</h1>

        <a href="{{ route('bailleur.rentals.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            + Nouvelle location
        </a>
    </div>

    {{-- Table --}}
    <div class="bg-white shadow rounded-xl overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-100 text-gray-600">
                <tr>
                    <th class="px-4 py-3 text-left">Bien</th>
                    <th class="px-4 py-3">Locataire</th>
                    <th class="px-4 py-3">Début</th>
                    <th class="px-4 py-3">Fin</th>
                    <th class="px-4 py-3">Loyer</th>
                    <th class="px-4 py-3">Statut</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">

                @forelse($rentals as $rental)
                    <tr class="hover:bg-gray-50">

                        <td class="px-4 py-3 font-medium">
                            {{ $rental->property->name ?? 'Bien supprimé' }}
                        </td>

                        <td class="px-4 py-3">
                            @if($rental->tenant)
                                {{ $rental->tenant->first_name ?? 'Prénom inconnu' }}
                                {{ $rental->tenant->last_name ?? '' }}
                            @else
                                <span class="text-gray-400">Locataire supprimé</span>
                            @endif
                        </td>

                        <td class="px-4 py-3">
                            @if($rental->start_date)
                                {{ \Carbon\Carbon::parse($rental->start_date)->format('d/m/Y') }}
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>

                        <td class="px-4 py-3">
                            @if($rental->end_date)
                                {{ \Carbon\Carbon::parse($rental->end_date)->format('d/m/Y') }}
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>

                        <td class="px-4 py-3 font-medium">
                            @if($rental->rent_amount)
                                {{ number_format($rental->rent_amount, 2) }} $
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>

                        <td class="px-4 py-3">
                            <span class="px-3 py-1 rounded-full text-xs font-medium
                                @if($rental->end_date && \Carbon\Carbon::parse($rental->end_date)->isPast())
                                    bg-gray-100 text-gray-700
                                @elseif(!$rental->end_date || \Carbon\Carbon::parse($rental->end_date)->isFuture())
                                    bg-green-100 text-green-700
                                @else
                                    bg-yellow-100 text-yellow-700
                                @endif">
                                @if($rental->end_date && \Carbon\Carbon::parse($rental->end_date)->isPast())
                                    Terminée
                                @elseif(!$rental->end_date || \Carbon\Carbon::parse($rental->end_date)->isFuture())
                                    Active
                                @else
                                    En cours
                                @endif
                            </span>
                        </td>

                        <td class="px-4 py-3 space-x-2">
                            <a href="{{ route('bailleur.rentals.show', $rental) }}"
                               class="text-blue-600 hover:underline text-sm">
                                Voir
                            </a>

                            {{-- <a href="{{ route('bailleur.rentals.edit', $rental) }}"
                               class="text-yellow-600 hover:underline text-sm">
                                Modifier
                            </a> --}}

                            {{-- <form action="{{ route('bailleur.rentals.destroy', $rental) }}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Supprimer cette location ?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="text-red-600 hover:underline text-sm">
                                    Supprimer
                                </button>
                            </form> --}}
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-gray-400 py-6">
                            Aucune location trouvée
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div>
        {{ $rentals->links() }}
    </div>

</div>
@endsection