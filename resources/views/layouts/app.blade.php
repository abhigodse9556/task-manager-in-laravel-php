<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="TaskFlow helps you organize everyday tasks, manage priorities and make steady progress.">
    <title>{{ $title ?? 'TaskFlow — Plan smarter. Accomplish more.' }}</title>
    @vite(['resources/js/app.js', 'resources/css/app.css'])
    @yield('page-css')
</head>
<body
    class="{{ ($isHomepage ?? false) ? 'homepage-body' : 'app-body' }}"
    data-authenticated="{{ auth()->check() ? 'true' : 'false' }}"
    data-guest-mode="{{ ($guestMode ?? false) ? 'true' : 'false' }}">

    @unless($isHomepage ?? false)
        <x-navbar :guestMode="$guestMode ?? false" />
    @endunless

    <main class="{{ ($isHomepage ?? false) ? 'homepage-main' : 'container main-container' }}">
        @yield('content')
    </main>

    @unless($isHomepage ?? false)
        <x-footer />
        @auth
            <x-profile />
        @endauth
        <x-guest-profile />
    @endunless

    @stack('page-scripts')
</body>
</html>
