@extends('layouts.app')

@section('title', 'Mes avocats')

@section('content')
<div class="max-w-7xl mx-auto px-3 sm:px-4 md:px-6 py-4 md:py-6">

    {{-- En-tête --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4 md:mb-6">
        <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Mes avocats</h1>

        <a href="{{ route('bailleur.avocats.create') }}"
           class="w-full sm:w-auto bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-center transition-colors duration-200">
            + Associer un avocat
        </a>
    </div>

    {{-- Table --}}
    <div class="bg-white shadow rounded-xl overflow-hidden">
        {{-- Version desktop (table) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">Nom</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-left">Téléphone</th>
                        <th class="px-4 py-3 text-left">Statut</th>
                        {{-- <th class="px-4 py-3 text-left">Actions</th> --}}
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($avocats as $avocat)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium">
                                {{ $avocat->name }}
                            </td>
                            <td class="px-4 py-3">
                                {{ $avocat->email }}
                            </td>
                            <td class="px-4 py-3">
                                {{ $avocat->phone ?? '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-3 py-1 rounded-full text-xs font-medium
                                    {{ $avocat->pivot->is_active
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-gray-200 text-gray-600' }}">
                                    {{ $avocat->pivot->is_active ? 'Actif' : 'Inactif' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-gray-400 py-8">
                                Aucun avocat associé
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Version mobile (cards) --}}
        <div class="md:hidden">
            @forelse($avocats as $avocat)
                <div class="border-b border-gray-200 p-4 hover:bg-gray-50">
                    <div class="space-y-3">
                        {{-- Nom et statut --}}
                        <div class="flex justify-between items-start">
                            <h3 class="font-semibold text-gray-900">{{ $avocat->name }}</h3>
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $avocat->pivot->is_active
                                    ? 'bg-green-100 text-green-700'
                                    : 'bg-gray-200 text-gray-600' }}">
                                {{ $avocat->pivot->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </div>
                        
                        {{-- Email --}}
                        <div>
                            <div class="text-xs text-gray-500 mb-1">Email</div>
                            <div class="text-sm text-gray-700">{{ $avocat->email }}</div>
                        </div>
                        
                        {{-- Téléphone --}}
                        <div>
                            <div class="text-xs text-gray-500 mb-1">Téléphone</div>
                            <div class="text-sm text-gray-700">{{ $avocat->phone ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-8">
                    <p class="text-gray-400">Aucun avocat associé</p>
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection