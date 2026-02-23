{{-- resources/views/locataire/rental-requests/index.blade.php --}}
@extends('layouts.locataire')

@section('title', 'Mes Demandes')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Mes Demandes de Location</h1>
            <p class="text-gray-600">Suivez l'état de vos demandes</p>
        </div>
        <a href="{{ route('locataire.available-properties') }}" 
           class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
            <i class="fas fa-plus mr-2"></i>
            Nouvelle demande
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bien</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bailleur</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($requests as $request)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-building text-indigo-600"></i>
                            </div>
                            <div class="ml-3">
                                <p class="font-medium text-gray-800">{{ $request->property->name }}</p>
                                <p class="text-sm text-gray-500">{{ $request->property->city }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <p class="text-gray-800">{{ $request->property->owner->name }}</p>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                        {{ $request->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full
                            @if($request->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($request->status === 'approved') bg-green-100 text-green-800
                            @elseif($request->status === 'rejected') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800 @endif">
                            @if($request->status === 'pending') En attente
                            @elseif($request->status === 'approved') Approuvée
                            @elseif($request->status === 'rejected') Rejetée
                            @else Annulée @endif
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        @if($request->status === 'pending')
                        <form action="{{ route('locataire.rental-requests.cancel', $request) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-red-600 hover:text-red-800"
                                    onclick="return confirm('Êtes-vous sûr de vouloir annuler cette demande ?')">
                                <i class="fas fa-times"></i> Annuler
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @if($request->response_message)
                <tr class="bg-gray-50">
                    <td colspan="5" class="px-6 py-3">
                        <p class="text-sm text-gray-600">
                            <strong>Réponse du bailleur:</strong> {{ $request->response_message }}
                        </p>
                    </td>
                </tr>
                @endif
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-4xl mb-4"></i>
                        <p>Aucune demande de location</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $requests->links() }}
</div>
@endsection