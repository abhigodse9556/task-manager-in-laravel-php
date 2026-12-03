<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Task Manager' }}</title>
    @vite(['resources/js/app.js', 'resources/css/app.css'])

    @yield('page-css')

    <style>
    </style>
</head>

<body
    data-authenticated="{{ auth()->check() ? 'true' : 'false' }}"
    data-guest-mode="{{ ($guestMode ?? false) ? 'true' : 'false' }}">

    <x-navbar :guestMode="$guestMode ?? false" />

    <main class="container main-container">
        @yield('content')
    </main>

    <x-footer />

    @auth
    <x-profile />
    @endauth
    <x-guest-profile />

</body>

</html>