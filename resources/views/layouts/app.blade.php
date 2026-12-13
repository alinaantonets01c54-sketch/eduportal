<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Головна') · EduPortal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="flex min-h-screen flex-col bg-paper font-sans text-ink">
    @include('partials.navigation')
    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-10 sm:px-8">
        @if (session('success'))
            <p class="mb-6 border-l-4 border-emerald-700 bg-emerald-50 px-4 py-3 text-emerald-900" role="status">{{ session('success') }}</p>
        @endif
        @if ($errors->any())
            <p class="mb-6 border-l-4 border-red-700 bg-red-50 px-4 py-3 text-red-800" role="alert">{{ $errors->first() }}</p>
        @endif
        @yield('content')
    </main>
    @include('partials.footer')
    @stack('scripts')
</body>
</html>
