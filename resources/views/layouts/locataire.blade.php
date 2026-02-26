{{-- resources/views/layouts/locataire.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Espace Locataire') - {{ config('app.name') }}</title>

    @vite('resources/css/app.css')
    @stack('styles')
</head>
<body class="imr-shell-body min-h-screen antialiased">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-100 bg-white px-4 py-2 rounded-lg shadow">
        Aller au contenu
    </a>

    <div class="flex min-h-screen">
        <aside id="sidebar" class="sidebar-shell fixed inset-y-0 left-0 z-50 w-72 text-white shadow-2xl transform -translate-x-full transition-transform duration-300 md:translate-x-0">
            <div class="h-full flex flex-col">
                <div class="px-6 pt-7 pb-5 border-b border-white/10">
                    <div class="flex items-center gap-3">
                        <div class="h-11 w-11 rounded-xl bg-white border border-white/20 overflow-hidden">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo ImaraRent" class="h-full w-full object-contain p-1">
                        </div>
                        <div>
                            <p class="imr-tag text-xs uppercase tracking-[0.14em]">Portail</p>
                            <h1 class="text-lg font-semibold">Espace Locataire</h1>
                        </div>
                    </div>
                </div>

                <nav class="px-4 py-5 space-y-1 overflow-y-auto flex-1">
                    <a href="{{ route('locataire.dashboard') }}"
                       class="nav-link {{ request()->routeIs('locataire.dashboard') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 transition-all">
                        <span>Tableau de bord</span>
                    </a>

                    <a href="{{ route('locataire.rentals.index') }}"
                       class="nav-link {{ request()->routeIs('locataire.rentals.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 transition-all">
                        <span>Mes locations</span>
                    </a>

                    <a href="{{ route('locataire.available-properties') }}"
                       class="nav-link {{ request()->routeIs('locataire.available-properties') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 transition-all">
                        <span>Biens disponibles</span>
                    </a>

                    <a href="{{ route('locataire.rental-requests.index') }}"
                       class="nav-link {{ request()->routeIs('locataire.rental-requests.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 transition-all">
                        <span>Mes demandes</span>
                    </a>

                    <a href="{{ route('locataire.payments.index') }}"
                       class="nav-link {{ request()->routeIs('locataire.payments.*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 transition-all">
                        <span>Paiements</span>
                    </a>

                    <a href="{{ route('locataire.profile') }}"
                       class="nav-link {{ request()->routeIs('locataire.profile*') ? 'active' : '' }} flex items-center gap-3 rounded-xl px-4 py-3 transition-all">
                        <span>Mon profil</span>
                    </a>
                </nav>

                <div class="px-4 pb-4">
                    <div class="rounded-xl bg-white/10 border border-white/10 p-3 text-xs text-white/90">
                        <p class="font-medium">{{ Auth::user()->name }}</p>
                        <p class="opacity-80">{{ Auth::user()->email }}</p>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="mt-3">
                        @csrf
                        <button type="submit" class="w-full rounded-xl px-4 py-2.5 text-sm font-medium border border-white/20 hover:bg-white/10 transition">
                            Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div id="sidebar-overlay" class="fixed inset-0 bg-slate-950/40 z-40 md:hidden opacity-0 pointer-events-none transition-opacity duration-300"></div>

        <main id="main-content" class="flex-1 md:ml-72 min-h-screen">
            <header class="sticky top-0 z-30 backdrop-blur bg-white/85 border-b border-(--imr-border)">
                <div class="px-4 md:px-8 py-3 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <button id="mobile-menu-btn" class="imr-btn-soft md:hidden h-10 w-10 rounded-lg flex items-center justify-center" aria-label="Ouvrir le menu">
                            <svg class="w-5 h-5 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>

                        <div>
                            <h2 class="text-sm md:text-base font-semibold text-slate-900">@yield('page_title', 'Espace Locataire')</h2>
                            <p class="text-xs text-slate-500">{{ now()->translatedFormat('l d F Y') }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('notifications.index') }}" class="imr-btn-soft h-10 w-10 rounded-lg flex items-center justify-center" aria-label="Notifications">
                            <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0m6 0H9"/>
                            </svg>
                        </a>

                        <div class="relative">
                            <button id="user-menu-btn" class="imr-btn-soft h-10 rounded-lg px-2.5 flex items-center gap-2">
                                <div class="h-7 w-7 rounded-full avatar-gradient text-white text-xs font-semibold flex items-center justify-center">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <span class="hidden sm:inline text-sm font-medium text-slate-700">Compte</span>
                            </button>

                            <div id="user-menu" class="hidden absolute right-0 mt-2 w-64 panel rounded-xl overflow-hidden">
                                <div class="px-4 py-3 border-b border-slate-100">
                                    <p class="text-sm font-semibold text-slate-900">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-slate-500">{{ Auth::user()->email }}</p>
                                </div>
                                <a href="{{ route('locataire.profile') }}" class="block px-4 py-2.5 text-sm hover:bg-slate-50">Mon profil</a>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50">Déconnexion</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <div class="px-4 md:px-8 py-6 md:py-8">
                @if(session('success'))
                    <div class="fade-in mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800 text-sm font-medium">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="fade-in mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-700 text-sm font-medium">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="panel rounded-2xl p-4 md:p-6">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const menuBtn = document.getElementById('mobile-menu-btn');
        const userMenuBtn = document.getElementById('user-menu-btn');
        const userMenu = document.getElementById('user-menu');

        function openSidebar() {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('opacity-0', 'pointer-events-none');
            menuBtn?.setAttribute('aria-expanded', 'true');
        }

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('opacity-0', 'pointer-events-none');
            menuBtn?.setAttribute('aria-expanded', 'false');
        }

        function toggleSidebar() {
            if (sidebar.classList.contains('-translate-x-full')) {
                openSidebar();
            } else {
                closeSidebar();
            }
        }

        menuBtn?.addEventListener('click', toggleSidebar);
        overlay?.addEventListener('click', closeSidebar);

        document.querySelectorAll('#sidebar a').forEach((link) => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 768) {
                    closeSidebar();
                }
            });
        });

        userMenuBtn?.addEventListener('click', () => {
            userMenu.classList.toggle('hidden');
        });

        document.addEventListener('click', (e) => {
            if (!userMenuBtn?.contains(e.target) && !userMenu?.contains(e.target)) {
                userMenu?.classList.add('hidden');
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                if (window.innerWidth < 768) {
                    closeSidebar();
                }
                userMenu?.classList.add('hidden');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
