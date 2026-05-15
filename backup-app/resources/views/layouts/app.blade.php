<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Backup App') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-bg-secondary text-text-primary font-sans antialiased">
    
    <header class="h-16 bg-bg-primary border-b border-light px-6 flex items-center justify-between">
        <div class="text-2xl font-bold text-text-primary">
            Vault<span class="text-primary-main">Guard</span>
        </div>
        <nav>
            @auth
                <a href="#" class="text-text-secondary hover:text-primary-hover text-sm font-medium">Sair</a>
            @endauth
        </nav>
    </header>

    <main class="p-6">
        @yield('content')
    </main>

</body>
</html>
