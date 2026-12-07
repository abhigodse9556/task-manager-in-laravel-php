@props(['taskUrl'])
<header class="tf-header">
    <nav class="tf-nav tf-section-wrap" aria-label="Main navigation">
        <a href="{{ route('home') }}" class="tf-brand" aria-label="TaskFlow home"><span class="tf-brand-mark"><svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="m5 12.5 4.2 4.2L19.5 6.8" />
                </svg></span><span>Task<span>Flow</span></span></a>
        <button class="tf-menu-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false" aria-controls="tf-nav-links"><span></span><span></span><span></span></button>
        <div class="tf-nav-links" id="tf-nav-links">
            <a href="#features">Features</a>
            <a href="#how-it-works">How it works</a>
            <a href="#roadmap">What's next</a>
            @guest
            <a class="tf-nav-login" href="{{ route('login') }}">Log in</a>
            <a class="tf-button tf-button-small tf-button-primary" href="{{ route('register') }}">Create account</a>
            @else
            <a class="tf-nav-login" href="{{ route('tasks.index') }}">My tasks</a>
            <a class="tf-button tf-button-small tf-button-primary" href="{{ route('tasks.index') }}">Open workspace</a>
            @endguest
        </div>
    </nav>
</header>