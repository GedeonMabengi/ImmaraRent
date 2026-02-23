@extends('layouts.app')

@section('title', 'Mes locataires')

@section('content')
<div class="max-w-7xl mx-auto px-3 sm:px-4 md:px-6 py-4 md:py-6 space-y-4 md:space-y-6">

    {{-- En-tête --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Mes locataires</h1>

        <a href="{{ route('bailleur.tenants.create') }}"
           class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-center transition-colors duration-200">
            + Nouveau locataire
        </a>
    </div>

    {{-- Recherche --}}
    <form method="GET" class="bg-white shadow rounded-xl p-4 md:p-6 space-y-4 md:space-y-0 md:flex md:flex-wrap md:gap-4 md:items-end">
        <div class="flex-1">
            <label class="block text-sm text-gray-600 mb-1">Recherche</label>
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Nom, email, téléphone..."
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
        </div>

        <button type="submit"
                class="w-full md:w-auto bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-lg transition-colors duration-200">
            Rechercher
        </button>
    </form>

    {{-- Table --}}
    <div class="bg-white shadow rounded-xl overflow-hidden">
        {{-- Version desktop (table) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium">Nom</th>
                        <th class="px-4 py-3 text-left font-medium">Téléphone</th>
                        <th class="px-4 py-3 text-left font-medium">Email</th>
                        <th class="px-4 py-3 text-left font-medium">Locations actives</th>
                        <th class="px-4 py-3 text-left font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($tenants as $tenant)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-4 py-3 font-medium text-gray-900">
                                {{ $tenant->first_name }} {{ $tenant->last_name }}
                            </td>
                            <td class="px-4 py-3 text-gray-700">
                                @if($tenant->phone)
                                    <a href="tel:{{ $tenant->phone }}" class="hover:text-blue-600 hover:underline">
                                        {{ $tenant->phone }}
                                    </a>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-700">
                                @if($tenant->email)
                                    <a href="mailto:{{ $tenant->email }}" class="hover:text-blue-600 hover:underline">
                                        {{ $tenant->email }}
                                    </a>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-700 text-sm font-medium">
                                    {{ $tenant->activeRentals->count() }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center space-x-3">
                                    <a href="{{ route('bailleur.tenants.show', $tenant) }}"
                                       class="text-blue-600 hover:text-blue-800 hover:underline text-sm">
                                        Voir
                                    </a>
                                    <span class="text-gray-300">|</span>
                                    <a href="{{ route('bailleur.tenants.edit', $tenant) }}"
                                       class="text-yellow-600 hover:text-yellow-800 hover:underline text-sm">
                                        Modifier
                                    </a>
                                    <span class="text-gray-300">|</span>
                                    <form action="{{ route('bailleur.tenants.destroy', $tenant) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Supprimer ce locataire ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-red-600 hover:text-red-800 hover:underline text-sm">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-gray-400 py-8">
                                Aucun locataire trouvé
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Version mobile (cards) --}}
        <div class="md:hidden">
            @forelse($tenants as $tenant)
                <div class="border-b border-gray-200 last:border-b-0 p-4 hover:bg-gray-50">
                    <div class="space-y-3">
                        {{-- En-tête de la carte --}}
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="font-semibold text-gray-900">
                                    {{ $tenant->first_name }} {{ $tenant->last_name }}
                                </h3>
                                <div class="mt-1">
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-blue-100 text-blue-700 text-xs font-medium">
                                        {{ $tenant->activeRentals->count() }}
                                    </span>
                                    <span class="text-xs text-gray-500 ml-2">
                                        location{{ $tenant->activeRentals->count() > 1 ? 's' : '' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Informations --}}
                        <div class="space-y-2">
                            @if($tenant->phone)
                                <div class="flex items-center text-sm">
                                    <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    <a href="tel:{{ $tenant->phone }}" class="text-gray-700 hover:text-blue-600 hover:underline">
                                        {{ $tenant->phone }}
                                    </a>
                                </div>
                            @endif

                            @if($tenant->email)
                                <div class="flex items-center text-sm">
                                    <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <a href="mailto:{{ $tenant->email }}" class="text-gray-700 hover:text-blue-600 hover:underline truncate">
                                        {{ $tenant->email }}
                                    </a>
                                </div>
                            @endif
                        </div>

                        {{-- Actions --}}
                        <div class="pt-2 flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <a href="{{ route('bailleur.tenants.show', $tenant) }}"
                                   class="text-blue-600 hover:text-blue-800 hover:underline text-sm">
                                    Voir
                                </a>
                                <a href="{{ route('bailleur.tenants.edit', $tenant) }}"
                                   class="text-yellow-600 hover:text-yellow-800 hover:underline text-sm">
                                    Modifier
                                </a>
                            </div>
                            <form action="{{ route('bailleur.tenants.destroy', $tenant) }}"
                                  method="POST"
                                  onsubmit="return confirm('Supprimer ce locataire ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-red-600 hover:text-red-800 hover:underline text-sm">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-8">
                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <p class="text-gray-400">Aucun locataire trouvé</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Pagination --}}
    @if($tenants->hasPages())
        <div class="mt-6">
            {{ $tenants->links() }}
        </div>
    @endif

</div>
@endsection