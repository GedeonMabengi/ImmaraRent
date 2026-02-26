{{-- resources/views/layouts/guest.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ImaraRent')</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @stack('styles')
</head>
<body class="imr-shell-body min-h-screen antialiased flex flex-col">
    <header class="sticky top-0 z-30 bg-white/90 backdrop-blur border-b border-[var(--imr-border)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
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
    </header>

    <main class="flex-1 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

    <footer class="bg-white/85 backdrop-blur border-t border-[var(--imr-border)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 text-sm text-slate-500 text-center">
            © {{ date('Y') }} ImaraRent. Tous droits réservés.
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
