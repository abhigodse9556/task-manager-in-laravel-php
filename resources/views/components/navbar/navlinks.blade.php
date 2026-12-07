@props(['guestMode' => false])

<div class="navbar-links">
    <div class="navlinks">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ $guestMode ? route('guest.tasks') : route('tasks.index') }}">Tasks</a>
    </div>
    @if (auth()->check())
    @auth
    <x-button
        type="button"
        id="profile-toggle"
        class="profile-toggle cursor-pointer">
        <div class="profile-avatar">
            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
        </div>
    </x-button>
    @endauth
    @else
    @if (!$guestMode)
    <x-button class="button" onclick="window.location.href='/login'">Sign In</x-button>
    @else
    <x-button id="guest-profile-toggle" class="profile-toggle cursor-pointer" type="button" onclick="window.location.href='#'">
        <div class="profile-avatar guest-mode-avatar">
            G
        </div>
    </x-button>
    @endif
    @endif
</div>