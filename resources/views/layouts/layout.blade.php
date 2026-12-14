<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        @hasSection('title')
            @yield('title') — {{ config('app.name', 'Биржа репетиторов') }}
        @else
            {{ config('app.name', 'Биржа репетиторов') }}
        @endif
    </title>

    <meta
        name="description"
        content="@yield('description', 'Найдите репетитора для занятий и подготовки к ОГЭ и ЕГЭ.')"
    >

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="min-h-screen bg-white font-sans text-gray-900 antialiased">
    @yield('content')

    @stack('scripts')
</body>
</html>