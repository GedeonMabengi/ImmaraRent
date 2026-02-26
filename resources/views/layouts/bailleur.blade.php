<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Espace Bailleur') - {{ config('app.name') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
</head>
<body class="imr-shell-body min-h-screen antialiased">
    <div class="flex min-h-screen">
        <aside class="sidebar-shell w-72 text-white shadow-2xl hidden md:block">
            <div class="px-6 py-6 border-b border-white/10">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="h-11 w-11 rounded-xl bg-white border border-white/20 overflow-hidden">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo ImaraRent" class="h-full w-full object-contain p-1">
                    </div>
                    <div>
                        <p class="imr-tag text-xs uppercase tracking-[0.14em]">Portail</p>
                        <h1 class="text-lg font-semibold">Espace Bailleur</h1>
                    </div>
                </a>
            </div>

            <nav class="px-4 py-5 space-y-1">
                <a href="{{ route('bailleur.dashboard') }}" class="nav-link block rounded-xl px-4 py-3">Dashboard</a>
                <a href="{{ route('bailleur.rentals.index') }}" class="nav-link block rounded-xl px-4 py-3">Locations</a>
                <a href="{{ route('bailleur.properties.index') }}" class="nav-link block rounded-xl px-4 py-3">Biens</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-link block w-full text-left rounded-xl px-4 py-3">Déconnexion</button>
                </form>
            </nav>
        </aside>

        <main class="flex-1 p-6 md:p-8">
            @yield('content')
        </main>
    </div>
</body>
</html>
