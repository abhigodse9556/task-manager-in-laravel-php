<div class="footer flex-col md:flex-row">

    <div class="navbar-brand h-[stretch] flex items-center">
        <a href="{{ route('home') }}">TaskFlow</a>
    </div>

    <div class="footer-links">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ auth()->check() ? route('tasks.index') : route('guest.tasks') }}">Tasks</a>
        <a href="{{ route('home') }}">About Us</a>
    </div>

    <div class="footer-links">
        <a href="{{ route('home') }}">Contact Us</a>
        <a href="{{ route('home') }}">User Guide</a>
        <a href="{{ route('home') }}">Terms & Conditions</a>
    </div>

    <div class="footer-links justify-end md:text-black">
        <p>All rights are reserved.</p>
        <p>Copyrights @2026</p>
    </div>
</div>