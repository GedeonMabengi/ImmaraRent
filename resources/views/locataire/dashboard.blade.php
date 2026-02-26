{{-- resources/views/locataire/dashboard.blade.php --}}
@extends('layouts.locataire')

@section('title', 'Tableau de bord')

@section('content')
<div class="imr-dashboard space-y-6">
    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Tableau de bord</h1>
        <p class="text-gray-600">Bienvenue, {{ Auth::user()->name }}</p>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-indigo-100 rounded-full">
                    <i class="fas fa-home text-indigo-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Locations Actives</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $activeRentals }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-full">
                    <i class="fas fa-file-contract text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Locations</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalRentals }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-full">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Demandes en attente</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $pendingRequests }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-full">
                    <i class="text-blue-600 text-xl">$</i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Payé</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($totalPaid, 2) }} $</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Pending Payments Alert --}}
    @if(count($pendingPayments) > 0)
    <div class="bg-red-50 border-l-4 border-red-400 p-4 rounded-lg">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-exclamation-triangle text-red-400"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-red-800">Paiements en attente</h3>
                <div class="mt-2 text-sm text-red-700">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($pendingPayments as $pending)
                        <li>
                            {{ $pending['rental']->property->name }} - 
                            <span class="font-semibold">{{ number_format($pending['amount'], 2) }} €</span>
                            <a href="{{ route('locataire.payments.pay', $pending['rental']) }}" 
                               class="ml-2 text-red-600 underline hover:text-red-800">
                                Payer maintenant
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Active Rentals --}}
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 border-b">
                <h2 class="text-lg font-semibold text-gray-800">Mes Locations Actives</h2>
            </div>
            <div class="p-4">
                @forelse($rentals as $rental)
                <div class="flex items-center justify-between py-3 border-b last:border-0">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-building text-indigo-600"></i>
                        </div>
                        <div class="ml-3">
                            <p class="font-medium text-gray-800">{{ $rental->property->name }}</p>
                            <p class="text-sm text-gray-500">
                                {{ $rental->property->owner->name }} - {{ number_format($rental->rent_amount, 2) }} €/mois
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('locataire.payments.pay', $rental) }}" 
                           class="px-3 py-1 bg-green-600 text-white text-sm rounded hover:bg-green-700">
                            Payer
                        </a>
                        <a href="{{ route('locataire.rentals.show', $rental) }}" 
                           class="px-3 py-1 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">
                            Détails
                        </a>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">Aucune location active</p>
                @endforelse
            </div>
        </div>

        {{-- Recent Payments --}}
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 border-b">
                <h2 class="text-lg font-semibold text-gray-800">Derniers Paiements</h2>
            </div>
            <div class="p-4">
                @forelse($recentPayments as $payment)
                <div class="flex items-center justify-between py-3 border-b last:border-0">
                    <div>
                        <p class="font-medium text-gray-800">{{ $payment->rental->property->name }}</p>
                        <p class="text-sm text-gray-500">{{ $payment->payment_date->format('d/m/Y') }}</p>
                    </div>
                    <span class="text-green-600 font-semibold">{{ number_format($payment->amount, 2) }} €</span>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">Aucun paiement récent</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Recent Rental Requests --}}
    <div class="bg-white rounded-lg shadow">
        <div class="p-4 border-b flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-800">Mes Demandes Récentes</h2>
            <a href="{{ route('locataire.rental-requests.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm">
                Voir tout <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="p-4">
            @forelse($recentRequests as $request)
            <div class="flex items-center justify-between py-3 border-b last:border-0">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center
                        @if($request->status === 'pending') bg-yellow-100
                        @elseif($request->status === 'approved') bg-green-100
                        @elseif($request->status === 'rejected') bg-red-100
                        @else bg-gray-100 @endif">
                        @if($request->status === 'pending')
                            <i class="fas fa-clock text-yellow-600"></i>
                        @elseif($request->status === 'approved')
                            <i class="fas fa-check text-green-600"></i>
                        @elseif($request->status === 'rejected')
                            <i class="fas fa-times text-red-600"></i>
                        @else
                            <i class="fas fa-ban text-gray-600"></i>
                        @endif
                    </div>
                    <div class="ml-3">
                        <p class="font-medium text-gray-800">{{ $request->property->name }}</p>
                        <p class="text-sm text-gray-500">{{ $request->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                <span class="px-2 py-1 text-xs rounded-full
                    @if($request->status === 'pending') bg-yellow-100 text-yellow-800
                    @elseif($request->status === 'approved') bg-green-100 text-green-800
                    @elseif($request->status === 'rejected') bg-red-100 text-red-800
                    @else bg-gray-100 text-gray-800 @endif">
                    {{ ucfirst($request->status) }}
                </span>
            </div>
            @empty
            <p class="text-gray-500 text-center py-4">Aucune demande récente</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
