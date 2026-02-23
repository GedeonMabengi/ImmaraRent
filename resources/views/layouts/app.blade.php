{{-- resources/views/layouts/app.blade.php --}}

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Gestion Immobilière')</title>
    
    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    
    {{-- Styles --}}
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    {{-- Styles additionnels --}}
    @stack('styles')
</head>
<body class="bg-gray-50/30 font-['Inter'] antialiased min-h-screen flex flex-col">
    
    {{-- Navbar avec effet glassmorphism --}}
    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-xl border-b border-gray-200/80 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                {{-- Logo et menu principal --}}
                <div class="flex items-center">
                    {{-- Logo avec animation --}}
                    <a href="/" class="group flex items-center gap-2">
                        <div class="relative">
                            <div class="absolute inset-0 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg blur opacity-60 group-hover:opacity-100 transition-opacity"></div>
                            <div class="relative p-2 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg">
                                <i class="fas fa-building text-white text-xl"></i>
                            </div>
                        </div>
                        <span class="text-xl font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent hover:from-indigo-700 hover:to-purple-700 transition-all">
                            NYUMBA-MANAGER
                        </span>
                    </a>
                    
                    {{-- Menu de navigation --}}
                    @auth
                        <div class="hidden md:flex ml-10 space-x-1">
                            @if(auth()->user()->isAdmin())
                                <x-nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')">
                                    <i class="fas fa-chart-pie mr-2"></i>Tableau de bord
                                </x-nav-link>
                                <x-nav-link href="{{ route('admin.property-types.index') }}" :active="request()->routeIs('admin.property-types.*')">
                                    <i class="fas fa-tags mr-2"></i>Types de biens
                                </x-nav-link>
                                <x-nav-link href="{{ route('admin.users.index') }}" :active="request()->routeIs('admin.users.*')">
                                    <i class="fas fa-users-cog mr-2"></i>Utilisateurs
                                </x-nav-link>
                            @elseif(auth()->user()->isBailleur())
                                <x-nav-link href="{{ route('bailleur.dashboard') }}" :active="request()->routeIs('bailleur.dashboard')">
                                    <i class="fas fa-chart-pie mr-2"></i>Tableau de bord
                                </x-nav-link>
                                <x-nav-link href="{{ route('bailleur.properties.index') }}" :active="request()->routeIs('bailleur.properties.*')">
                                    <i class="fas fa-building mr-2"></i>Mes biens
                                </x-nav-link>
                                <x-nav-link href="{{ route('bailleur.tenants.index') }}" :active="request()->routeIs('bailleur.tenants.*')">
                                    <i class="fas fa-users mr-2"></i>Locataires
                                </x-nav-link>
                                <x-nav-link href="{{ route('bailleur.rentals.index') }}" :active="request()->routeIs('bailleur.rentals.*')">
                                    <i class="fas fa-file-signature mr-2"></i>Locations
                                </x-nav-link>
                                <x-nav-link href="{{ route('bailleur.avocats.index') }}" :active="request()->routeIs('bailleur.avocats.*')">
                                    <i class="fas fa-gavel mr-2"></i>Mes avocats
                                </x-nav-link>
                            @elseif(auth()->user()->isAvocat())
                                <x-nav-link href="{{ route('avocat.dashboard') }}" :active="request()->routeIs('avocat.dashboard')">
                                    <i class="fas fa-chart-pie mr-2"></i>Tableau de bord
                                </x-nav-link>
                                <x-nav-link href="{{ route('avocat.bailleurs.index') }}" :active="request()->routeIs('avocat.bailleurs.*')">
                                    <i class="fas fa-handshake mr-2"></i>Mes clients
                                </x-nav-link>
                            @endif
                        </div>
                    @endauth
                </div>
                
                {{-- Zone utilisateur --}}
                <div class="flex items-center space-x-3">
                    @auth
                        {{-- Notifications avec badge animé --}}
                        <div class="relative group">
                            <a href="{{ route('notifications.index') }}" 
                               class="relative p-2 text-gray-600 hover:text-indigo-600 transition-colors rounded-xl hover:bg-indigo-50">
                                <i class="fas fa-bell text-xl"></i>
                                @if(auth()->user()->unreadNotifications->count() > 0)
                                    <span class="absolute -top-1 -right-1 flex h-5 w-5">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                        <span class="relative inline-flex items-center justify-center h-5 w-5 rounded-full bg-gradient-to-r from-red-500 to-orange-500 text-white text-xs font-bold">
                                            {{ auth()->user()->unreadNotifications->count() }}
                                        </span>
                                    </span>
                                @endif
                            </a>
                        </div>
                        
                        {{-- Profil utilisateur avec menu déroulant --}}
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" 
                                    class="flex items-center space-x-3 p-2 rounded-xl hover:bg-indigo-50 transition-all duration-200 group">
                                {{-- Avatar avec gradient --}}
                                <div class="relative">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-semibold text-sm shadow-lg group-hover:scale-110 transition-transform">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                    </div>
                                    <div class="absolute -bottom-1 -right-1 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></div>
                                </div>
                                
                                {{-- Infos utilisateur --}}
                                <div class="hidden sm:block text-left">
                                    <p class="text-sm font-semibold text-gray-700">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-500 flex items-center gap-1">
                                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                        {{ ucfirst(auth()->user()->role) }}
                                    </p>
                                </div>
                                
                                {{-- Flèche --}}
                                <i class="fas fa-chevron-down text-xs text-gray-400 transition-transform duration-200" 
                                   :class="{ 'rotate-180': open }"></i>
                            </button>
                            
                            {{-- Menu déroulant avec glassmorphism --}}
                            <div x-show="open" 
                                 @click.away="open = false"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute right-0 mt-2 w-56 bg-white/90 backdrop-blur-xl rounded-2xl shadow-2xl border border-gray-200/50 py-2 z-50">
                                
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p class="text-xs text-gray-500">Connecté en tant que</p>
                                    <p class="text-sm font-semibold text-gray-900 mt-1">{{ auth()->user()->email }}</p>
                                </div>
                                
                                {{-- <a href="{{ route('profile.edit') }}" --}}
                                <a href="" 
                                   class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition-colors">
                                    <i class="fas fa-user-circle w-5"></i>
                                    Mon profil
                                </a>
                                
                                <a href=""
                                {{-- <a href="{{ route('settings.index') }}"  --}}
                                   class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition-colors">
                                    <i class="fas fa-cog w-5"></i>
                                    Paramètres
                                </a>
                                
                                <form action="{{ route('logout') }}" method="POST" class="border-t border-gray-100 pt-2">
                                    @csrf
                                    <button type="submit" 
                                            class="flex items-center gap-3 px-4 py-2 text-sm text-red-600 hover:bg-red-50 w-full text-left transition-colors">
                                        <i class="fas fa-sign-out-alt w-5"></i>
                                        Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        {{-- Liens pour non connectés --}}
                        <a href="{{ route('login') }}" 
                           class="text-gray-700 hover:text-indigo-600 px-4 py-2 text-sm font-medium transition-colors">
                            Connexion
                        </a>
                        <a href="{{ route('register') }}" 
                           class="bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white px-5 py-2 rounded-xl text-sm font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
                            Inscription
                            <i class="fas fa-arrow-right ml-2 text-xs"></i>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Main Content avec animations --}}
    <main class="flex-1 py-8 animate-fade-in">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Flash Messages avec glassmorphism --}}
            @if(session('success'))
                <div class="mb-6 relative overflow-hidden bg-gradient-to-r from-green-500/90 to-emerald-500/90 backdrop-blur-xl text-white px-6 py-4 rounded-2xl shadow-lg border border-white/20 animate-slide-down" role="alert">
                    <div class="absolute top-0 left-0 w-1 h-full bg-white/30"></div>
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-white/20 rounded-lg">
                            <i class="fas fa-check-circle text-xl"></i>
                        </div>
                        <div>
                            <p class="font-medium">{{ session('success') }}</p>
                            <p class="text-sm text-white/80 mt-1">L'opération a été effectuée avec succès</p>
                        </div>
                        <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-white/60 hover:text-white transition-colors">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 relative overflow-hidden bg-gradient-to-r from-red-500/90 to-orange-500/90 backdrop-blur-xl text-white px-6 py-4 rounded-2xl shadow-lg border border-white/20 animate-slide-down" role="alert">
                    <div class="absolute top-0 left-0 w-1 h-full bg-white/30"></div>
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-white/20 rounded-lg">
                            <i class="fas fa-exclamation-triangle text-xl"></i>
                        </div>
                        <div>
                            <p class="font-medium">{{ session('error') }}</p>
                            <p class="text-sm text-white/80 mt-1">Veuillez vérifier les informations et réessayer</p>
                        </div>
                        <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-white/60 hover:text-white transition-colors">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 bg-gradient-to-r from-red-500/90 to-orange-500/90 backdrop-blur-xl text-white px-6 py-4 rounded-2xl shadow-lg border border-white/20 animate-slide-down">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="p-2 bg-white/20 rounded-lg">
                            <i class="fas fa-exclamation-circle text-xl"></i>
                        </div>
                        <p class="font-medium">Des erreurs ont été détectées</p>
                    </div>
                    <ul class="list-disc list-inside text-sm text-white/90 space-y-1 ml-11">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Contenu principal --}}
            <div class="animate-slide-up">
                @yield('content')
            </div>
        </div>
    </main>

    {{-- Footer avec effet glassmorphism --}}
    <footer class="bg-white/80 backdrop-blur-xl border-t border-gray-200/80 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                {{-- Copyright --}}
                <div class="text-sm text-gray-500">
                    &copy; {{ date('Y') }} <span class="font-semibold text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">NYUMBA-MANAGER</span>
                    <span class="mx-2">•</span>
                    <span>Tous droits réservés</span>
                </div>
                
                {{-- Version --}}
                <div class="flex items-center gap-4">
                    <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-full text-xs font-semibold">
                        Version 2.0.0
                    </span>
                    
                    {{-- Liens footer --}}
                    <a href="#" class="text-gray-400 hover:text-indigo-600 transition-colors">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-indigo-600 transition-colors">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-indigo-600 transition-colors">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Alpine.js pour les interactions --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    {{-- Scripts personnalisés --}}
    <script>
        // Animation de fade-in pour les éléments
        document.addEventListener('DOMContentLoaded', function() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-in');
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.animate-on-scroll').forEach((el) => {
                observer.observe(el);
            });
        });
    </script>

    @stack('scripts')
</body>
</html>