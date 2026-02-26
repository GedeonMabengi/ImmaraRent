{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Gestion Immobilière') - {{ config('app.name') }}</title>

    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @stack('styles')
</head>
<body class="imr-shell-body min-h-screen antialiased">
    @auth
        <div class="flex min-h-screen">
            <aside id="app-sidebar" class="sidebar-shell fixed inset-y-0 left-0 z-50 w-72 text-white shadow-2xl transform -translate-x-full transition-transform duration-300 md:translate-x-0">
                <div class="h-full flex flex-col">
                    <div class="px-6 pt-7 pb-5 border-b border-white/10">
                        <a href="{{ route('home') }}" class="flex items-center gap-3">
                            <div class="h-11 w-11 rounded-xl bg-white border border-white/20 overflow-hidden">
                                <img src="{{ asset('images/logo.png') }}" alt="Logo ImaraRent" class="h-full w-full object-contain p-1">
                            </div>
                            <div>
                                <p class="imr-tag text-xs uppercase tracking-[0.14em]">Portail</p>
                                <h1 class="text-lg font-semibold">
                                    <span>Imara</span><span style="color:var(--imr-gold-500)">Rent</span>
                                </h1>
                            </div>
                        </a>
                    </div>

                    <nav class="px-4 py-5 space-y-1 overflow-y-auto flex-1">
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} block rounded-xl px-4 py-3 transition-all">
                                <i class="fas fa-chart-pie mr-2"></i>Tableau de bord
                            </a>
                            <a href="{{ route('admin.property-types.index') }}" class="nav-link {{ request()->routeIs('admin.property-types.*') ? 'active' : '' }} block rounded-xl px-4 py-3 transition-all">
                                <i class="fas fa-tags mr-2"></i>Types de biens
                            </a>
                            <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }} block rounded-xl px-4 py-3 transition-all">
                                <i class="fas fa-users-cog mr-2"></i>Utilisateurs
                            </a>
                        @elseif(auth()->user()->isBailleur())
                            <a href="{{ route('bailleur.dashboard') }}" class="nav-link {{ request()->routeIs('bailleur.dashboard') ? 'active' : '' }} block rounded-xl px-4 py-3 transition-all">
                                <i class="fas fa-chart-pie mr-2"></i>Tableau de bord
                            </a>
                            <a href="{{ route('bailleur.properties.index') }}" class="nav-link {{ request()->routeIs('bailleur.properties.*') ? 'active' : '' }} block rounded-xl px-4 py-3 transition-all">
                                <i class="fas fa-building mr-2"></i>Mes biens
                            </a>
                            <a href="{{ route('bailleur.tenants.index') }}" class="nav-link {{ request()->routeIs('bailleur.tenants.*') ? 'active' : '' }} block rounded-xl px-4 py-3 transition-all">
                                <i class="fas fa-users mr-2"></i>Locataires
                            </a>
                            <a href="{{ route('bailleur.rentals.index') }}" class="nav-link {{ request()->routeIs('bailleur.rentals.*') ? 'active' : '' }} block rounded-xl px-4 py-3 transition-all">
                                <i class="fas fa-file-signature mr-2"></i>Locations
                            </a>
                            <a href="{{ route('bailleur.avocats.index') }}" class="nav-link {{ request()->routeIs('bailleur.avocats.*') ? 'active' : '' }} block rounded-xl px-4 py-3 transition-all">
                                <i class="fas fa-gavel mr-2"></i>Mes avocats
                            </a>
                        @elseif(auth()->user()->isAvocat())
                            <a href="{{ route('avocat.dashboard') }}" class="nav-link {{ request()->routeIs('avocat.dashboard') ? 'active' : '' }} block rounded-xl px-4 py-3 transition-all">
                                <i class="fas fa-chart-pie mr-2"></i>Tableau de bord
                            </a>
                            <a href="{{ route('avocat.bailleurs.index') }}" class="nav-link {{ request()->routeIs('avocat.bailleurs.*') ? 'active' : '' }} block rounded-xl px-4 py-3 transition-all">
                                <i class="fas fa-handshake mr-2"></i>Mes clients
                            </a>
                        @endif
                    </nav>

                    <div class="px-4 pb-4">
                        <div class="rounded-xl bg-white/10 border border-white/10 p-3 text-xs text-white/90">
                            <p class="font-medium">{{ auth()->user()->name }}</p>
                            <p class="opacity-80">{{ auth()->user()->email }}</p>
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

            <div id="app-sidebar-overlay" class="fixed inset-0 bg-slate-950/40 z-40 md:hidden opacity-0 pointer-events-none transition-opacity duration-300"></div>

            <main class="flex-1 md:ml-72 min-h-screen">
                <header class="sticky top-0 z-30 backdrop-blur bg-white/85 border-b border-[var(--imr-border)]">
                    <div class="px-4 md:px-8 py-3 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <button id="app-mobile-menu-btn" class="imr-btn-soft md:hidden h-10 w-10 rounded-lg flex items-center justify-center" aria-label="Ouvrir le menu">
                                <i class="fas fa-bars text-slate-700"></i>
                            </button>
                            <div>
                                <h2 class="text-sm md:text-base font-semibold text-slate-900">@yield('title', 'Tableau de bord')</h2>
                                <p class="text-xs text-slate-500">{{ now()->translatedFormat('l d F Y') }}</p>
                            </div>
                        </div>

                        <a href="{{ route('notifications.index') }}" class="relative imr-btn-soft h-10 w-10 rounded-lg flex items-center justify-center" aria-label="Notifications">
                            <i class="fas fa-bell text-[var(--imr-green-700)]"></i>
                            @if(auth()->user()->unreadNotifications->count() > 0)
                                <span class="absolute -top-1 -right-1 h-5 min-w-5 px-1 rounded-full text-[10px] font-bold text-white flex items-center justify-center" style="background:var(--imr-gold-500)">
                                    {{ auth()->user()->unreadNotifications->count() }}
                                </span>
                            @endif
                        </a>
                    </div>
                </header>

                <div class="px-4 md:px-8 py-6 md:py-8">
                    @if(session('success'))
                        <div class="fade-in mb-6 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 px-4 py-3 text-sm font-medium" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="fade-in mb-6 rounded-xl border border-red-200 bg-red-50 text-red-700 px-4 py-3 text-sm font-medium" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="fade-in mb-6 rounded-xl border border-red-200 bg-red-50 text-red-700 px-4 py-3">
                            <p class="font-medium mb-2">Des erreurs ont été détectées :</p>
                            <ul class="list-disc list-inside text-sm space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    @else
        <nav class="sticky top-0 z-50 bg-white/90 backdrop-blur border-b border-[var(--imr-border)] shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="h-16 flex items-center justify-between">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <div class="h-10 w-10 rounded-lg bg-white border border-[var(--imr-border)] shadow overflow-hidden">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo ImaraRent" class="h-full w-full object-contain p-1">
                        </div>
                        <span class="text-lg font-extrabold tracking-tight">
                            <span style="color:var(--imr-green-700)">Imara</span><span style="color:var(--imr-gold-500)">Rent</span>
                        </span>
                    </a>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('login') }}" class="text-sm font-medium px-4 py-2 rounded-lg border border-transparent text-[var(--imr-green-700)] hover:bg-[var(--imr-ivory-50)] hover:border-[var(--imr-border)]">Connexion</a>
                        <a href="{{ route('register') }}" class="text-sm font-medium text-white px-4 py-2 rounded-lg shadow" style="background:linear-gradient(90deg,var(--imr-green-700),var(--imr-gold-500));">Inscription</a>
                    </div>
                </div>
            </div>
        </nav>

        <main class="flex-1 py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                @yield('content')
            </div>
        </main>
    @endauth

    <footer class="bg-white/85 backdrop-blur border-t border-[var(--imr-border)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col md:flex-row items-center justify-between gap-3">
            <p class="text-sm text-slate-500">© {{ date('Y') }} <span class="font-semibold" style="color:var(--imr-green-700)">ImaraRent</span>. Tous droits réservés.</p>
            <span class="text-xs px-3 py-1 rounded-full" style="background:#fff;color:var(--imr-brown-700);border:1px solid var(--imr-border)">Version 2.0.0</span>
        </div>
    </footer>

    <script>
        const appSidebar = document.getElementById('app-sidebar');
        const appOverlay = document.getElementById('app-sidebar-overlay');
        const appMenuBtn = document.getElementById('app-mobile-menu-btn');

        function openAppSidebar() {
            if (!appSidebar) return;
            appSidebar.classList.remove('-translate-x-full');
            appOverlay?.classList.remove('opacity-0', 'pointer-events-none');
        }

        function closeAppSidebar() {
            if (!appSidebar) return;
            appSidebar.classList.add('-translate-x-full');
            appOverlay?.classList.add('opacity-0', 'pointer-events-none');
        }

        function toggleAppSidebar() {
            if (!appSidebar) return;
            if (appSidebar.classList.contains('-translate-x-full')) {
                openAppSidebar();
            } else {
                closeAppSidebar();
            }
        }

        appMenuBtn?.addEventListener('click', toggleAppSidebar);
        appOverlay?.addEventListener('click', closeAppSidebar);

        document.querySelectorAll('#app-sidebar a').forEach((link) => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 768) closeAppSidebar();
            });
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && window.innerWidth < 768) closeAppSidebar();
        });
    </script>

    @stack('scripts')
</body>
</html>
