<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield("title", "Rastreamento") - Rastreador de Encomendas</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="bg-gray-100 antialiased">
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-5xl mx-auto px-4 py-3 flex items-center gap-6">
            <a href="/" class="text-lg font-bold text-gray-900 mr-4">Rastreamento</a>
            <a href="/rastreamento" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Rastrear</a>
            <a href="/dashboard" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Dashboard</a>
            <a href="/historico" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Histórico</a>
        </div>
    </nav>
    <main>
        {{ $slot }}
    </main>
    @livewireScripts
</body>
</html>
