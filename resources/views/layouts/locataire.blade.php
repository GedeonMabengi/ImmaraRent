{{-- resources/views/layouts/locataire.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Espace Locataire') - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @stack('styles')
    
    <style>
        .sidebar-collapsed {
            transform: translateX(-100%);
        }
        
        .sidebar-expanded {
            transform: translateX(0);
        }
        
        @media (min-width: 768px) {
            .sidebar-collapsed {
                transform: translateX(0);
            }
        }
        
        .avatar-initials {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .nav-item-active {
            background: linear-gradient(90deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
            border-left: 4px solid white;
        }
        
        .nav-item:hover {
            background: rgba(255,255,255,0.08);
        }
        
        .mobile-menu-btn {
            transition: transform 0.3s ease;
        }
        
        .mobile-menu-btn.active {
            transform: rotate(90deg);
        }
        
        ::-webkit-scrollbar {
            width: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: #4f46e5;
        }
        
        ::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.2);
            border-radius: 3px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(255,255,255,0.3);
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="flex">
        {{-- Sidebar --}}
        <aside id="sidebar" class="fixed left-0 top-0 z-50 h-screen w-64 bg-gradient-to-b from-indigo-900 to-indigo-800 text-white shadow-xl transform transition-transform duration-300 ease-in-out -translate-x-full md:translate-x-0">
            {{-- Logo --}}
            <div class="p-6 border-b border-indigo-700">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-white/10 rounded-xl">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                  d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold tracking-tight">Espace Locataire</h1>
                        <p class="text-xs text-indigo-300 mt-0.5">{{ config('app.name') }}</p>
                    </div>
                </div>
            </div>

            {{-- Navigation --}}
            <nav class="p-4 space-y-1 overflow-y-auto h-[calc(100vh-140px)]">
                <a href="{{ route('locataire.dashboard') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 nav-item {{ request()->routeIs('locataire.dashboard') ? 'nav-item-active bg-white/10' : '' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('locataire.dashboard') ? 'text-white' : 'text-indigo-300' }}" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span class="font-medium">Tableau de bord</span>
                </a>

                <a href="{{ route('locataire.rentals.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 nav-item {{ request()->routeIs('locataire.rentals.*') ? 'nav-item-active bg-white/10' : '' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('locataire.rentals.*') ? 'text-white' : 'text-indigo-300' }}" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span class="font-medium">Mes Locations</span>
                </a>

                <a href="{{ route('locataire.available-properties') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 nav-item {{ request()->routeIs('locataire.available-properties') ? 'nav-item-active bg-white/10' : '' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('locataire.available-properties') ? 'text-white' : 'text-indigo-300' }}" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <span class="font-medium">Biens Disponibles</span>
                </a>

                <a href="{{ route('locataire.rental-requests.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 nav-item {{ request()->routeIs('locataire.rental-requests.*') ? 'nav-item-active bg-white/10' : '' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('locataire.rental-requests.*') ? 'text-white' : 'text-indigo-300' }}" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                              d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <span class="font-medium">Mes Demandes</span>
                </a>

                <a href="{{ route('locataire.payments.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 nav-item {{ request()->routeIs('locataire.payments.*') ? 'nav-item-active bg-white/10' : '' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('locataire.payments.*') ? 'text-white' : 'text-indigo-300' }}" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                              d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                    <span class="font-medium">Paiements</span>
                </a>

                <a href="{{ route('locataire.profile') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 nav-item {{ request()->routeIs('locataire.profile*') ? 'nav-item-active bg-white/10' : '' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('locataire.profile*') ? 'text-white' : 'text-indigo-300' }}" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span class="font-medium">Mon Profil</span>
                </a>

                {{-- Déconnexion --}}
                <div class="pt-6 mt-4 border-t border-indigo-700">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" 
                                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 hover:bg-white/10 w-full text-left group">
                            <svg class="w-5 h-5 text-indigo-300 group-hover:text-red-300" 
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                      d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span class="font-medium group-hover:text-red-300">Déconnexion</span>
                        </button>
                    </form>
                </div>
            </nav>

            {{-- Version & Copyright --}}
            <div class="absolute bottom-0 w-full p-4 border-t border-indigo-700 bg-indigo-900/50">
                <p class="text-xs text-indigo-400 text-center">
                    © {{ date('Y') }} {{ config('app.name') }}
                </p>
            </div>
        </aside>

        {{-- Overlay Mobile --}}
        <div id="sidebar-overlay" 
             class="fixed inset-0 bg-black/50 z-40 md:hidden opacity-0 pointer-events-none transition-opacity duration-300"
             onclick="toggleSidebar()"></div>

        {{-- Main Content --}}
        <main class="flex-1 min-h-screen md:ml-64">
            {{-- Top Bar --}}
            <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-sm border-b border-gray-200 shadow-sm">
                <div class="flex items-center justify-between px-4 md:px-6 py-3 md:py-4">
                    {{-- Mobile Menu Button --}}
                    <button id="mobile-menu-btn" 
                            class="md:hidden p-2 rounded-lg hover:bg-gray-100 transition-colors mobile-menu-btn"
                            onclick="toggleSidebar()">
                        <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    {{-- User Info --}}
                    <div class="flex items-center gap-3 ml-auto">
                        <div class="hidden md:block text-right">
                            <p class="font-medium text-gray-900">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500">Locataire</p>
                        </div>
                        <div class="relative group">
                            <div class="w-10 h-10 md:w-12 md:h-12 rounded-full avatar-initials flex items-center justify-center text-white font-semibold shadow-md cursor-pointer hover:shadow-lg transition-shadow">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            {{-- Dropdown Menu --}}
                            <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                                <div class="p-3 border-b border-gray-100">
                                    <p class="font-medium text-gray-900">{{ Auth::user()->name }}</p>
                                    <p class="text-sm text-gray-500">{{ Auth::user()->email }}</p>
                                </div>
                                <a href="{{ route('locataire.profile') }}" 
                                   class="flex items-center gap-2 px-4 py-3 text-gray-700 hover:bg-gray-50">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <span>Mon Profil</span>
                                </a>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="flex items-center gap-2 px-4 py-3 text-red-600 hover:bg-red-50 w-full text-left">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                        </svg>
                                        <span>Déconnexion</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <div class="p-4 md:p-6 lg:p-8">
                {{-- Flash Messages --}}
                @if(session('success'))
                    <div class="mb-6 animate-fade-in">
                        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 animate-fade-in">
                        <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            <span class="font-medium">{{ session('error') }}</span>
                        </div>
                    </div>
                @endif

                {{-- Page Content --}}
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        // Fonction pour basculer la sidebar
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            const menuBtn = document.getElementById('mobile-menu-btn');
            
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('opacity-0');
            overlay.classList.toggle('pointer-events-none');
            menuBtn.classList.toggle('active');
        }

        // Fermer la sidebar en cliquant sur un lien (mobile)
        document.querySelectorAll('#sidebar a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 768) {
                    toggleSidebar();
                }
            });
        });

        // Fermer la sidebar avec la touche Échap
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && window.innerWidth < 768) {
                const sidebar = document.getElementById('sidebar');
                if (!sidebar.classList.contains('-translate-x-full')) {
                    toggleSidebar();
                }
            }
        });

        // Animation d'entrée pour les messages flash
        document.addEventListener('DOMContentLoaded', () => {
            const style = document.createElement('style');
            style.textContent = `
                @keyframes fadeIn {
                    from { opacity: 0; transform: translateY(-10px); }
                    to { opacity: 1; transform: translateY(0); }
                }
                .animate-fade-in {
                    animation: fadeIn 0.3s ease-out;
                }
            `;
            document.head.appendChild(style);
        });
    </script>

    @stack('scripts')
</body>
</html>