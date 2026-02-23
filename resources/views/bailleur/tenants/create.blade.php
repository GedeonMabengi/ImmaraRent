{{-- resources/views/bailleur/tenants/quick-create.blade.php --}}

@extends('layouts.app')

@section('title', 'Ajouter un locataire')

@section('content')
<div class="max-w-2xl mx-auto">
    
    {{-- Alert Succès avec Identifiants --}}
    @if(session('tenant_credentials'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 relative">
        <strong class="font-bold">Compte créé avec succès !</strong>
        <p class="mt-2 text-sm">Transmettez ces identifiants à votre locataire (affichage unique) :</p>
        
        <div class="mt-3 bg-white p-3 rounded border-2 border-green-300 font-mono text-sm">
            <p><span class="font-bold">Email :</span> {{ session('tenant_credentials')['email'] }}</p>
            <p class="mt-1"><span class="font-bold">Mot de passe :</span> 
                <span id="pwd" class="text-indigo-600">{{ session('tenant_credentials')['password'] }}</span>
                <button onclick="navigator.clipboard.writeText('{{ session('tenant_credentials')['password'] }}')" 
                        class="ml-2 text-xs bg-gray-200 px-2 py-1 rounded hover:bg-gray-300">
                    Copier
                </button>
            </p>
        </div>
        
        <p class="mt-2 text-xs">Le locataire pourra changer son mot de passe après connexion.</p>
    </div>
    @endif

    {{-- Erreurs --}}
    @if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="bg-white shadow-md rounded-lg p-6">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">
            <i class="fas fa-user-plus text-purple-600 mr-2"></i>Nouveau locataire
        </h2>

        <form method="POST" action="{{ route('bailleur.tenants.quick.store') }}">
            @csrf
            
            @if($prefill['redirect_to'] ?? false)
                <input type="hidden" name="redirect_to" value="{{ $prefill['redirect_to'] }}">
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Prénom *</label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}" 
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                           required>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nom *</label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}" 
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                           required>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Email (identifiant de connexion) *</label>
                <input type="email" name="email" value="{{ old('email') }}" 
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                       required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Téléphone *</label>
                <input type="text" name="phone" value="{{ old('phone') }}" 
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                       required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Mot de passe</label>
                <div class="flex items-center mb-2">
                    <input type="radio" name="password_type" value="auto" checked class="mr-2" onchange="togglePassword(false)">
                    <span class="text-sm">Générer automatiquement (recommandé)</span>
                </div>
                <div class="flex items-center mb-2">
                    <input type="radio" name="password_type" value="manual" class="mr-2" onchange="togglePassword(true)">
                    <span class="text-sm">Définir manuellement</span>
                </div>
                
                <div id="password-fields" class="hidden space-y-2 mt-2">
                    <input type="password" name="password" placeholder="Mot de passe" 
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <input type="password" name="password_confirmation" placeholder="Confirmer le mot de passe" 
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Numéro de carte d'identité</label>
                <input type="text" name="id_card_number" value="{{ old('id_card_number') }}" 
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Notes</label>
                <textarea name="notes" rows="3" 
                          class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('notes') }}</textarea>
            </div>

            <div class="flex items-center justify-between">
                <a href="{{ route('bailleur.dashboard') }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Annuler
                </a>
                <button type="submit" 
                        class="bg-purple-600 hover:bg-purple-800 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    <i class="fas fa-user-plus mr-2"></i>Créer le compte
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function togglePassword(show) {
    const fields = document.getElementById('password-fields');
    if (show) {
        fields.classList.remove('hidden');
    } else {
        fields.classList.add('hidden');
    }
}
</script>
@endsection