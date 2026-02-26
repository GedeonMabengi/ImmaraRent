{{-- resources/views/bailleur/dashboard.blade.php --}}

@extends('layouts.app')

@section('title', 'Tableau de bord - Bailleur')

@section('content')
<div class="imr-dashboard min-h-screen bg-gray-50/30 pb-8">
    {{-- Header avec animation et effet de profondeur --}}
    <div class="relative overflow-hidden mb-8 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-b-[40px] shadow-2xl">
        {{-- Éléments décoratifs --}}
        <div class="absolute inset-0 bg-grid-white/[0.1] bg-grid-16"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent"></div>
        
        {{-- Particules animées --}}
        <div class="absolute inset-0 overflow-hidden">
            @for($i = 0; $i < 20; $i++)
                <div class="absolute animate-float rounded-full bg-white/10"
                     style="width: {{ rand(4, 8) }}px; height: {{ rand(4, 8) }}px; left: {{ rand(0, 100) }}%; top: {{ rand(0, 100) }}%; animation-delay: {{ rand(0, 5) }}s; animation-duration: {{ rand(10, 20) }}s;">
                </div>
            @endfor
        </div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div class="flex items-center gap-4 animate-slide-right">
                    <div class="p-3 bg-white/20 backdrop-blur-xl rounded-2xl shadow-xl ring-1 ring-white/30">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                  d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl lg:text-4xl font-bold text-white mb-2">Tableau de bord</h1>
                        <p class="text-white/90 text-lg flex items-center gap-2">
                            <span>Bienvenue,</span>
                            <span class="font-semibold bg-white/20 px-3 py-1 rounded-full backdrop-blur-sm">
                                {{ auth()->user()->name }}
                            </span>
                        </p>
                    </div>
                </div>
                
                {{-- Date et statistiques rapides --}}
                <div class="flex items-center gap-4 animate-slide-left">
                    <div class="bg-white/10 backdrop-blur-xl rounded-2xl px-6 py-3 ring-1 ring-white/30">
                        <div class="flex items-center gap-3 text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-lg font-medium">{{ now()->format('d F Y') }}</span>
                        </div>
                    </div>
                    
                    {{-- Indicateur de retard --}}
                    @if($stats['overdue_payments'] > 0)
                        <div class="bg-red-500/20 backdrop-blur-xl rounded-2xl px-6 py-3 ring-1 ring-white/30">
                            <div class="flex items-center gap-2 text-white">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                          d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="font-bold">{{ $stats['overdue_payments'] }}</span>
                                <span>en retard</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        {{-- SECTION 1 : STATISTIQUES GÉNÉRALES --}}
        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl shadow-lg">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                  d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">Vue d'ensemble</h2>
                </div>
                <span class="text-sm text-gray-500">Dernière mise à jour : {{ now()->format('H:i') }}</span>
            </div>

            {{-- Grille des statistiques (6 cartes) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
                {{-- Carte 1: Total biens --}}
                <div class="group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-500/5 to-cyan-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative p-4">
                        <div class="flex items-center gap-3">
                            <div class="p-2.5 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl shadow-md">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                          d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-medium">Total biens</p>
                                <p class="text-xl font-bold text-gray-900">{{ $stats['total_properties'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Carte 2: Disponibles --}}
                <div class="group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-br from-green-500/5 to-emerald-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative p-4">
                        <div class="flex items-center gap-3">
                            <div class="p-2.5 bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl shadow-md">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-medium">Disponibles</p>
                                <p class="text-xl font-bold text-gray-900">{{ $stats['available_properties'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Carte 3: Loués --}}
                <div class="group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/5 to-amber-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative p-4">
                        <div class="flex items-center gap-3">
                            <div class="p-2.5 bg-gradient-to-br from-yellow-500 to-amber-500 rounded-xl shadow-md">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                          d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-medium">Loués</p>
                                <p class="text-xl font-bold text-gray-900">{{ $stats['rented_properties'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Carte 4: Locataires --}}
                <div class="group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-br from-purple-500/5 to-pink-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative p-4">
                        <div class="flex items-center gap-3">
                            <div class="p-2.5 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl shadow-md">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                          d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 8.75a2.5 2.5 0 01-2.5 2.5"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-medium">Locataires</p>
                                <p class="text-xl font-bold text-gray-900">{{ $stats['total_tenants'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Carte 5: Locations actives --}}
                <div class="group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/5 to-blue-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative p-4">
                        <div class="flex items-center gap-3">
                            <div class="p-2.5 bg-gradient-to-br from-indigo-500 to-blue-500 rounded-xl shadow-md">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-medium">Locations actives</p>
                                <p class="text-xl font-bold text-gray-900">{{ $stats['active_rentals'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Carte 6: Revenu mensuel --}}
                <div class="group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-br from-teal-500/5 to-cyan-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative p-4">
                        <div class="flex items-center gap-3">
                            <div class="p-2.5 bg-gradient-to-br from-teal-500 to-cyan-500 rounded-xl shadow-md">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                          d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-medium">Revenu mensuel</p>
                                <p class="text-xl font-bold text-gray-900">{{ number_format($stats['monthly_revenue'] ?? 0, 0, ',', ' ') }} €</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- SECTION 2 : PAIEMENTS (ATTENTE ET RETARD) --}}
        <section class="space-y-6">
            {{-- En-tête de section avec alertes --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <div class="p-2 bg-gradient-to-br from-red-500 to-orange-500 rounded-xl shadow-lg">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                      d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        @if($stats['overdue_payments'] > 0)
                            <span class="absolute -top-2 -right-2 flex h-5 w-5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-5 w-5 bg-red-500 text-white text-xs items-center justify-center font-bold">
                                    {{ $stats['overdue_payments'] }}
                                </span>
                            </span>
                        @endif
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Paiements</h2>
                        <p class="text-sm text-gray-500">Suivi des transactions et échéances</p>
                    </div>
                </div>

                {{-- Liens rapides --}}
                <div class="flex items-center gap-3">
                    <a href="{{ route('payments.create') }}" 
                       class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 hover:border-indigo-200 transition-all duration-200 shadow-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"/>
                        </svg>
                        Nouveau paiement
                    </a>
                    <a href="{{ route('payments.index') }}" 
                       class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white rounded-xl text-sm font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
                        Voir tout
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Cartes de paiement --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Carte: En attente --}}
                <div class="group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/5 to-orange-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-yellow-500/10 to-orange-500/10 rounded-full -mr-10 -mt-10"></div>
                    
                    <div class="relative p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-3 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-xl shadow-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                {{ $stats['pending_payments'] }} en attente
                            </span>
                        </div>
                        
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Paiements en attente</h3>
                        
                        <div class="space-y-3">
                            <div>
                                <p class="text-3xl font-bold text-gray-900">{{ $stats['pending_payments'] }}</p>
                                <p class="text-sm text-gray-500">paiements à traiter</p>
                            </div>
                            
                            <div class="flex items-baseline gap-2">
                                <p class="text-2xl font-semibold text-yellow-600">
                                    {{ number_format($stats['pending_amount'], 0, ',', ' ') }} €
                                </p>
                                <p class="text-sm text-gray-400">total</p>
                            </div>
                            
                            {{-- Barre de progression --}}
                            <div class="mt-4">
                                <div class="flex justify-between text-xs text-gray-500 mb-1">
                                    <span>À recevoir</span>
                                    <span>{{ $stats['pending_payments'] }} paiements</span>
                                </div>
                                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-yellow-500 to-orange-500 rounded-full"
                                         style="width: {{ $stats['pending_payments'] > 0 ? min(100, ($stats['pending_payments'] / ($stats['total_payments'] ?? 1)) * 100) : 0 }}%">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-6 pt-4 border-t border-gray-100">
                            <a href="{{ route('payments.pending') }}" 
                               class="inline-flex items-center text-sm font-medium text-yellow-600 hover:text-yellow-700">
                                Voir les paiements en attente
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Carte: En retard (MISE EN AVANT) --}}
                <div class="group relative bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-1 border-2 border-red-200">
                    {{-- Effet d'alerte --}}
                    <div class="absolute inset-0 bg-gradient-to-br from-red-500/10 to-orange-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-br from-red-500/20 to-orange-500/20 rounded-full -mr-16 -mt-16 animate-pulse-slow"></div>
                    
                    {{-- Bandeau d'alerte --}}
                    <div class="absolute top-0 left-0 w-full bg-gradient-to-r from-red-500 to-orange-500 text-white text-xs font-medium text-center py-1">
                        ACTION REQUISE - {{ $stats['overdue_payments'] }} paiement(s) en retard
                    </div>
                    
                    <div class="relative p-6 pt-8">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-3 bg-gradient-to-br from-red-500 to-orange-500 rounded-xl shadow-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                          d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                URGENT
                            </span>
                        </div>
                        
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Paiements en retard</h3>
                        
                        <div class="space-y-3">
                            <div>
                                <p class="text-4xl font-bold text-red-600">{{ $stats['overdue_payments'] }}</p>
                                <p class="text-sm text-gray-500">paiements en retard</p>
                            </div>
                            
                            <div class="flex items-baseline gap-2">
                                <p class="text-2xl font-semibold text-red-600">
                                    {{ number_format($overduePayments->sum('amount_due') ?? 0, 0, ',', ' ') }} €
                                </p>
                                <p class="text-sm text-gray-400">impayés</p>
                            </div>
                            
                            {{-- Liste des retards (condensée) --}}
                            <div class="mt-4 space-y-2">
                                @foreach($overduePayments->take(2) as $payment)
                                    <div class="flex items-center justify-between text-sm p-2 bg-red-50 rounded-lg">
                                        <div class="flex items-center gap-2">
                                            <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                                            <span class="font-medium text-gray-700">{{ $payment->rental->property->name }}</span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span class="text-red-600 font-semibold">{{ number_format($payment->amount_due, 0, ',', ' ') }} €</span>
                                            <span class="text-xs bg-red-200 text-red-800 px-2 py-0.5 rounded-full">
                                                J+{{ now()->diffInDays($payment->due_date) }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                                
                                @if($overduePayments->count() > 2)
                                    <p class="text-xs text-center text-gray-500 mt-1">
                                        et {{ $overduePayments->count() - 2 }} autre(s) paiement(s)
                                    </p>
                                @endif
                            </div>
                        </div>
                        
                        <div class="mt-6 pt-4 border-t border-gray-100">
                            <a href="{{ route('payments.overdue') }}" 
                               class="inline-flex items-center justify-center w-full px-4 py-2 bg-gradient-to-r from-red-500 to-orange-500 hover:from-red-600 hover:to-orange-600 text-white rounded-xl text-sm font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
                                Traiter les paiements en retard
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Carte: Effectués --}}
                <div class="group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-br from-green-500/5 to-emerald-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-500/10 to-emerald-500/10 rounded-full -mr-10 -mt-10"></div>
                    
                    <div class="relative p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-3 bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl shadow-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                {{ $stats['paid_payments'] ?? 0 }} effectués
                            </span>
                        </div>
                        
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Paiements effectués</h3>
                        
                        <div class="space-y-3">
                            <div>
                                <p class="text-3xl font-bold text-gray-900">{{ $stats['paid_payments'] ?? 0 }}</p>
                                <p class="text-sm text-gray-500">paiements reçus</p>
                            </div>
                            
                            <div class="flex items-baseline gap-2">
                                <p class="text-2xl font-semibold text-green-600">
                                    {{ number_format($stats['paid_amount'] ?? 0, 0, ',', ' ') }} €
                                </p>
                                <p class="text-sm text-gray-400">encaissés</p>
                            </div>
                            
                            {{-- Taux de recouvrement --}}
                            @php
                                $totalExpected = $stats['paid_amount'] ?? 0 + $stats['pending_amount'];
                                $collectionRate = $totalExpected > 0 ? round(($stats['paid_amount'] ?? 0) / $totalExpected * 100) : 0;
                            @endphp
                            
                            <div class="mt-4">
                                <div class="flex justify-between text-xs text-gray-500 mb-1">
                                    <span>Taux de recouvrement</span>
                                    <span class="font-semibold text-green-600">{{ $collectionRate }}%</span>
                                </div>
                                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-green-500 to-emerald-500 rounded-full"
                                         style="width: {{ $collectionRate }}%">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-6 pt-4 border-t border-gray-100">
                            <a href="{{ route('payments.index') }}" 
                               class="inline-flex items-center text-sm font-medium text-green-600 hover:text-green-700">
                                Voir l'historique
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Liste détaillée des paiements en retard (si plus de 3) --}}
            @if($overduePayments->count() > 3)
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-2 border-red-100">
                    <div class="px-6 py-4 bg-gradient-to-r from-red-50 to-orange-50 border-b border-red-100">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-gradient-to-br from-red-500 to-orange-500 rounded-lg">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                              d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900">Détail des paiements en retard</h3>
                                    <p class="text-sm text-gray-500">{{ $overduePayments->count() }} paiements nécessitent votre attention immédiate</p>
                                </div>
                            </div>
                            <a href="{{ route('payments.overdue') }}" 
                               class="text-sm text-red-600 hover:text-red-700 font-medium">
                                Voir tout →
                            </a>
                        </div>
                    </div>

                    <div class="divide-y divide-gray-100">
                        @foreach($overduePayments as $payment)
                            <a href="{{ route('bailleur.rentals.show', $payment->rental_id) }}" 
                               class="block hover:bg-red-50/50 transition-colors">
                                <div class="px-6 py-4">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-10 bg-gradient-to-br from-red-100 to-orange-100 rounded-xl flex items-center justify-center">
                                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                                          d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <h4 class="font-semibold text-gray-900">{{ $payment->rental->property->name }}</h4>
                                                <p class="text-sm text-gray-500">{{ $payment->rental->tenant->full_name }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-6">
                                            <div class="text-right">
                                                <p class="font-bold text-red-600">{{ number_format($payment->amount_due, 0, ',', ' ') }} €</p>
                                                <p class="text-xs text-gray-500">Échéance: {{ \Carbon\Carbon::parse($payment->due_date)->format('d/m/Y') }}</p>
                                            </div>
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                J+{{ now()->diffInDays($payment->due_date) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        {{-- SECTION 3 : ACTIONS RAPIDES --}}
        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl shadow-lg">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                  d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">Actions rapides</h2>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                {{-- Ajouter un bien --}}
                <a href="{{ route('bailleur.properties.create') }}" 
                   class="group relative bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/10 to-purple-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative p-4">
                        <div class="flex flex-col items-center text-center">
                            <div class="p-3 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl shadow-md group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"/>
                                </svg>
                            </div>
                            <h3 class="font-semibold text-gray-900 text-sm mt-2">Ajouter un bien</h3>
                        </div>
                    </div>
                </a>

                {{-- Nouvelle location --}}
                <a href="{{ route('bailleur.rentals.create') }}" 
                   class="group relative bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-br from-green-500/10 to-emerald-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative p-4">
                        <div class="flex flex-col items-center text-center">
                            <div class="p-3 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl shadow-md group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <h3 class="font-semibold text-gray-900 text-sm mt-2">Nouvelle location</h3>
                        </div>
                    </div>
                </a>

                {{-- Ajouter un paiement --}}
                <a href="{{ route('payments.create') }}" 
                   class="group relative bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/10 to-teal-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative p-4">
                        <div class="flex flex-col items-center text-center">
                            <div class="p-3 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl shadow-md group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h3 class="font-semibold text-gray-900 text-sm mt-2">Ajouter paiement</h3>
                        </div>
                    </div>
                </a>

                {{-- Mes paiements --}}
                <a href="{{ route('payments.index') }}" 
                   class="group relative bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-br from-purple-500/10 to-pink-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative p-4">
                        <div class="flex flex-col items-center text-center">
                            <div class="p-3 bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl shadow-md group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                </svg>
                            </div>
                            <h3 class="font-semibold text-gray-900 text-sm mt-2">Mes paiements</h3>
                        </div>
                    </div>
                </a>

                {{-- Ajouter locataire --}}
                <a href="{{ route('bailleur.tenants.quick.create') }}" 
                   class="group relative bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden transform hover:-translate-y-1">
                    <div class="absolute inset-0 bg-gradient-to-br from-pink-500/10 to-rose-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative p-4">
                        <div class="flex flex-col items-center text-center">
                            <div class="p-3 bg-gradient-to-br from-pink-500 to-rose-600 rounded-xl shadow-md group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                </svg>
                            </div>
                            <h3 class="font-semibold text-gray-900 text-sm mt-2">Ajouter locataire</h3>
                        </div>
                    </div>
                </a>
            </div>
        </section>

        {{-- SECTION 4 : BIENS RÉCENTS ET LOCATIONS ACTIVES --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {{-- Biens récents --}}
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-cyan-50 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-lg">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <h3 class="font-semibold text-gray-900">Biens récents</h3>
                        </div>
                        <a href="{{ route('bailleur.properties.index') }}" class="text-sm text-indigo-600 hover:text-indigo-700">
                            Voir tout →
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    @if($recentProperties->isEmpty())
                        <div class="text-center py-8">
                            <p class="text-gray-500">Aucun bien enregistré</p>
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach($recentProperties as $property)
                                <a href="{{ route('bailleur.properties.show', $property) }}" 
                                   class="block p-3 rounded-xl hover:bg-blue-50/50 transition-colors">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 bg-gradient-to-br from-blue-100 to-cyan-100 rounded-lg flex items-center justify-center">
                                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <h4 class="font-semibold text-gray-900">{{ $property->name }}</h4>
                                                <p class="text-xs text-gray-500">{{ $property->propertyType->name }}</p>
                                            </div>
                                        </div>
                                        <span class="px-2 py-1 text-xs font-medium rounded-full
                                            {{ $property->status === 'available' ? 'bg-green-100 text-green-800' : 
                                               ($property->status === 'rented' ? 'bg-yellow-100 text-yellow-800' : 
                                               'bg-gray-100 text-gray-800') }}">
                                            {{ $property->status === 'available' ? 'Disponible' : 
                                               ($property->status === 'rented' ? 'Loué' : 'Indisponible') }}
                                        </span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Locations actives --}}
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-indigo-50 to-blue-50 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-gradient-to-br from-indigo-500 to-blue-500 rounded-lg">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <h3 class="font-semibold text-gray-900">Locations actives</h3>
                        </div>
                        <a href="{{ route('bailleur.rentals.index') }}" class="text-sm text-indigo-600 hover:text-indigo-700">
                            Voir tout →
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    @if($activeRentals->isEmpty())
                        <div class="text-center py-8">
                            <p class="text-gray-500">Aucune location active</p>
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach($activeRentals as $rental)
                                <a href="{{ route('bailleur.rentals.show', $rental) }}" 
                                   class="block p-3 rounded-xl hover:bg-green-50/50 transition-colors">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 bg-gradient-to-br from-indigo-100 to-blue-100 rounded-lg flex items-center justify-center">
                                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <h4 class="font-semibold text-gray-900">{{ $rental->property->name }}</h4>
                                                <p class="text-xs text-gray-500">{{ $rental->tenant->full_name }}</p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-semibold text-indigo-600">{{ number_format($rental->rent_amount, 0, ',', ' ') }} €</p>
                                            <p class="text-xs text-gray-400">/ mois</p>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- SECTION 5 : AVOCATS ASSOCIÉS --}}
        @if($avocats->isNotEmpty())
        <section class="space-y-4">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl shadow-lg">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-900">Mes avocats</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($avocats as $avocat)
                    <div class="bg-white rounded-xl shadow-lg p-4 hover:shadow-xl transition-all duration-300">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-gradient-to-br from-purple-100 to-pink-100 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">{{ $avocat->name }}</h3>
                                <p class="text-sm text-gray-500">{{ $avocat->email }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
        @endif
    </div>
</div>

{{-- Styles personnalisés --}}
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
    
    @keyframes pulse-slow {
        0%, 100% { opacity: 0.2; transform: scale(1); }
        50% { opacity: 0.3; transform: scale(1.05); }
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
    
    .animate-pulse-slow {
        animation: pulse-slow 3s ease-in-out infinite;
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
    // Animation des cartes au chargement
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.group');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100 + (index * 50));
        });
    });
</script>
@endsection
