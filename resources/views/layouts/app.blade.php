<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Hotel App')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex flex-col min-h-screen bg-linear-to-tr from-slate-100 via-sky-100 to-blue-200">

    <x-header />

    @yield('content')

    {{-- @if (!request()->routeIs('login', 'register')) --}}
        <x-footer />
    {{-- @else --}}
        {{-- <x-footer absolute /> --}}
    {{-- @endif --}}
</body>
</html>
