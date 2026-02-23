{{-- resources/views/bailleur/payments/overdue.blade.php --}}
@extends('layouts.app')

@section('title', 'Paiements en retard')

@section('content')
<div class="min-h-screen bg-gray-50/30 pb-8">
    {{-- Header avec effet d'alerte urgent --}}
    <div class="relative overflow-hidden mb-8 bg-gradient-to-r from-red-600 via-orange-500 to-red-600 rounded-b-[40px] shadow-2xl">
        {{-- Éléments décoratifs d'alerte --}}
        <div class="absolute inset-0 bg-grid-white/[0.1] bg-grid-16"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent"></div>
        
        {{-- Bandes d'urgence animées --}}
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -inset-full h-full w-1/2 z-5 block transform -skew-x-12 bg-gradient-to-r from-transparent via-white/20 to-transparent animate-shine"></div>
            @for($i = 0; $i < 15; $i++)
                <div class="absolute animate-float rounded-full bg-white/10"
                     style="width: {{ rand(4, 8) }}px; height: {{ rand(4, 8) }}px; left: {{ rand(0, 100) }}%; top: {{ rand(0, 100) }}%; animation-delay: {{ rand(0, 5) }}s; animation-duration: {{ rand(10, 20) }}s;">
                </div>
            @endfor
        </div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div class="flex items-center gap-4 animate-slide-right">
                    <div class="relative">
                        <div class="absolute inset-0 bg-white/30 rounded-2xl blur-lg animate-pulse"></div>
                        <div class="relative p-3 bg-white/20 backdrop-blur-xl rounded-2xl shadow-xl ring-1 ring-white/30">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h1 class="text-3xl lg:text-4xl font-bold text-white mb-2 flex items-center gap-3">
                            Paiements en retard
                            <span class="inline-flex items-center px-4 py-1 bg-white/20 backdrop-blur-sm rounded-full text-sm font-medium ring-1 ring-white/30">
                                <span class="w-2 h-2 bg-white rounded-full mr-2 animate-pulse"></span>
                                URGENT
                            </span>
                        </h1>
                        <p class="text-white/90 text-lg flex items-center gap-2">
                            <span>{{ $overduePayments->count() }} paiement(s) nécessitent votre attention immédiate</span>
                        </p>
                    </div>
                </div>
                
                {{-- Statistiques d'urgence --}}
                <div class="flex items-center gap-4 animate-slide-left">
                    <div class="bg-white/10 backdrop-blur-xl rounded-2xl px-6 py-3 ring-1 ring-white/30">
                        <div class="flex items-center gap-3 text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="text-xs text-white/70">Total impayés</p>
                                <p class="text-xl font-bold">{{ number_format($overduePayments->sum('amount_due'), 0, ',', ' ') }} €</p>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Bouton d'action --}}
                    <a href="{{ route('payments.pending') }}" 
                       class="bg-white/20 backdrop-blur-xl hover:bg-white/30 text-white rounded-2xl px-6 py-3 ring-1 ring-white/30 flex items-center gap-2 transition-all duration-300 group">
                        <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        <span class="font-medium">Voir en attente</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        {{-- Section des statistiques d'urgence --}}
        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-gradient-to-br from-red-500 to-orange-500 rounded-xl shadow-lg animate-pulse">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                  d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">Analyse des retards</h2>
                </div>
            </div>

            {{-- Grille des statistiques --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                {{-- Carte: Nombre de retards --}}
                <div class="group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-1 border-l-4 border-red-500">
                    <div class="absolute inset-0 bg-gradient-to-br from-red-500/5 to-orange-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative p-6">
                        <div class="flex items-center gap-4">
                            <div class="p-3 bg-gradient-to-br from-red-500 to-orange-500 rounded-xl shadow-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                          d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 font-medium">Total retards</p>
                                <p class="text-3xl font-bold text-red-600">{{ $overduePayments->count() }}</p>
                                <p class="text-xs text-gray-400 mt-1">paiements en retard</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Carte: Montant total des retards --}}
                <div class="group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-1 border-l-4 border-red-500">
                    <div class="absolute inset-0 bg-gradient-to-br from-red-500/5 to-orange-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative p-6">
                        <div class="flex items-center gap-4">
                            <div class="p-3 bg-gradient-to-br from-red-500 to-orange-500 rounded-xl shadow-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                          d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 font-medium">Montant total</p>
                                <p class="text-3xl font-bold text-red-600">{{ number_format($overduePayments->sum('amount_due'), 0, ',', ' ') }} €</p>
                                <p class="text-xs text-gray-400 mt-1">impayés</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Carte: Retard moyen --}}
                @php
                    $totalDays = 0;
                    foreach($overduePayments as $payment) {
                        $totalDays += now()->diffInDays($payment->due_date);
                    }
                    $avgDelay = $overduePayments->count() > 0 ? round($totalDays / $overduePayments->count()) : 0;
                @endphp
                
                <div class="group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-1 border-l-4 border-orange-500">
                    <div class="absolute inset-0 bg-gradient-to-br from-orange-500/5 to-yellow-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative p-6">
                        <div class="flex items-center gap-4">
                            <div class="p-3 bg-gradient-to-br from-orange-500 to-yellow-500 rounded-xl shadow-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 font-medium">Retard moyen</p>
                                <p class="text-3xl font-bold text-orange-600">{{ $avgDelay }} jours</p>
                                <p class="text-xs text-gray-400 mt-1">de délai dépassé</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Carte: Plus ancien retard --}}
                @php
                    $oldestPayment = $overduePayments->sortBy('due_date')->first();
                    $maxDelay = $oldestPayment ? now()->diffInDays($oldestPayment->due_date) : 0;
                @endphp
                
                <div class="group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-1 border-l-4 border-red-600">
                    <div class="absolute inset-0 bg-gradient-to-br from-red-600/5 to-red-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative p-6">
                        <div class="flex items-center gap-4">
                            <div class="p-3 bg-gradient-to-br from-red-600 to-red-500 rounded-xl shadow-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                          d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 font-medium">Plus ancien</p>
                                <p class="text-3xl font-bold text-red-700">{{ $maxDelay }} jours</p>
                                <p class="text-xs text-gray-400 mt-1">de retard</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Section de la liste des paiements en retard --}}
        <section class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-gradient-to-br from-red-500 to-orange-500 rounded-xl shadow-lg">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Liste détaillée</h2>
                        <p class="text-sm text-red-600 font-medium flex items-center gap-1">
                            <span class="w-1.5 h-1.5 bg-red-500 rounded-full animate-pulse"></span>
                            {{ $overduePayments->count() }} paiement(s) nécessitent une action immédiate
                        </p>
                    </div>
                </div>

                {{-- Actions groupées --}}
                <div class="flex items-center gap-3">
                    <button class="px-4 py-2 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-red-50 hover:border-red-200 hover:text-red-600 transition-all duration-200 group">
                        <svg class="w-4 h-4 inline mr-2 group-hover:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Actualiser
                    </button>
                    <button class="px-4 py-2 bg-gradient-to-r from-red-500 to-orange-500 hover:from-red-600 hover:to-orange-600 text-white rounded-xl text-sm font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Exporter
                    </button>
                </div>
            </div>

            {{-- Tableau des paiements en retard --}}
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-2 border-red-200">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gradient-to-r from-red-50 to-orange-50 border-b border-red-200">
                                <th class="px-6 py-4 text-left">
                                    <div class="flex items-center gap-2 text-xs font-semibold text-red-800 uppercase tracking-wider">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        Locataire
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left">
                                    <div class="flex items-center gap-2 text-xs font-semibold text-red-800 uppercase tracking-wider">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                        </svg>
                                        Bien
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left">
                                    <div class="flex items-center gap-2 text-xs font-semibold text-red-800 uppercase tracking-wider">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        Échéance
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left">
                                    <div class="flex items-center gap-2 text-xs font-semibold text-red-800 uppercase tracking-wider">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Montant
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left">
                                    <div class="flex items-center gap-2 text-xs font-semibold text-red-800 uppercase tracking-wider">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Retard
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-right">
                                    <span class="text-xs font-semibold text-red-800 uppercase tracking-wider">Actions</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($overduePayments as $payment)
                                @php
                                    $daysLate = now()->diffInDays($payment->due_date);
                                    $severityClass = $daysLate > 30 ? 'bg-red-100 text-red-800 border-red-300' : 
                                                    ($daysLate > 15 ? 'bg-orange-100 text-orange-800 border-orange-300' : 
                                                    'bg-yellow-100 text-yellow-800 border-yellow-300');
                                @endphp
                                <tr class="group hover:bg-gradient-to-r hover:from-red-50/50 hover:to-orange-50/50 transition-all duration-300">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 bg-gradient-to-br from-red-100 to-orange-100 rounded-xl flex items-center justify-center">
                                                <span class="text-sm font-bold text-red-600">
                                                    {{ strtoupper(substr($payment->rental->tenant->full_name, 0, 2)) }}
                                                </span>
                                            </div>
                                            <div>
                                                <span class="text-sm font-semibold text-gray-900">
                                                    {{ $payment->rental->tenant->full_name }}
                                                </span>
                                                <p class="text-xs text-gray-500">{{ $payment->rental->tenant->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                            <div>
                                                <span class="text-sm font-medium text-gray-900">{{ $payment->rental->property->title }}</span>
                                                <p class="text-xs text-gray-500">{{ $payment->rental->property->city ?? '' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="text-sm font-medium text-gray-900">{{ $payment->due_date->format('d/m/Y') }}</span>
                                            <span class="text-xs text-gray-500">Échéance dépassée</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-lg font-bold text-red-600">
                                            {{ number_format($payment->amount_due, 0, ',', ' ') }} €
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $severityClass }} border">
                                                <span class="w-1.5 h-1.5 bg-current rounded-full mr-1.5 animate-pulse"></span>
                                                J+{{ $daysLate }}
                                            </span>
                                            @if($daysLate > 30)
                                                <span class="text-xs text-red-500 mt-1">Critique</span>
                                            @elseif($daysLate > 15)
                                                <span class="text-xs text-orange-500 mt-1">Urgent</span>
                                            @else
                                                <span class="text-xs text-yellow-500 mt-1">À traiter</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('bailleur.rentals.show', $payment->rental_id) }}" 
                                               class="p-2 text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors"
                                               title="Voir le détail">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </a>
                                            <a href="{{ route('payments.edit', $payment) }}" 
                                               class="p-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                               title="Modifier">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </a>
                                            <button onclick="showPaymentModal({{ $payment->id }}, '{{ $payment->rental->tenant->full_name }}', {{ $payment->amount_due }})"
                                                    class="p-2 text-gray-600 hover:text-green-600 hover:bg-green-50 rounded-lg transition-colors"
                                                    title="Encaisser">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                                </svg>
                                            </button>
                                            <button onclick="sendReminder({{ $payment->id }})"
                                                    class="p-2 text-gray-600 hover:text-yellow-600 hover:bg-yellow-50 rounded-lg transition-colors"
                                                    title="Envoyer un rappel">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12">
                                        <div class="text-center">
                                            <div class="w-24 h-24 bg-gradient-to-br from-green-100 to-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                                <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                            </div>
                                            <h3 class="text-xl font-bold text-gray-900 mb-2">Aucun paiement en retard</h3>
                                            <p class="text-gray-500 mb-6">Tous les paiements sont à jour. Félicitations !</p>
                                            <a href="{{ route('payments.pending') }}" 
                                               class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white rounded-xl text-sm font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
                                                Voir les paiements en attente
                                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                {{-- Pied du tableau avec résumé --}}
                @if($overduePayments->isNotEmpty())
                    <div class="px-6 py-4 bg-gradient-to-r from-red-50 to-orange-50 border-t border-red-200">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>
                                    <span class="text-sm text-gray-600">Total impayés:</span>
                                    <span class="text-lg font-bold text-red-600">{{ number_format($overduePayments->sum('amount_due'), 0, ',', ' ') }} €</span>
                                </div>
                                <div class="h-4 w-px bg-red-200"></div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span class="text-sm text-gray-600">Retard moyen:</span>
                                    <span class="font-semibold text-orange-600">{{ $avgDelay }} jours</span>
                                </div>
                            </div>
                            <button class="px-4 py-2 bg-white border border-red-200 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50 transition-colors">
                                Tout marquer comme traité
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        {{-- Section des recommandations --}}
        @if($overduePayments->isNotEmpty())
        <section class="bg-gradient-to-r from-red-50 to-orange-50 rounded-2xl p-6 border border-red-200">
            <div class="flex items-start gap-4">
                <div class="p-3 bg-gradient-to-br from-red-500 to-orange-500 rounded-xl shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Recommandations</h3>
                    <p class="text-gray-600 mb-4">
                        {{ $overduePayments->count() }} paiement(s) sont en retard. Nous vous recommandons de :
                    </p>
                    <ul class="space-y-2">
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                            Contacter les locataires concernés pour comprendre la situation
                        </li>
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                            Envoyer des rappels automatiques pour les paiements de plus de 15 jours
                        </li>
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                            Envisager des solutions de paiement échelonné si nécessaire
                        </li>
                    </ul>
                </div>
            </div>
        </section>
        @endif
    </div>
</div>

{{-- Modal d'encaissement --}}
<div id="paymentModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center" onclick="if(event.target === this) hidePaymentModal()">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 transform scale-95 transition-all duration-300" id="paymentModalContent">
        <div class="p-6">
            <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-500 rounded-2xl mx-auto mb-4 flex items-center justify-center">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            
            <h3 class="text-xl font-bold text-gray-900 text-center mb-2">Encaisser le paiement</h3>
            <p class="text-gray-500 text-center mb-4" id="modalTenantName"></p>
            
            <div class="bg-gray-50 rounded-xl p-4 mb-6">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-500">Montant à encaisser</span>
                    <span class="text-2xl font-bold text-gray-900" id="modalAmount"></span>
                </div>
            </div>
            
            <div class="space-y-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date d'encaissement</label>
                    <input type="date" value="{{ now()->format('Y-m-d') }}" 
                           class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Mode de paiement</label>
                    <select class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        <option>Espèces</option>
                        <option>Chèque</option>
                        <option>Virement bancaire</option>
                        <option>Carte bancaire</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Référence (optionnel)</label>
                    <input type="text" placeholder="N° de chèque, référence virement..." 
                           class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                </div>
            </div>
            
            <div class="flex items-center gap-3">
                <button onclick="hidePaymentModal()" 
                        class="flex-1 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-colors">
                    Annuler
                </button>
                <button id="confirmPaymentBtn" 
                        class="flex-1 px-4 py-2 bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600 text-white rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl">
                    Confirmer l'encaissement
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Modal d'envoi de rappel --}}
<div id="reminderModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center" onclick="if(event.target === this) hideReminderModal()">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 transform scale-95 transition-all duration-300" id="reminderModalContent">
        <div class="p-6">
            <div class="w-16 h-16 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-2xl mx-auto mb-4 flex items-center justify-center">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            
            <h3 class="text-xl font-bold text-gray-900 text-center mb-2">Envoyer un rappel</h3>
            <p class="text-gray-500 text-center mb-6">Un email de rappel sera envoyé au locataire</p>
            
            <div class="bg-gray-50 rounded-xl p-4 mb-6">
                <p class="text-sm text-gray-600 mb-2">Message par défaut :</p>
                <p class="text-sm text-gray-500 italic">
                    "Bonjour, nous vous rappelons que votre paiement de loyer est en retard. Merci de procéder au règlement dans les plus brefs délais."
                </p>
            </div>
            
            <div class="flex items-center gap-3">
                <button onclick="hideReminderModal()" 
                        class="flex-1 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-colors">
                    Annuler
                </button>
                <button class="flex-1 px-4 py-2 bg-gradient-to-r from-yellow-500 to-orange-500 hover:from-yellow-600 hover:to-orange-600 text-white rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl">
                    Envoyer le rappel
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
    }
    
    @keyframes slide-right {
        0% { opacity: 0; transform: translateX(-30px); }
        100% { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes slide-left {
        0% { opacity: 0; transform: translateX(30px); }
        100% { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes shine {
        100% { left: 200%; }
    }
    
    .animate-float {
        animation: float ease-in-out infinite;
    }
    
    .animate-slide-right {
        animation: slide-right 0.8s ease-out forwards;
    }
    
    .animate-slide-left {
        animation: slide-left 0.8s ease-out forwards;
    }
    
    .animate-shine {
        animation: shine 3s infinite;
    }
    
    .bg-grid-white {
        background-image: linear-gradient(to right, rgba(255, 255, 255, 0.1) 1px, transparent 1px),
                          linear-gradient(to bottom, rgba(255, 255, 255, 0.1) 1px, transparent 1px);
    }
    
    .bg-grid-16 {
        background-size: 4rem 4rem;
    }
</style>

<script>
    let currentPaymentId = null;
    const paymentModal = document.getElementById('paymentModal');
    const paymentModalContent = document.getElementById('paymentModalContent');
    const reminderModal = document.getElementById('reminderModal');
    const reminderModalContent = document.getElementById('reminderModalContent');
    
    function showPaymentModal(paymentId, tenantName, amount) {
        currentPaymentId = paymentId;
        document.getElementById('modalTenantName').textContent = `Locataire: ${tenantName}`;
        document.getElementById('modalAmount').textContent = `${new Intl.NumberFormat('fr-FR').format(amount)} €`;
        
        paymentModal.classList.remove('hidden');
        paymentModal.classList.add('flex');
        
        setTimeout(() => {
            paymentModalContent.classList.remove('scale-95');
            paymentModalContent.classList.add('scale-100');
        }, 10);
    }
    
    function hidePaymentModal() {
        paymentModalContent.classList.remove('scale-100');
        paymentModalContent.classList.add('scale-95');
        
        setTimeout(() => {
            paymentModal.classList.add('hidden');
            paymentModal.classList.remove('flex');
        }, 300);
    }
    
    function sendReminder(paymentId) {
        currentPaymentId = paymentId;
        
        reminderModal.classList.remove('hidden');
        reminderModal.classList.add('flex');
        
        setTimeout(() => {
            reminderModalContent.classList.remove('scale-95');
            reminderModalContent.classList.add('scale-100');
        }, 10);
    }
    
    function hideReminderModal() {
        reminderModalContent.classList.remove('scale-100');
        reminderModalContent.classList.add('scale-95');
        
        setTimeout(() => {
            reminderModal.classList.add('hidden');
            reminderModal.classList.remove('flex');
        }, 300);
    }
    
    // Fermer les modals avec Echap
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            if (!paymentModal.classList.contains('hidden')) {
                hidePaymentModal();
            }
            if (!reminderModal.classList.contains('hidden')) {
                hideReminderModal();
            }
        }
    });
    
    document.getElementById('confirmPaymentBtn').addEventListener('click', function() {
        if (currentPaymentId) {
            // Rediriger vers la route pour marquer comme payé
            window.location.href = `/payments/${currentPaymentId}/mark-as-paid`;
        }
    });
</script>
@endsection